<?php
/**
 * Posebna podoba glave, menija in noge za posamezen izdelek (IF / ELSE).
 * Vrne kljuc teme ali '' -> '' pomeni obicajno NORIKS glavo in nogo.
 * Nov izdelek: dodaj tip v $teme in datoteko css/tema-<kljuc>.css.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function noriks_izdelek_tema() {
    static $tema = null;
    if ( null !== $tema ) { return $tema; }
    if ( ! did_action( 'wp' ) ) { return ''; }
    $tema  = '';
    $teme  = array( 'ginger' => 'go7' ); // tip izdelka => kljuc teme
    if ( function_exists( 'is_product' ) && is_product() && function_exists( 'noriks_is_type' ) ) {
        foreach ( $teme as $tip => $kljuc ) {
            if ( noriks_is_type( $tip, get_queried_object_id() ) ) { $tema = $kljuc; break; }
        }
    }
    // strani, ki uporabljajo isto podobo (slug strani => kljuc teme)
    $strani = array( 'homepage-go7' => 'go7' );
    foreach ( $strani as $slug => $kljuc ) {
        if ( '' === $tema && is_page( $slug ) ) { $tema = $kljuc; }
    }
    return $tema;
}

/** Povezavi med izdelkom in domaco stranjo GO7. */
function noriks_go7_izdelek_url() {
    $id = function_exists( 'wc_get_product_id_by_sku' ) ? wc_get_product_id_by_sku( 'NORIKS-GINGER' ) : 0;
    return $id ? get_permalink( $id ) : home_url( '/' );
}
function noriks_go7_domaca_url() {
    $p = get_page_by_path( 'homepage-go7' );
    return ( $p && 'publish' === $p->post_status ) ? get_permalink( $p ) : home_url( '/' );
}

add_filter( 'body_class', function ( $c ) {
    $t = noriks_izdelek_tema();
    if ( $t ) { $c[] = 'tema-' . $t; }
    return $c;
} );

add_action( 'wp_enqueue_scripts', function () {
    $t = noriks_izdelek_tema();
    if ( ! $t ) { return; }
    $f = '/css/tema-' . $t . '.css';
    if ( file_exists( get_template_directory() . $f ) ) {
        wp_enqueue_style( 'noriks-tema-' . $t, get_template_directory_uri() . $f, array( 'header-style', 'footer-style' ), filemtime( get_template_directory() . $f ) );
    }
}, 99 );

/** Logotip NORIKS GO7 Ginger (oval z zlato obrobo, enak kot na etiketi). */
function noriks_go7_logo() {
    return '<svg class="go7-logo" viewBox="0 0 200 150" role="img" aria-label="NORIKS GO7 Ginger" xmlns="http://www.w3.org/2000/svg">'
        . '<ellipse cx="100" cy="75" rx="98" ry="73" fill="#00543f"/><ellipse cx="100" cy="75" rx="92" ry="67" fill="none" stroke="#c9a24b" stroke-width="2"/>'
        . '<g fill="#d8b25c"><path d="M100 14c6 6 6 14 0 21-6-7-6-15 0-21z"/><path d="M83 22c8 1 13 6 14 15-9-1-14-7-14-15z"/><path d="M117 22c0 8-5 14-14 15 1-9 6-14 14-15z"/></g>'
        . '<g font-family="Inter,Arial,sans-serif" text-anchor="middle" fill="#fbf6e6"><text x="102" y="56" font-size="15" font-weight="600" letter-spacing="5">NORIKS</text><text x="100" y="103" font-size="52" font-weight="800" letter-spacing="1">GO7</text></g>'
        . '<text x="102" y="124" font-family="Inter,Arial,sans-serif" text-anchor="middle" fill="#d8b25c" font-size="13" font-weight="600" letter-spacing="4">GINGER</text></svg>';
}

/** Kratek naslov /homepge-go7 vodi na domaco stran GO7. */
add_action( 'template_redirect', function () {
    if ( is_404() && 'homepge-go7' === trim( (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' ) ) {
        wp_safe_redirect( noriks_go7_domaca_url(), 302 );
        exit;
    }
}, 1 );
