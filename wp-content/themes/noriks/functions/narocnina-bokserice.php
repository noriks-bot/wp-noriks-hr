<?php
/**
 * Naročnina na bokserice (23. 12. 2026).
 *
 * Na ORTO boksericah (SKU NORIKS-BOXERS-ORTO) pod gumbom "Dodaj u košaricu":
 * "ili" + kartica naročnine — 3 bokserice (mix boje) svaka 3 mjeseca za 12 €, besplatna dostava.
 *
 * Kako dela:
 *  1. Kupec izbere velikost in klikne "Pretplati se" → /wp-json/noriks-narocnina/v1/checkout
 *     ustvari Stripe Checkout (subscription) in ga preusmeri na Stripe (kartica, Apple/Google Pay).
 *  2. Stripe zaračuna 12 € zdaj in nato vsake 3 mesece sam.
 *  3. Vsako plačilo (invoice.paid) → webhook /wp-json/noriks-narocnina/v1/webhook ustvari
 *     WooCommerce naročilo (Ponoćni mix 3-paket v izbrani velikosti, 12 €, plačano, brezplačna dostava),
 *     ki gre naprej v Metakocko kot vsako naročilo.
 *  4. Odpoved: gumb "Upravljaj pretplatom" po nakupu → Stripejev portal (odpoved ob koncu obdobja).
 *
 * Varnost webhooka: dogodka ne beremo iz telesa zahteve, ampak ga po ID-ju znova preberemo iz Stripe API-ja.
 *
 * Način: devhr.* = Stripe TEST. Drugje je izklopljeno, dokler ni nastavljena opcija
 * noriks_narocnina_live = 'da' in živa cena v NORIKS_NAROCNINA_CENE['live'].
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const NORIKS_NAROCNINA_CENE = array(
	'test' => 'price_1UporVPfDf2kRDbGIaXed2Ix', // 12 € / 3 mesece (Stripe test)
	'live' => '',
);
const NORIKS_NAROCNINA_SKU_IZDELKA = 'NORIKS-BOXERS-ORTO';        // kje se kartica prikaže
const NORIKS_NAROCNINA_SKU_PAKETA  = 'NORIKS-BOX-BUNDLE-3-THIRD';  // kaj pošljemo: Ponoćni mix 3-paket + "-<velikost>"
const NORIKS_NAROCNINA_VELIKOSTI   = array( 'S', 'M', 'L', 'XL', '2XL', '3XL', '4XL', '5XL' );
const NORIKS_NAROCNINA_ZNESEK      = 12.0;

/* ---------- način in ključi ---------- */

function noriks_narocnina_nacin() {
	$host = (string) wp_parse_url( home_url(), PHP_URL_HOST );
	if ( strpos( $host, 'devhr.' ) === 0 ) {
		return 'test';
	}
	if ( get_option( 'noriks_narocnina_live' ) === 'da' && NORIKS_NAROCNINA_CENE['live'] ) {
		return 'live';
	}
	return '';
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

function noriks_narocnina_stripe( $metoda, $pot, $podatki = array() ) {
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
	$hvala = isset( $_GET['narocnina'] ) && $_GET['narocnina'] === 'hvala';
	$sid   = isset( $_GET['sid'] ) ? sanitize_text_field( wp_unslash( $_GET['sid'] ) ) : '';
	$api   = esc_url( rest_url( 'noriks-narocnina/v1/' ) );
	?>
	<style>
		.nk-sub { --nk-red: #c8102e; --nk-ink: #111; --nk-mute: #6b6b6b; --nk-line: #ececec; margin: 18px 0 8px; font-family: inherit; color: var(--nk-ink); }
		.nk-sub * { box-sizing: border-box; }
		.nk-sub-ili { display: flex; align-items: center; gap: 14px; margin: 0 0 16px; color: #9a9a9a; font-size: 12px; font-weight: 600; letter-spacing: 2px; text-transform: uppercase; }
		.nk-sub-ili::before, .nk-sub-ili::after { content: ""; flex: 1; height: 1px; background: var(--nk-line); }
		.nk-sub-card { position: relative; border-radius: 16px; padding: 22px 20px 18px; background: linear-gradient(180deg, #fff 0%, #fbf8f6 100%); border: 1px solid #e7e1dc; box-shadow: 0 1px 2px rgba(17,17,17,.04), 0 12px 32px -12px rgba(17,17,17,.14); }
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
		.nk-sub-perks svg { flex: 0 0 34px; width: 34px; height: 34px; padding: 8px; border-radius: 50%; background: #f3ece7; color: var(--nk-ink); }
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
	<?php if ( $hvala ) : ?>
		<div class="nk-sub-ok">
			<b>Hvala! Pretplata je aktivna.</b>
			Prva pošiljka (3 bokserice) stiže uskoro, sljedeća automatski za 3 mjeseca.
			<?php if ( $sid ) : ?>
				<br><a href="<?php echo esc_url( add_query_arg( 'sid', rawurlencode( $sid ), rest_url( 'noriks-narocnina/v1/portal' ) ) ); ?>">Upravljaj pretplatom ili otkaži</a>
			<?php endif; ?>
		</div>
	<?php endif; ?>
	<div class="nk-sub" data-api="<?php echo $api; ?>">
		<div class="nk-sub-ili">ili se pretplati i uštedi</div>
		<div class="nk-sub-card">
			<span class="nk-sub-badge">Uštedi 75 %</span>
			<div class="nk-sub-top">
				<div>
					<p class="nk-sub-eyebrow">NORIKS pretplata</p>
					<p class="nk-sub-title">Svježe bokserice,<br>svaka 3 mjeseca</p>
				</div>
				<div class="nk-sub-price">
					<b>4 €<small> / kom</small></b>
					<span><s>15,99 €</s><em>12 €</em> za 3 kom</span>
				</div>
			</div>
			<ul class="nk-sub-perks">
				<li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M3 7l3-3h12l3 3-4 3v10H7V10z"/></svg>3 bokserice u miješanim bojama</li>
				<li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h11v10H3zM14 9h4l3 3v4h-7"/><circle cx="7" cy="17.5" r="1.8"/><circle cx="17" cy="17.5" r="1.8"/></svg>Besplatna dostava</li>
				<li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12a8 8 0 1 0 2.3-5.6M4 4v4h4"/></svg>Otkaži bilo kada, bez obveze</li>
				<li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l7 3v6c0 4.5-3 7.5-7 9-4-1.5-7-4.5-7-9V6z"/><path d="M9 12l2 2 4-4"/></svg>Premium modal, kao i uvijek</li>
			</ul>
			<div class="nk-sub-tl">
				<div><b>Danas</b>3 kom · 12 €</div>
				<div><b>Za 3 mjeseca</b>3 kom · 12 €</div>
				<div><b>Za 6 mjeseci</b>3 kom · 12 €</div>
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
			<p class="nk-sub-trust"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>Sigurno plaćanje karticom · 12 € svaka 3 mjeseca</p>
		</div>
	</div>
	<script>
	(function () {
		var box = document.querySelector('.nk-sub'); if (!box) return;
		var sel = box.querySelector('.nk-sub-select'), btn = box.querySelector('.nk-sub-btn'), err = box.querySelector('.nk-sub-err');
		btn.addEventListener('click', function () {
			var izbrana = sel.value;
			btn.disabled = true; err.style.display = 'none';
			fetch(box.getAttribute('data-api') + 'checkout', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ velikost: izbrana, nazaj: location.href.split('?')[0] }) })
				.then(function (r) { return r.json(); })
				.then(function (d) { if (d && d.url) { location.href = d.url; } else { throw new Error(); } })
				.catch(function () { btn.disabled = false; err.textContent = 'Nešto nije u redu, pokušaj ponovno.'; err.style.display = 'block'; });
		});
	})();
	</script>
	<?php
}

/* ---------- REST: checkout, portal, webhook ---------- */

add_action( 'rest_api_init', function () {
	register_rest_route( 'noriks-narocnina/v1', '/checkout', array(
		'methods'             => 'POST',
		'callback'            => 'noriks_narocnina_rest_checkout',
		'permission_callback' => '__return_true',
	) );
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

function noriks_narocnina_rest_checkout( WP_REST_Request $req ) {
	$nacin = noriks_narocnina_nacin();
	$cena  = $nacin ? NORIKS_NAROCNINA_CENE[ $nacin ] : '';
	$v     = strtoupper( (string) $req->get_param( 'velikost' ) );
	if ( ! $cena || ! in_array( $v, NORIKS_NAROCNINA_VELIKOSTI, true ) ) {
		return new WP_REST_Response( array( 'napaka' => 'neveljavno' ), 400 );
	}
	$nazaj = esc_url_raw( (string) $req->get_param( 'nazaj' ) );
	if ( ! $nazaj || strpos( $nazaj, home_url() ) !== 0 ) {
		$nazaj = home_url( '/' );
	}
	$meta = array( 'velikost' => $v, 'sku' => NORIKS_NAROCNINA_SKU_PAKETA . '-' . $v, 'trg' => 'hr' );
	$s    = noriks_narocnina_stripe( 'POST', 'checkout/sessions', array(
		'mode'                         => 'subscription',
		'line_items'                   => array( array( 'price' => $cena, 'quantity' => 1 ) ),
		'success_url'                  => add_query_arg( 'narocnina', 'hvala', $nazaj ) . '&sid={CHECKOUT_SESSION_ID}',
		'cancel_url'                   => $nazaj,
		'locale'                       => 'hr',
		'shipping_address_collection'  => array( 'allowed_countries' => array( 'HR' ) ),
		'phone_number_collection'      => array( 'enabled' => 'true' ),
		'billing_address_collection'   => 'auto',
		'metadata'                     => $meta,
		'subscription_data'            => array( 'metadata' => $meta ),
	) );
	if ( is_wp_error( $s ) ) {
		noriks_narocnina_log( 'checkout napaka: ' . $s->get_error_message() );
		return new WP_REST_Response( array( 'napaka' => 'stripe' ), 502 );
	}
	return new WP_REST_Response( array( 'url' => $s['url'] ), 200 );
}

function noriks_narocnina_rest_portal( WP_REST_Request $req ) {
	$sid = (string) $req->get_param( 'sid' );
	if ( strpos( $sid, 'cs_' ) !== 0 ) {
		return new WP_REST_Response( array( 'napaka' => 'neveljavno' ), 400 );
	}
	$s = noriks_narocnina_stripe( 'GET', 'checkout/sessions/' . rawurlencode( $sid ) );
	if ( is_wp_error( $s ) || empty( $s['customer'] ) ) {
		return new WP_REST_Response( array( 'napaka' => 'ni najdeno' ), 404 );
	}
	$p = noriks_narocnina_stripe( 'POST', 'billing_portal/sessions', array(
		'customer'   => $s['customer'],
		'return_url' => (string) ( $s['cancel_url'] ?? home_url( '/' ) ),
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
		// Račun preberemo znova z našo (fiksno) verzijo API-ja, da je oblika podatkov vedno enaka.
		$racun = noriks_narocnina_stripe( 'GET', 'invoices/' . rawurlencode( (string) ( $e['data']['object']['id'] ?? '' ) ) );
		$r     = is_wp_error( $racun ) ? $racun : noriks_narocnina_ustvari_narocilo( $racun );
		if ( is_wp_error( $r ) ) {
			noriks_narocnina_log( 'invoice.paid napaka: ' . $r->get_error_message() );
			return new WP_REST_Response( array( 'ok' => false, 'napaka' => $r->get_error_message() ), 500 ); // Stripe poskusi znova
		}
	} elseif ( $e['type'] === 'customer.subscription.deleted' ) {
		noriks_narocnina_log( 'naročnina odpovedana: ' . ( $e['data']['object']['id'] ?? '' ) );
	}
	return new WP_REST_Response( array( 'ok' => true ), 200 );
}

/* ---------- naročilo za vsako plačilo ---------- */

function noriks_narocnina_ustvari_narocilo( $racun ) {
	$cena = NORIKS_NAROCNINA_CENE[ noriks_narocnina_nacin() ] ?? '';
	$nas  = false;
	foreach ( $racun['lines']['data'] ?? array() as $vrstica ) {
		if ( ( $vrstica['price']['id'] ?? '' ) === $cena ) {
			$nas = true;
		}
	}
	if ( ! $nas || empty( $racun['subscription'] ) ) {
		return true; // ni naša naročnina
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

	// Naslov: shranjen v metapodatkih naročnine; prvič ga vzamemo iz Checkouta in shranimo.
	if ( empty( ( $m['naslov_ulica'] ?? '' ) ) ) {
		$seje = noriks_narocnina_stripe( 'GET', 'checkout/sessions', array( 'subscription' => $sub['id'], 'limit' => 1 ) );
		$cs   = ( ! is_wp_error( $seje ) && ! empty( $seje['data'][0] ) ) ? $seje['data'][0] : array();
		$sh   = $cs['shipping_details'] ?? array();
		$cd   = $cs['customer_details'] ?? array();
		$a    = $sh['address'] ?? ( $cd['address'] ?? array() );
		$nov  = array(
			'ime'           => (string) ( $sh['name'] ?? ( $cd['name'] ?? '' ) ),
			'email'         => (string) ( $cd['email'] ?? '' ),
			'telefon'       => (string) ( $cd['phone'] ?? '' ),
			'naslov_ulica'  => (string) ( $a['line1'] ?? '' ),
			'naslov_ulica2' => (string) ( $a['line2'] ?? '' ),
			'naslov_posta'  => (string) ( $a['postal_code'] ?? '' ),
			'naslov_kraj'   => (string) ( $a['city'] ?? '' ),
			'naslov_drzava' => (string) ( $a['country'] ?? 'HR' ),
		);
		if ( $nov['naslov_ulica'] === '' ) {
			return new WP_Error( 'nk_naslov', 'Ni naslova za ' . $sub['id'] );
		}
		noriks_narocnina_stripe( 'POST', 'subscriptions/' . rawurlencode( $sub['id'] ), array( 'metadata' => $nov ) );
		$m = array_merge( $m, $nov );
	}

	$sku = (string) ( $m['sku'] ?? '' );
	$pid = $sku ? wc_get_product_id_by_sku( $sku ) : 0;
	$var = $pid ? wc_get_product( $pid ) : null;
	if ( ! $var ) {
		return new WP_Error( 'nk_sku', 'Ni izdelka ' . $sku );
	}

	$deli    = preg_split( '/\s+/', trim( (string) ( $m['ime'] ?? '' ) ), 2 );
	$naslov  = array(
		'first_name' => $deli[0] ?? '',
		'last_name'  => $deli[1] ?? '',
		'address_1'  => ( $m['naslov_ulica'] ?? '' ),
		'address_2'  => ( $m['naslov_ulica2'] ?? '' ),
		'postcode'   => ( $m['naslov_posta'] ?? '' ),
		'city'       => ( $m['naslov_kraj'] ?? '' ),
		'country'    => ( $m['naslov_drzava'] ?? '' ) ?: 'HR',
		'phone'      => ( $m['telefon'] ?? '' ),
	);
	$ciklus = ( ( $racun['billing_reason'] ?? '' ) === 'subscription_create' ) ? 'prvo' : 'ponovno';

	$order = wc_create_order( array( 'created_via' => 'noriks-narocnina' ) );
	$order->add_product( $var, 1, array( 'subtotal' => NORIKS_NAROCNINA_ZNESEK, 'total' => NORIKS_NAROCNINA_ZNESEK ) );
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
	$order->update_meta_data( '_nk_sub_ciklus', $ciklus );
	$order->calculate_totals( false );
	$order->add_order_note( sprintf( 'Pretplata na bokserice (%s plaćanje), Stripe %s, račun %s.', $ciklus, $sub['id'], $racun['id'] ) );
	$order->save();
	$order->payment_complete( (string) ( $racun['payment_intent'] ?? $racun['charge'] ?? '' ) );
	noriks_narocnina_log( 'naročilo #' . $order->get_id() . ' za ' . $racun['id'] );
	return true;
}
