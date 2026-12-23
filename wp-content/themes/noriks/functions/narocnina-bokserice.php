<?php
/**
 * Naročnina na bokserice — PRIPRAVA (23. 12. 2026).
 *
 * Gumb "Pretplati se" pod gumbom "Dodaj u košaricu" na ORTO boksericah
 * (SKU NORIKS-BOXERS-ORTO): 3 bokserice svaka 3 mjeseca za 12 €.
 *
 * Zaenkrat samo videz: gumb še ničesar ne doda v košarico (to bo naslednji projekt).
 * Prikaže se SAMO na devhr.noriks.com — na produkciji se ne izriše, tudi če se HR objavi.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function noriks_narocnina_box_vklopljena() {
	if ( ! function_exists( 'is_product' ) || ! is_product() ) {
		return false;
	}
	$host = (string) wp_parse_url( home_url(), PHP_URL_HOST );
	if ( strpos( $host, 'devhr.' ) !== 0 ) {
		return false;
	}
	$product = wc_get_product( get_the_ID() );
	return $product && $product->get_sku() === 'NORIKS-BOXERS-ORTO';
}

add_action( 'woocommerce_after_add_to_cart_button', 'noriks_narocnina_box_render', 12 );
function noriks_narocnina_box_render() {
	if ( ! noriks_narocnina_box_vklopljena() ) {
		return;
	}
	?>
	<style>
		.nk-sub { margin: 12px 0 4px; }
		.nk-sub-btn {
			display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 3px;
			width: 100%; box-sizing: border-box; margin: 0; padding: 10px 16px;
			background: #fff; color: #cc0000; border: 2px solid #cc0000; border-radius: 8px;
			cursor: pointer; font-family: inherit; text-align: center; line-height: 1.2;
			transition: background-color .15s ease, color .15s ease;
		}
		.nk-sub-btn:hover, .nk-sub-btn:focus-visible { background: #cc0000; color: #fff; outline: none; }
		.nk-sub-btn .nk-sub-main { font-size: 17px; font-weight: 600; text-transform: uppercase; }
		.nk-sub-btn .nk-sub-note { font-size: 14px; font-weight: 500; }
	</style>
	<div class="nk-sub">
		<button type="button" class="nk-sub-btn" data-sub-kom="3" data-sub-mjeseci="3" data-sub-cijena="12">
			<span class="nk-sub-main">Pretplati se – 12 €</span>
			<span class="nk-sub-note">3 bokserice svaka 3 mjeseca za 12 €</span>
		</button>
	</div>
	<?php
}
