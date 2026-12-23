<?php
/**
 * Naročnina na bokserice (23. 12. 2026).
 *
 * Na ORTO boksericah (SKU NORIKS-BOXERS-ORTO) pod gumbom "Dodaj u košaricu":
 * "ili" + kartica naročnine — 3 bokserice (mix boje) svaka 2 mjeseca za 12,99 €, besplatna dostava.
 *
 * Kako dela (običajen nakup prek košarice):
 *  1. Kupec izbere velikost in klikne "Pretplati se" → AJAX doda Ponoćni mix 3-paket (SKU
 *     NORIKS-BOX-BUNDLE-3-THIRD-<velikost>) v košarico z oznako naročnine, cena 12,99 €; odpre se stranska košarica.
 *  2. Blagajna kot vedno. Če je v košarici naročnina: samo plačilo s kartico (Stripe), dostava brezplačna,
 *     kartica se shrani za kasnejša plačila (setup_future_usage = off_session, Stripe stranka).
 *  3. Po plačilu (woocommerce_payment_complete) ustvarimo Stripe naročnino s poskusnim obdobjem do
 *     prve naslednje pošiljke (+2 meseca) — prvo plačilo je že bilo v naročilu.
 *  4. Vsako naslednje plačilo (invoice.paid) → webhook /wp-json/noriks-narocnina/v1/webhook ustvari
 *     WooCommerce naročilo (3-paket v izbrani velikosti, 12,99 €, plačano, brezplačna dostava) → Metakocka.
 *  5. Odpoved: povezava na strani "hvala" in v mailu naročila → Stripejev portal (odpoved ob koncu obdobja).
 *
 * Varnost webhooka: dogodka ne beremo iz telesa zahteve, ampak ga po ID-ju znova preberemo iz Stripe API-ja.
 *
 * Vklop: devhr.* ali opcija noriks_narocnina_live = 'da'. Način (test/live) je isti kot v Stripe vtičniku,
 * cena za ta način mora biti v NORIKS_NAROCNINA_CENE.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const NORIKS_NAROCNINA_CENE = array(
	'test' => 'price_1UppA8PfDf2kRDbGwIDGKzkX', // 12,99 € / 2 meseca (Stripe test)
	'live' => 'price_1UppIIPfDf2kRDbGB2HcJ90H', // 12,99 € / 2 meseca (Stripe live)
);
const NORIKS_NAROCNINA_SKU_IZDELKA = 'NORIKS-BOXERS-ORTO';        // kje se kartica prikaže
const NORIKS_NAROCNINA_SKU_PAKETA  = 'NORIKS-BOX-BUNDLE-3-THIRD';  // kaj pošljemo: Ponoćni mix 3-paket + "-<velikost>"
const NORIKS_NAROCNINA_VELIKOSTI   = array( 'S', 'M', 'L', 'XL', '2XL', '3XL', '4XL', '5XL' );
const NORIKS_NAROCNINA_ZNESEK      = 12.99;
const NORIKS_NAROCNINA_MESECEV     = 2;

/* ---------- način in ključi ---------- */

function noriks_narocnina_nacin() {
	$host    = (string) wp_parse_url( home_url(), PHP_URL_HOST );
	$vklop   = ( strpos( $host, 'devhr.' ) === 0 ) || get_option( 'noriks_narocnina_live' ) === 'da';
	$o       = get_option( 'woocommerce_stripe_api_settings' );
	$nacin   = ( is_array( $o ) && ( $o['mode'] ?? '' ) === 'test' ) ? 'test' : 'live';
	return ( $vklop && NORIKS_NAROCNINA_CENE[ $nacin ] ) ? $nacin : '';
}

function noriks_narocnina_kljuc() {
	$nacin = noriks_narocnina_nacin();
	if ( ! $nacin ) {
		return '';
	}
	$o = get_option( 'woocommerce_stripe_api_settings' );
	$k = is_array( $o ) ? (string) ( $o[ 'secret_key_' . $nacin ] ?? '' ) : '';
	return ( strpos( $k, 'sk_' . $nacin . '_' ) === 0 ) ? $k : '';
}

function noriks_narocnina_stripe( $metoda, $pot, $podatki = array(), $idem = '' ) {
	$kljuc = noriks_narocnina_kljuc();
	if ( ! $kljuc ) {
		return new WP_Error( 'nk_kljuc', 'Stripe ključ ni nastavljen.' );
	}
	$url  = 'https://api.stripe.com/v1/' . ltrim( $pot, '/' );
	$args = array(
		'method'  => $metoda,
		'timeout' => 30,
		'headers' => array(
			'Authorization'  => 'Bearer ' . $kljuc,
			'Stripe-Version' => '2024-06-20',
		),
	);
	if ( $idem ) {
		$args['headers']['Idempotency-Key'] = $idem;
	}
	if ( $metoda === 'GET' ) {
		if ( $podatki ) {
			$url .= '?' . http_build_query( $podatki );
		}
	} else {
		$args['body'] = http_build_query( $podatki );
	}
	$r = wp_remote_request( $url, $args );
	if ( is_wp_error( $r ) ) {
		return $r;
	}
	$telo = json_decode( wp_remote_retrieve_body( $r ), true );
	if ( wp_remote_retrieve_response_code( $r ) >= 400 ) {
		return new WP_Error( 'nk_stripe', $telo['error']['message'] ?? 'Stripe napaka' );
	}
	return $telo;
}

function noriks_narocnina_log( $sporocilo ) {
	if ( function_exists( 'wc_get_logger' ) ) {
		wc_get_logger()->info( $sporocilo, array( 'source' => 'noriks-narocnina' ) );
	}
}

function noriks_narocnina_cena_txt( $x ) {
	return number_format( (float) $x, 2, ',', '.' ) . ' €';
}

/* ---------- prikaz na strani izdelka ---------- */

function noriks_narocnina_na_tem_izdelku() {
	if ( ! noriks_narocnina_nacin() || ! function_exists( 'is_product' ) || ! is_product() ) {
		return false;
	}
	$product = wc_get_product( get_the_ID() );
	return $product && $product->get_sku() === NORIKS_NAROCNINA_SKU_IZDELKA;
}

add_action( 'woocommerce_after_add_to_cart_button', 'noriks_narocnina_render', 12 );
function noriks_narocnina_render() {
	if ( ! noriks_narocnina_na_tem_izdelku() ) {
		return;
	}
	$ajax = esc_url( admin_url( 'admin-ajax.php' ) );
	?>
	<style>
		.nk-sub { --nk-red: #c8102e; --nk-ink: #111; --nk-mute: #6b6b6b; --nk-line: #dcdcdc; margin: 18px 0 8px; font-family: inherit; color: var(--nk-ink); }
		.nk-sub * { box-sizing: border-box; }
		.nk-sub-ili { display: flex; align-items: center; gap: 14px; margin: 0 0 16px; color: #9a9a9a; font-size: 12px; font-weight: 600; letter-spacing: 2px; text-transform: uppercase; }
		.nk-sub-ili::before, .nk-sub-ili::after { content: ""; flex: 1; height: 1px; background: var(--nk-line); }
		.nk-sub-card { position: relative; border-radius: 8px; padding: 22px 20px 18px; background: rgba(244,244,244,.69); border: 1px solid #939393; box-shadow: rgba(60,64,67,.3) 0 1px 2px 0, rgba(60,64,67,.15) 0 2px 6px 2px; }
		.nk-sub-badge { position: absolute; top: -12px; left: 20px; background: var(--nk-ink); color: #fff; font-size: 11px; font-weight: 700; letter-spacing: 1.4px; text-transform: uppercase; padding: 6px 12px; border-radius: 999px; }
		.nk-sub-top { display: flex; justify-content: space-between; align-items: flex-end; gap: 12px; }
		.nk-sub-eyebrow { font-size: 11.5px; font-weight: 700; letter-spacing: 1.6px; text-transform: uppercase; color: var(--nk-red); margin: 4px 0 6px; }
		.nk-sub-title { font-size: 21px; font-weight: 800; letter-spacing: -.3px; line-height: 1.2; margin: 0; }
		.nk-sub-price { text-align: right; white-space: nowrap; }
		.nk-sub-price b { display: block; font-size: 30px; font-weight: 800; letter-spacing: -1px; line-height: 1; }
		.nk-sub-price b small { font-size: 15px; font-weight: 600; letter-spacing: 0; }
		.nk-sub-price span { display: block; margin-top: 5px; font-size: 13px; color: var(--nk-mute); }
		.nk-sub-price s { color: #a3a3a3; margin-right: 6px; }
		.nk-sub-price em { font-style: normal; font-weight: 700; color: var(--nk-red); }
		.nk-sub-perks { display: grid; grid-template-columns: 1fr 1fr; gap: 10px 14px; margin: 18px 0 16px; padding: 16px 0; border-top: 1px solid var(--nk-line); border-bottom: 1px solid var(--nk-line); list-style: none; }
		.nk-sub-perks li { display: flex; align-items: center; gap: 10px; margin: 0; padding: 0; font-size: 14px; line-height: 1.3; font-weight: 500; }
		.nk-sub-perks svg { flex: 0 0 34px; width: 34px; height: 34px; padding: 8px; border-radius: 50%; background: #fff; color: var(--nk-ink); }
		.nk-sub-tl { display: flex; align-items: flex-start; margin: 0 0 18px; }
		.nk-sub-tl div { flex: 1; text-align: center; position: relative; font-size: 12px; color: var(--nk-mute); line-height: 1.35; }
		.nk-sub-tl div::before { content: ""; display: block; width: 10px; height: 10px; margin: 0 auto 7px; border-radius: 50%; background: #d9d2cc; position: relative; z-index: 1; }
		.nk-sub-tl div:first-child::before { background: var(--nk-red); box-shadow: 0 0 0 4px rgba(200,16,46,.15); }
		.nk-sub-tl div:not(:last-child)::after { content: ""; position: absolute; top: 4px; left: 50%; width: 100%; height: 2px; background: repeating-linear-gradient(90deg, #d9d2cc 0 4px, transparent 4px 8px); }
		.nk-sub-tl b { display: block; color: var(--nk-ink); font-weight: 700; font-size: 12.5px; }
		.nk-sub-act { display: flex; gap: 10px; align-items: stretch; }
		.nk-sub-select { -webkit-appearance: none; appearance: none; flex: 0 0 104px; height: 54px; margin: 0; padding: 0 34px 0 16px; border: 1.5px solid #cfc8c2; border-radius: 12px; background: #fff url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8'%3E%3Cpath d='M1 1l5 5 5-5' fill='none' stroke='%23111' stroke-width='1.8' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E") no-repeat right 14px center; color: var(--nk-ink); font: 700 16px/1 inherit; cursor: pointer; }
		.nk-sub-select:focus { outline: none; border-color: var(--nk-ink); }
		.nk-sub .nk-sub-btn { flex: 1; height: 54px; margin: 0; padding: 0 16px; border: 0; border-radius: 12px; background: var(--nk-ink) !important; color: #fff !important; font: 700 15.5px/1 inherit; letter-spacing: .6px; text-transform: uppercase; cursor: pointer; transition: transform .15s ease, box-shadow .15s ease; box-shadow: 0 8px 18px -8px rgba(17,17,17,.55); }
		.nk-sub .nk-sub-btn:hover { transform: translateY(-1px); box-shadow: 0 12px 22px -10px rgba(17,17,17,.6); }
		.nk-sub .nk-sub-btn[disabled] { opacity: .75; cursor: wait; }
		.nk-sub-trust { display: flex; justify-content: center; align-items: center; gap: 6px; margin: 12px 0 0; font-size: 12px; color: var(--nk-mute); }
		.nk-sub-trust svg { width: 13px; height: 13px; }
		.nk-sub-err { color: var(--nk-red); font-size: 13.5px; margin: 10px 0 0; text-align: center; display: none; }
		.nk-sub-ok { border-radius: 16px; padding: 18px 20px; background: #f1faf4; border: 1px solid #cfe9d8; margin: 18px 0 8px; font-size: 14.5px; line-height: 1.5; }
		.nk-sub-ok b { display: block; font-size: 17px; margin-bottom: 4px; color: #17723a; }
		.nk-sub-ok a { display: inline-block; margin-top: 10px; font-weight: 700; color: #111; text-decoration: underline; }
		@media (max-width: 480px) { .nk-sub-top { display: block; } .nk-sub-price { text-align: left; margin-top: 12px; display: flex; align-items: baseline; gap: 10px; } .nk-sub-price span { margin: 0; } .nk-sub-perks { grid-template-columns: 1fr; } .nk-sub-title { font-size: 20px; } .nk-sub-price b { font-size: 28px; } }
	</style>
	<div class="nk-sub" data-ajax="<?php echo $ajax; ?>">
		<div class="nk-sub-ili">ili se pretplati i uštedi</div>
		<div class="nk-sub-card">
			<span class="nk-sub-badge">Uštedi 73 %</span>
			<div class="nk-sub-top">
				<div>
					<p class="nk-sub-eyebrow">NORIKS pretplata</p>
					<p class="nk-sub-title">Svježe bokserice,<br>svaka 2 mjeseca</p>
				</div>
				<div class="nk-sub-price">
					<b>4,33 €<small> / kom</small></b>
					<span><s>15,99 €</s><em>12,99 €</em> za 3 kom</span>
				</div>
			</div>
			<ul class="nk-sub-perks">
				<li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M3 7l3-3h12l3 3-4 3v10H7V10z"/></svg>3 bokserice u miješanim bojama</li>
				<li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h11v10H3zM14 9h4l3 3v4h-7"/><circle cx="7" cy="17.5" r="1.8"/><circle cx="17" cy="17.5" r="1.8"/></svg>Besplatna dostava</li>
				<li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12a8 8 0 1 0 2.3-5.6M4 4v4h4"/></svg>Otkaži bilo kada, bez obveze</li>
				<li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l7 3v6c0 4.5-3 7.5-7 9-4-1.5-7-4.5-7-9V6z"/><path d="M9 12l2 2 4-4"/></svg>Premium modal, kao i uvijek</li>
			</ul>
			<div class="nk-sub-tl">
				<div><b>Danas</b>3 kom · 12,99 €</div>
				<div><b>Za 2 mjeseca</b>3 kom · 12,99 €</div>
				<div><b>Za 4 mjeseca</b>3 kom · 12,99 €</div>
			</div>
			<div class="nk-sub-act">
				<select class="nk-sub-select" aria-label="Veličina">
					<?php foreach ( NORIKS_NAROCNINA_VELIKOSTI as $v ) : ?>
						<option value="<?php echo esc_attr( $v ); ?>"<?php selected( $v, 'L' ); ?>><?php echo esc_html( $v ); ?></option>
					<?php endforeach; ?>
				</select>
				<button type="button" class="nk-sub-btn">Pretplati se</button>
			</div>
			<p class="nk-sub-err"></p>
			<p class="nk-sub-trust"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>Sigurno plaćanje karticom · 12,99 € svaka 2 mjeseca</p>
		</div>
	</div>
	<script>
	(function () {
		var box = document.querySelector('.nk-sub'); if (!box) return;
		var sel = box.querySelector('.nk-sub-select'), btn = box.querySelector('.nk-sub-btn'), err = box.querySelector('.nk-sub-err');
		var napis = btn.textContent;
		btn.addEventListener('click', function () {
			btn.disabled = true; err.style.display = 'none';
			var fd = new FormData(); fd.append('action', 'nk_narocnina_dodaj'); fd.append('velikost', sel.value);
			fetch(box.getAttribute('data-ajax'), { method: 'POST', body: fd, credentials: 'same-origin' })
				.then(function (r) { return r.json(); })
				.then(function (d) {
					if (!d || !d.fragments) { throw new Error((d && d.data && d.data.message) || ''); }
					btn.disabled = false; btn.textContent = 'Dodano u košaricu ✓';
					setTimeout(function () { btn.textContent = napis; }, 2500);
					if (window.jQuery) { jQuery(document.body).trigger('added_to_cart', [d.fragments, d.cart_hash, jQuery(btn)]); }
				})
				.catch(function (e) { btn.disabled = false; err.textContent = (e && e.message) || 'Nešto nije u redu, pokušaj ponovno.'; err.style.display = 'block'; });
		});
	})();
	</script>
	<?php
}

/* ---------- dodajanje v košarico (AJAX) ---------- */

add_action( 'wp_ajax_nk_narocnina_dodaj', 'noriks_narocnina_ajax_dodaj' );
add_action( 'wp_ajax_nopriv_nk_narocnina_dodaj', 'noriks_narocnina_ajax_dodaj' );
function noriks_narocnina_ajax_dodaj() {
	$v = strtoupper( sanitize_text_field( wp_unslash( $_POST['velikost'] ?? '' ) ) );
	if ( ! noriks_narocnina_nacin() || ! in_array( $v, NORIKS_NAROCNINA_VELIKOSTI, true ) || ! function_exists( 'WC' ) || ! WC()->cart ) {
		wp_send_json_error( array( 'message' => 'Odaberi veličinu.' ) );
	}
	$vid = wc_get_product_id_by_sku( NORIKS_NAROCNINA_SKU_PAKETA . '-' . $v );
	$var = $vid ? wc_get_product( $vid ) : null;
	if ( ! $var || ! $var->is_type( 'variation' ) ) {
		wp_send_json_error( array( 'message' => 'Ta veličina trenutno nije dostupna.' ) );
	}
	// samo ena naročnina v košarici
	foreach ( WC()->cart->get_cart() as $k => $item ) {
		if ( ! empty( $item['nk_narocnina'] ) ) {
			WC()->cart->remove_cart_item( $k );
		}
	}
	$kljuc = WC()->cart->add_to_cart( $var->get_parent_id(), 1, $vid, $var->get_variation_attributes(), array( 'nk_narocnina' => 1, 'nk_velikost' => $v ) );
	if ( ! $kljuc ) {
		$obv = wc_get_notices( 'error' );
		wc_clear_notices();
		wp_send_json_error( array( 'message' => ! empty( $obv[0]['notice'] ) ? wp_strip_all_tags( $obv[0]['notice'] ) : 'Nešto nije u redu, pokušaj ponovno.' ) );
	}
	do_action( 'woocommerce_ajax_added_to_cart', $var->get_parent_id() );
	WC_AJAX::get_refreshed_fragments();
}

/* ---------- košarica in blagajna ---------- */

function noriks_narocnina_v_kosarici() {
	if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
		return false;
	}
	foreach ( WC()->cart->get_cart() as $item ) {
		if ( ! empty( $item['nk_narocnina'] ) ) {
			return true;
		}
	}
	return false;
}

add_filter( 'woocommerce_get_cart_item_from_session', function ( $item, $vrednosti ) {
	if ( ! empty( $vrednosti['nk_narocnina'] ) ) {
		$item['nk_narocnina'] = 1;
		$item['nk_velikost']  = $vrednosti['nk_velikost'] ?? '';
	}
	return $item;
}, 10, 2 );

add_action( 'woocommerce_before_calculate_totals', function ( $cart ) {
	foreach ( $cart->get_cart() as $k => $item ) {
		if ( empty( $item['nk_narocnina'] ) ) {
			continue;
		}
		if ( (int) $item['quantity'] !== 1 ) {
			$cart->cart_contents[ $k ]['quantity'] = 1;
		}
		$item['data']->set_price( NORIKS_NAROCNINA_ZNESEK );
		$item['data']->add_meta_data( '_nk_narocnina', 1, true ); // samo v pomnilniku: količina zaklenjena na 1
	}
}, 9999 );

add_filter( 'woocommerce_cart_item_name', function ( $ime, $item ) {
	return ! empty( $item['nk_narocnina'] ) ? 'Pretplata: 3 bokserice svaka ' . NORIKS_NAROCNINA_MESECEV . ' mjeseca' : $ime;
}, 20, 2 );

add_filter( 'woocommerce_get_item_data', function ( $podatki, $item ) {
	if ( ! empty( $item['nk_narocnina'] ) ) {
		$podatki[] = array( 'key' => 'Naplata', 'value' => noriks_narocnina_cena_txt( NORIKS_NAROCNINA_ZNESEK ) . ' svaka ' . NORIKS_NAROCNINA_MESECEV . ' mjeseca, otkaži bilo kada' );
	}
	return $podatki;
}, 10, 2 );

add_filter( 'woocommerce_cart_item_quantity', function ( $html, $k, $item ) {
	return ! empty( $item['nk_narocnina'] ) ? '1' : $html;
}, 20, 3 );

// količina naročnine je vedno 1 (tudi v stranski košarici)
foreach ( array( 'woocommerce_quantity_input_max', 'woocommerce_quantity_input_min' ) as $nk_f ) {
	add_filter( $nk_f, function ( $v, $product = null ) {
		return ( $product instanceof WC_Product && $product->get_meta( '_nk_narocnina' ) ) ? 1 : $v;
	}, 99, 2 );
}
add_filter( 'xoo_wsc_update_quantity', function ( $ok, $kljuc, $kol ) {
	$item = WC()->cart ? WC()->cart->get_cart_item( $kljuc ) : null;
	return ( $item && ! empty( $item['nk_narocnina'] ) && (float) $kol > 1 ) ? false : $ok;
}, 10, 3 );

// stranska košarica: pri naročnini je dostava brezplačna (vrstica "do besplatne dostave" polna)
add_filter( 'xoo_wsc_shipping_bar_data', function ( $data ) {
	return noriks_narocnina_v_kosarici() ? array( 'free' => true, 'amount_left' => 0, 'fill_percentage' => 100 ) : $data;
}, 20 );

// brezplačna dostava, ko je v košarici naročnina
add_filter( 'woocommerce_package_rates', function ( $cene ) {
	if ( ! noriks_narocnina_v_kosarici() || ! $cene ) {
		return $cene;
	}
	foreach ( $cene as $id => $c ) {
		if ( $c->get_method_id() === 'free_shipping' ) {
			return array( $id => $c );
		}
	}
	$id = array_key_first( $cene );
	$c  = $cene[ $id ];
	$c->set_cost( 0 );
	$c->set_taxes( array() );
	$c->set_label( 'Besplatna dostava' );
	return array( $id => $c );
}, 100 );

// ponavljajoče plačilo = samo kartica
add_filter( 'woocommerce_available_payment_gateways', function ( $prehodi ) {
	if ( is_admin() || ! noriks_narocnina_v_kosarici() ) {
		return $prehodi;
	}
	return isset( $prehodi['stripe_cc'] ) ? array( 'stripe_cc' => $prehodi['stripe_cc'] ) : $prehodi;
}, 100 );

add_action( 'woocommerce_checkout_create_order_line_item', function ( $postavka, $k, $item ) {
	if ( ! empty( $item['nk_narocnina'] ) ) {
		$postavka->add_meta_data( '_nk_narocnina', '1' );
		$postavka->add_meta_data( 'Pretplata', noriks_narocnina_cena_txt( NORIKS_NAROCNINA_ZNESEK ) . ' svaka ' . NORIKS_NAROCNINA_MESECEV . ' mjeseca' );
	}
}, 10, 3 );

function noriks_narocnina_postavka( $order ) {
	foreach ( $order->get_items() as $postavka ) {
		if ( $postavka->get_meta( '_nk_narocnina' ) ) {
			return $postavka;
		}
	}
	return null;
}

/* ---------- Stripe: shrani kartico, po plačilu ustvari naročnino ---------- */

add_filter( 'wc_stripe_payment_intent_args', function ( $args, $order ) {
	if ( ! $order instanceof WC_Order || ! noriks_narocnina_postavka( $order ) || ! noriks_narocnina_nacin() ) {
		return $args;
	}
	$args['setup_future_usage'] = 'off_session';
	if ( empty( $args['customer'] ) ) {
		$kupec = $order->get_meta( '_nk_sub_kupec' );
		if ( ! $kupec ) {
			$c = noriks_narocnina_stripe( 'POST', 'customers', array(
				'email'    => $order->get_billing_email(),
				'name'     => trim( $order->get_billing_first_name() . ' ' . $order->get_billing_last_name() ),
				'phone'    => $order->get_billing_phone(),
				'metadata' => array( 'wc_narocilo' => $order->get_id() ),
			), 'nk-kupec-' . $order->get_id() . '-' . $order->get_order_key() );
			if ( is_wp_error( $c ) ) {
				noriks_narocnina_log( 'kupec napaka #' . $order->get_id() . ': ' . $c->get_error_message() );
				return $args;
			}
			$kupec = $c['id'];
			$order->update_meta_data( '_nk_sub_kupec', $kupec );
			$order->save();
		}
		$args['customer'] = $kupec;
	}
	return $args;
}, 20, 2 );

add_action( 'woocommerce_payment_complete', 'noriks_narocnina_zacni' );
add_action( 'woocommerce_order_status_processing', 'noriks_narocnina_zacni' );
function noriks_narocnina_zacni( $order_id ) {
	$order = wc_get_order( $order_id );
	if ( ! $order || $order->get_created_via() === 'noriks-narocnina' || $order->get_meta( '_nk_sub_id' ) || ! noriks_narocnina_nacin() ) {
		return;
	}
	$postavka = noriks_narocnina_postavka( $order );
	if ( ! $postavka || $order->get_payment_method() !== 'stripe_cc' ) {
		return;
	}
	$tx = (string) $order->get_transaction_id();
	$pi = null;
	if ( strpos( $tx, 'pi_' ) === 0 ) {
		$pi = noriks_narocnina_stripe( 'GET', 'payment_intents/' . rawurlencode( $tx ) );
	} elseif ( strpos( $tx, 'ch_' ) === 0 ) {
		$ch = noriks_narocnina_stripe( 'GET', 'charges/' . rawurlencode( $tx ) );
		$pi = ( ! is_wp_error( $ch ) && ! empty( $ch['payment_intent'] ) ) ? noriks_narocnina_stripe( 'GET', 'payment_intents/' . rawurlencode( $ch['payment_intent'] ) ) : $ch;
	}
	if ( ! $pi || is_wp_error( $pi ) || empty( $pi['payment_method'] ) ) {
		$order->add_order_note( 'Pretplata NIJE pokrenuta: nema Stripe plaćanja (' . $tx . ').' );
		noriks_narocnina_log( 'brez plačila #' . $order_id . ' ' . $tx );
		return;
	}
	$kupec = (string) ( $pi['customer'] ?? '' ) ?: (string) $order->get_meta( '_nk_sub_kupec' );
	if ( ! $kupec ) {
		$order->add_order_note( 'Pretplata NIJE pokrenuta: kartica nije spremljena kod kupca.' );
		noriks_narocnina_log( 'brez kupca #' . $order_id );
		return;
	}
	$sku  = (string) ( $postavka->get_product() ? $postavka->get_product()->get_sku() : '' );
	$ime  = trim( $order->get_shipping_first_name() . ' ' . $order->get_shipping_last_name() ) ?: trim( $order->get_billing_first_name() . ' ' . $order->get_billing_last_name() );
	$naslednja = strtotime( '+' . NORIKS_NAROCNINA_MESECEV . ' months' );
	$sub = noriks_narocnina_stripe( 'POST', 'subscriptions', array(
		'customer'               => $kupec,
		'items'                  => array( array( 'price' => NORIKS_NAROCNINA_CENE[ noriks_narocnina_nacin() ] ) ),
		'default_payment_method' => $pi['payment_method'],
		'trial_end'              => $naslednja,
		'proration_behavior'     => 'none',
		'metadata'               => array(
			'velikost'      => substr( $sku, strrpos( $sku, '-' ) + 1 ),
			'sku'           => $sku,
			'trg'           => 'hr',
			'wc_narocilo'   => $order_id,
			'ime'           => $ime,
			'email'         => $order->get_billing_email(),
			'telefon'       => $order->get_billing_phone(),
			'naslov_ulica'  => $order->get_shipping_address_1() ?: $order->get_billing_address_1(),
			'naslov_ulica2' => $order->get_shipping_address_2() ?: $order->get_billing_address_2(),
			'naslov_posta'  => $order->get_shipping_postcode() ?: $order->get_billing_postcode(),
			'naslov_kraj'   => $order->get_shipping_city() ?: $order->get_billing_city(),
			'naslov_drzava' => $order->get_shipping_country() ?: ( $order->get_billing_country() ?: 'HR' ),
		),
	), 'nk-sub-' . $order_id . '-' . $order->get_order_key() );
	if ( is_wp_error( $sub ) ) {
		$order->add_order_note( 'Pretplata NIJE pokrenuta: ' . $sub->get_error_message() );
		noriks_narocnina_log( 'sub napaka #' . $order_id . ': ' . $sub->get_error_message() );
		return;
	}
	$order->update_meta_data( '_nk_sub_id', $sub['id'] );
	$order->update_meta_data( '_nk_sub_kupec', $kupec );
	$order->add_order_note( sprintf( 'Pretplata pokrenuta (Stripe %s). Sljedeća naplata i pošiljka: %s.', $sub['id'], wp_date( 'd. m. Y.', $naslednja ) ) );
	$order->save();
	noriks_narocnina_log( 'naročnina ' . $sub['id'] . ' za #' . $order_id );
}

/* ---------- hvala stran in mail: upravljanje naročnine ---------- */

function noriks_narocnina_portal_url( $order ) {
	return add_query_arg( array( 'o' => $order->get_id(), 'k' => $order->get_order_key() ), rest_url( 'noriks-narocnina/v1/portal' ) );
}

add_action( 'woocommerce_thankyou', function ( $order_id ) {
	$order = wc_get_order( $order_id );
	if ( ! $order || ! noriks_narocnina_postavka( $order ) ) {
		return;
	}
	noriks_narocnina_zacni( $order_id );
	$order = wc_get_order( $order_id );
	if ( ! $order->get_meta( '_nk_sub_id' ) ) {
		return;
	}
	echo '<div style="border:1px solid #cfe9d8;background:#f1faf4;border-radius:8px;padding:16px 18px;margin:0 0 24px;font-size:15px;line-height:1.5">'
		. '<b style="display:block;font-size:17px;color:#17723a;margin-bottom:4px">Pretplata je aktivna</b>'
		. 'Sljedeće 3 bokserice stižu za ' . NORIKS_NAROCNINA_MESECEV . ' mjeseca (' . esc_html( noriks_narocnina_cena_txt( NORIKS_NAROCNINA_ZNESEK ) ) . ', besplatna dostava).<br>'
		. '<a href="' . esc_url( noriks_narocnina_portal_url( $order ) ) . '" style="font-weight:700;color:#111;text-decoration:underline">Upravljaj pretplatom ili otkaži</a></div>';
}, 5 );

add_action( 'woocommerce_email_after_order_table', function ( $order, $za_admina ) {
	if ( $za_admina || ! $order instanceof WC_Order || ! $order->get_meta( '_nk_sub_id' ) ) {
		return;
	}
	echo '<p style="margin:16px 0">Pretplata: 3 bokserice svaka ' . NORIKS_NAROCNINA_MESECEV . ' mjeseca za ' . esc_html( noriks_narocnina_cena_txt( NORIKS_NAROCNINA_ZNESEK ) ) . '. '
		. '<a href="' . esc_url( noriks_narocnina_portal_url( $order ) ) . '">Upravljaj pretplatom ili otkaži</a></p>';
}, 10, 2 );

/* ---------- REST: portal, webhook ---------- */

add_action( 'rest_api_init', function () {
	register_rest_route( 'noriks-narocnina/v1', '/portal', array(
		'methods'             => 'GET',
		'callback'            => 'noriks_narocnina_rest_portal',
		'permission_callback' => '__return_true',
	) );
	register_rest_route( 'noriks-narocnina/v1', '/webhook', array(
		'methods'             => 'POST',
		'callback'            => 'noriks_narocnina_rest_webhook',
		'permission_callback' => '__return_true',
	) );
} );

function noriks_narocnina_rest_portal( WP_REST_Request $req ) {
	$order = wc_get_order( absint( $req->get_param( 'o' ) ) );
	if ( ! $order || ! hash_equals( $order->get_order_key(), (string) $req->get_param( 'k' ) ) ) {
		return new WP_REST_Response( array( 'napaka' => 'neveljavno' ), 404 );
	}
	$prvo  = $order->get_meta( '_nk_prvo_narocilo' ) ? wc_get_order( $order->get_meta( '_nk_prvo_narocilo' ) ) : $order;
	$kupec = $prvo ? (string) $prvo->get_meta( '_nk_sub_kupec' ) : '';
	if ( ! $kupec ) {
		return new WP_REST_Response( array( 'napaka' => 'ni naročnine' ), 404 );
	}
	$izdelek = wc_get_product_id_by_sku( NORIKS_NAROCNINA_SKU_IZDELKA );
	$p       = noriks_narocnina_stripe( 'POST', 'billing_portal/sessions', array(
		'customer'   => $kupec,
		'locale'     => 'hr',
		'return_url' => $izdelek ? get_permalink( $izdelek ) : home_url( '/' ),
	) );
	if ( is_wp_error( $p ) ) {
		return new WP_REST_Response( array( 'napaka' => 'stripe' ), 502 );
	}
	wp_redirect( $p['url'] );
	exit;
}

function noriks_narocnina_rest_webhook( WP_REST_Request $req ) {
	$telo = json_decode( $req->get_body(), true );
	$id   = is_array( $telo ) ? (string) ( $telo['id'] ?? '' ) : '';
	if ( strpos( $id, 'evt_' ) !== 0 ) {
		return new WP_REST_Response( array( 'ok' => false ), 400 );
	}
	// Dogodek preberemo iz Stripa (ne zaupamo telesu zahteve).
	$e = noriks_narocnina_stripe( 'GET', 'events/' . rawurlencode( $id ) );
	if ( is_wp_error( $e ) ) {
		return new WP_REST_Response( array( 'ok' => false ), 400 );
	}
	if ( $e['type'] === 'invoice.paid' ) {
		$racun = noriks_narocnina_stripe( 'GET', 'invoices/' . rawurlencode( (string) ( $e['data']['object']['id'] ?? '' ) ) );
		$r     = is_wp_error( $racun ) ? $racun : noriks_narocnina_ustvari_narocilo( $racun );
		if ( is_wp_error( $r ) ) {
			noriks_narocnina_log( 'invoice.paid napaka: ' . $r->get_error_message() );
			return new WP_REST_Response( array( 'ok' => false, 'napaka' => $r->get_error_message() ), 500 ); // Stripe poskusi znova
		}
	} elseif ( $e['type'] === 'customer.subscription.deleted' ) {
		$sub   = $e['data']['object'] ?? array();
		$prvo  = wc_get_order( absint( $sub['metadata']['wc_narocilo'] ?? 0 ) );
		if ( $prvo ) {
			$prvo->add_order_note( 'Pretplata otkazana (Stripe ' . ( $sub['id'] ?? '' ) . ').' );
		}
		noriks_narocnina_log( 'naročnina odpovedana: ' . ( $sub['id'] ?? '' ) );
	}
	return new WP_REST_Response( array( 'ok' => true ), 200 );
}

/* ---------- naročilo za vsako naslednje plačilo ---------- */

function noriks_narocnina_ustvari_narocilo( $racun ) {
	$cena = NORIKS_NAROCNINA_CENE[ noriks_narocnina_nacin() ] ?? '';
	$nas  = false;
	foreach ( $racun['lines']['data'] ?? array() as $vrstica ) {
		if ( ( $vrstica['price']['id'] ?? '' ) === $cena ) {
			$nas = true;
		}
	}
	if ( ! $nas || empty( $racun['subscription'] ) || (int) ( $racun['amount_paid'] ?? 0 ) <= 0 ) {
		return true; // ni naša naročnina ali 0 € (prvo obdobje je plačano v prvem naročilu)
	}
	$obstojece = wc_get_orders( array( 'limit' => 1, 'return' => 'ids', 'meta_key' => '_nk_sub_racun', 'meta_value' => $racun['id'] ) );
	if ( $obstojece ) {
		return true; // že ustvarjeno
	}
	$sub = noriks_narocnina_stripe( 'GET', 'subscriptions/' . rawurlencode( $racun['subscription'] ) );
	if ( is_wp_error( $sub ) ) {
		return $sub;
	}
	$m = $sub['metadata'] ?? array();
	if ( empty( $m['naslov_ulica'] ) ) {
		return new WP_Error( 'nk_naslov', 'Ni naslova za ' . $sub['id'] );
	}
	$sku = (string) ( $m['sku'] ?? '' );
	$pid = $sku ? wc_get_product_id_by_sku( $sku ) : 0;
	$var = $pid ? wc_get_product( $pid ) : null;
	if ( ! $var ) {
		return new WP_Error( 'nk_sku', 'Ni izdelka ' . $sku );
	}
	$deli   = preg_split( '/\s+/', trim( (string) ( $m['ime'] ?? '' ) ), 2 );
	$naslov = array(
		'first_name' => $deli[0] ?? '',
		'last_name'  => $deli[1] ?? '',
		'address_1'  => ( $m['naslov_ulica'] ?? '' ),
		'address_2'  => ( $m['naslov_ulica2'] ?? '' ),
		'postcode'   => ( $m['naslov_posta'] ?? '' ),
		'city'       => ( $m['naslov_kraj'] ?? '' ),
		'country'    => ( $m['naslov_drzava'] ?? '' ) ?: 'HR',
		'phone'      => ( $m['telefon'] ?? '' ),
	);
	$order = wc_create_order( array( 'created_via' => 'noriks-narocnina' ) );
	$id    = $order->add_product( $var, 1, array( 'subtotal' => NORIKS_NAROCNINA_ZNESEK, 'total' => NORIKS_NAROCNINA_ZNESEK ) );
	if ( $id ) {
		wc_add_order_item_meta( $id, 'Pretplata', noriks_narocnina_cena_txt( NORIKS_NAROCNINA_ZNESEK ) . ' svaka ' . NORIKS_NAROCNINA_MESECEV . ' mjeseca' );
	}
	$order->set_address( $naslov + array( 'email' => (string) ( $m['email'] ?? '' ) ), 'billing' );
	$order->set_address( $naslov, 'shipping' );
	$dostava = new WC_Order_Item_Shipping();
	$dostava->set_method_title( 'Besplatna dostava' );
	$dostava->set_method_id( 'free_shipping' );
	$dostava->set_total( 0 );
	$order->add_item( $dostava );
	$order->set_payment_method( 'stripe_cc' );
	$order->set_payment_method_title( 'Kreditna kartica (pretplata)' );
	$order->update_meta_data( '_nk_sub_racun', $racun['id'] );
	$order->update_meta_data( '_nk_sub_id', $sub['id'] );
	$order->update_meta_data( '_nk_sub_ciklus', 'ponovno' );
	if ( ! empty( $m['wc_narocilo'] ) ) {
		$order->update_meta_data( '_nk_prvo_narocilo', absint( $m['wc_narocilo'] ) );
	}
	$order->calculate_totals( false );
	$order->add_order_note( sprintf( 'Pretplata na bokserice (ponovna naplata), Stripe %s, račun %s, prvo naručivanje #%s.', $sub['id'], $racun['id'], $m['wc_narocilo'] ?? '-' ) );
	$order->save();
	$order->payment_complete( (string) ( $racun['payment_intent'] ?? $racun['charge'] ?? '' ) );
	noriks_narocnina_log( 'naročilo #' . $order->get_id() . ' za ' . $racun['id'] );
	return true;
}
