<?php /** Glava samo za NORIKS TOP7. */ require_once get_template_directory() . '/top7/deli.php'; ?><!doctype html>
<html lang="sl-SI">
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="page" class="t7">
<div class="t7-promo">
  <span class="t7-lucke" aria-hidden="true"></span>
  <div class="t7-promo-in">
    <span class="t7-promo-t"><small>Božična akcija</small><b>Dodatnih <em>−15 %</em> na vse</b></span>
    <button type="button" class="t7-koda" data-kopiraj="XMAS15">XMAS15</button>
    <span class="t7-ura" data-do="2026-12-25T00:00:00+01:00"><i><b data-d>0</b>D</i><i><b data-h>0</b>H</i><i><b data-m>0</b>MIN</i><i><b data-s>0</b>SEK</i></span>
  </div>
</div>
<header class="t7-head">
  <nav class="t7-nav" aria-label="Glavni meni">
    <a href="<?php echo esc_url( noriks_top7_domaca_url() ); ?>">Domov</a>
    <a href="<?php echo esc_url( noriks_top7_izdelek_url() ); ?>">Izdelek</a>
    <a class="t7-nav-k" href="mailto:info@noriks.com">Kontakt</a>
  </nav>
  <a class="t7-head-logo" href="<?php echo esc_url( noriks_top7_domaca_url() ); ?>"><?php echo noriks_top7_logo(); ?></a>
  <div class="t7-head-d">
    <span class="t7-jezik"><?php echo t7_ico( 'globus' ); ?>SI · EUR · SL</span>
    <a href="<?php echo esc_url( wc_get_cart_url() ); ?>" aria-label="Košarica" class="t7-kos"><?php echo t7_ico( 'torba' ); ?><?php $n = WC()->cart ? WC()->cart->get_cart_contents_count() : 0; if ( $n ) { echo '<b>' . (int) $n . '</b>'; } ?></a>
  </div>
</header>
