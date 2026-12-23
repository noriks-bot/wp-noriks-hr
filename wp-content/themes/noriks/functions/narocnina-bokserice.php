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
		.nk-sub { margin: 14px 0 6px; }
		.nk-sub-ili { display: flex; align-items: center; gap: 12px; margin: 0 0 12px; color: #6b6b6b; font-size: 14px; text-transform: uppercase; letter-spacing: 1px; }
		.nk-sub-ili::before, .nk-sub-ili::after { content: ""; flex: 1; height: 1px; background: #d9d9d9; }
		.nk-sub-card { border: 2px solid #cc0000; border-radius: 8px; padding: 14px; background: #fff; color: #1a1a1a; }
		.nk-sub-head { display: flex; justify-content: space-between; align-items: flex-start; gap: 10px; }
		.nk-sub-title { font-size: 17px; font-weight: 700; line-height: 1.3; margin: 0; }
		.nk-sub-sub { font-size: 14px; color: #3d3d3d; margin: 2px 0 0; }
		.nk-sub-price { font-size: 22px; font-weight: 800; color: #cc0000; white-space: nowrap; line-height: 1.1; text-align: right; }
		.nk-sub-price small { display: block; font-size: 12px; font-weight: 500; color: #6b6b6b; }
		.nk-sub-list { list-style: none; margin: 10px 0 12px; padding: 0; display: grid; gap: 4px; }
		.nk-sub-list li { font-size: 14px; line-height: 1.35; margin: 0; padding: 0 0 0 22px; position: relative; }
		.nk-sub-list li::before { content: "✓"; position: absolute; left: 0; color: #cc0000; font-weight: 700; }
		.nk-sub-lbl { font-size: 14px; font-weight: 600; margin: 0 0 6px; }
		.nk-sub-sizes { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 8px; margin: 0 0 12px; }
		.nk-sub-sizes button { padding: 9px 0; border: 1.5px solid #d0d0d0; border-radius: 6px; background: #fff; color: #1a1a1a; font: 600 15px/1 inherit; cursor: pointer; }
		.nk-sub-sizes button.on { border-color: #cc0000; background: #fff3f3; color: #cc0000; }
		.nk-sub-btn { display: block; width: 100%; box-sizing: border-box; margin: 0; padding: 15px 16px; border: 0; border-radius: 8px; background: #cc0000; color: #fff; font: 600 17px/1.2 inherit; text-transform: uppercase; cursor: pointer; }
		.nk-sub-btn[disabled] { opacity: .6; cursor: wait; }
		.nk-sub-note { font-size: 12.5px; color: #6b6b6b; margin: 8px 0 0; text-align: center; line-height: 1.4; }
		.nk-sub-err { color: #cc0000; font-size: 13.5px; margin: 8px 0 0; text-align: center; display: none; }
		.nk-sub-ok { border: 2px solid #1e8e3e; border-radius: 8px; padding: 14px; background: #f0faf3; margin: 14px 0 6px; }
		.nk-sub-ok b { display: block; font-size: 16px; margin-bottom: 4px; color: #1e8e3e; }
		.nk-sub-ok a { display: inline-block; margin-top: 10px; font-weight: 600; color: #1a1a1a; text-decoration: underline; }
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
		<div class="nk-sub-ili">ili</div>
		<div class="nk-sub-card">
			<div class="nk-sub-head">
				<div>
					<p class="nk-sub-title">Pretplata na bokserice</p>
					<p class="nk-sub-sub">3 bokserice svaka 3 mjeseca</p>
				</div>
				<div class="nk-sub-price">12 €<small>/ 3 mjeseca</small></div>
			</div>
			<ul class="nk-sub-list">
				<li>3 bokserice u miješanim bojama</li>
				<li>Besplatna dostava</li>
				<li>Otkaži bilo kada</li>
			</ul>
			<p class="nk-sub-lbl">Odaberi veličinu</p>
			<div class="nk-sub-sizes">
				<?php foreach ( NORIKS_NAROCNINA_VELIKOSTI as $v ) : ?>
					<button type="button" data-v="<?php echo esc_attr( $v ); ?>"><?php echo esc_html( $v ); ?></button>
				<?php endforeach; ?>
			</div>
			<button type="button" class="nk-sub-btn">Pretplati se – 12 €</button>
			<p class="nk-sub-err"></p>
			<p class="nk-sub-note">Plaćanje karticom. Naplata 12 € danas, zatim automatski svaka 3 mjeseca.</p>
		</div>
	</div>
	<script>
	(function () {
		var box = document.querySelector('.nk-sub'); if (!box) return;
		var sizes = box.querySelectorAll('.nk-sub-sizes button'), btn = box.querySelector('.nk-sub-btn'), err = box.querySelector('.nk-sub-err'), izbrana = '';
		sizes.forEach(function (b) { b.addEventListener('click', function () { sizes.forEach(function (x) { x.classList.remove('on'); }); b.classList.add('on'); izbrana = b.getAttribute('data-v'); err.style.display = 'none'; }); });
		btn.addEventListener('click', function () {
			if (!izbrana) { err.textContent = 'Odaberi veličinu.'; err.style.display = 'block'; return; }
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
