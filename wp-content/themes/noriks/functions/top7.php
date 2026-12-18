<?php
/**
 * NORIKS TOP7 (demo, slovenscina): lastna glava, noga, stran izdelka in domaca stran.
 * Velja samo za izdelek s SKU NORIKS-TOP7 in stran s slugom homepage-top7; drugje se nic ne spremeni.
 * Predloge: top7/izdelek.php, top7/domaca.php, top7/deli.php, header-top7.php, footer-top7.php, css/top7.css
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

const NORIKS_TOP7_REDNA = 22.50;

/** Cena na steklenico po kolicini. */
function noriks_top7_cene() {
    return array( 1 => 13.90, 3 => 12.50, 5 => 11.50, 7 => 11.10, 10 => 10.40 );
}
function noriks_top7_cena( $kol ) {
    $c = 13.90;
    foreach ( noriks_top7_cene() as $od => $cena ) { if ( $kol >= $od ) { $c = $cena; } }
    return $c;
}
function noriks_top7_id() {
    static $id = null;
    if ( null === $id ) { $id = function_exists( 'wc_get_product_id_by_sku' ) ? (int) wc_get_product_id_by_sku( 'NORIKS-TOP7' ) : 0; }
    return $id;
}
function noriks_top7_izdelek_url() { return noriks_top7_id() ? get_permalink( noriks_top7_id() ) : home_url( '/' ); }
function noriks_top7_domaca_url() {
    $p = get_page_by_path( 'homepage-top7' );
    return $p ? get_permalink( $p ) : home_url( '/' );
}
/** '' | 'izdelek' | 'domaca' */
function noriks_top7_stran() {
    if ( ! did_action( 'wp' ) ) { return ''; }
    if ( is_page( 'homepage-top7' ) ) { return 'domaca'; }
    if ( is_singular( 'product' ) && noriks_top7_id() && get_queried_object_id() === noriks_top7_id() ) { return 'izdelek'; }
    return '';
}

add_filter( 'template_include', function ( $t ) {
    $s = noriks_top7_stran();
    return $s ? get_template_directory() . '/top7/' . $s . '.php' : $t;
}, 99999 );

add_filter( 'body_class', function ( $c ) {
    if ( noriks_top7_stran() ) { $c[] = 'tema-top7'; }
    return $c;
} );

add_action( 'wp_enqueue_scripts', function () {
    if ( ! noriks_top7_stran() ) { return; }
    $d = get_template_directory();
    wp_enqueue_style( 'noriks-top7', get_template_directory_uri() . '/css/top7.css', array(), filemtime( $d . '/css/top7.css' ) );
    wp_enqueue_script( 'noriks-top7', get_template_directory_uri() . '/js/top7.js', array(), filemtime( $d . '/js/top7.js' ), true );
}, 999 );

/** Kolicinska cena v kosarici, samo za TOP7. */
add_action( 'woocommerce_before_calculate_totals', function ( $cart ) {
    if ( ! $cart || ! noriks_top7_id() ) { return; }
    $kol = 0;
    foreach ( $cart->get_cart() as $i ) { if ( (int) $i['product_id'] === noriks_top7_id() ) { $kol += $i['quantity']; } }
    if ( ! $kol ) { return; }
    foreach ( $cart->get_cart() as $i ) {
        if ( (int) $i['product_id'] === noriks_top7_id() ) { $i['data']->set_price( noriks_top7_cena( $kol ) ); }
    }
}, 10050 );

/** Gumb "Aktiviraj": s TOP7 v kosarico doda se bozicni kupon. */
add_action( 'woocommerce_add_to_cart', function ( $k, $id ) {
    if ( (int) $id === noriks_top7_id() && ! empty( $_REQUEST['t7_kupon'] ) && ! WC()->cart->has_discount( 'xmas15' ) ) {
        WC()->cart->apply_coupon( 'xmas15' );
    }
}, 20, 2 );
add_filter( 'woocommerce_add_to_cart_redirect', function ( $url, $izdelek = null ) {
    return ( $izdelek && is_object( $izdelek ) && $izdelek->get_id() === noriks_top7_id() ) ? noriks_top7_izdelek_url() . '#kosarica' : $url;
}, 99, 2 );
/** Brezplacna dostava nad 70 EUR velja tudi s kuponom, samo kadar je v kosarici TOP7. */
add_filter( 'woocommerce_shipping_free_shipping_is_available', function ( $ok, $paket = array() ) {
    if ( $ok || ! noriks_top7_id() || ! WC()->cart ) { return $ok; }
    foreach ( WC()->cart->get_cart() as $i ) {
        if ( (int) $i['product_id'] === noriks_top7_id() ) { return (float) WC()->cart->get_displayed_subtotal() >= 70; }
    }
    return $ok;
}, 20, 2 );
