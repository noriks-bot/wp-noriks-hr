<?php
/** Stran izdelka NORIKS TOP7: nakup, bozic, zakaj, sestavine, paketi, deklaracija, nacini, pred/po, primerjava, vprasanja. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header( 'top7' );
$id = noriks_top7_id(); $p = wc_get_product( $id );
$slike = array_filter( array_merge( array( $p->get_image_id() ), $p->get_gallery_image_ids() ) );
?>
<main>
<?php if ( function_exists( 'wc_print_notices' ) ) { echo '<div class="t7-w">'; wc_print_notices(); echo '</div>'; } ?>
<section class="t7-nakup t7-w" id="t7-nakup">
  <div class="t7-gal">
    <div class="t7-gal-v">
      <?php foreach ( array_values( $slike ) as $i => $s ) { echo wp_get_attachment_image( $s, 'full', false, array( 'class' => $i ? '' : 'on', 'loading' => $i ? 'lazy' : 'eager' ) ); } ?>
      <button type="button" data-gal="-1" aria-label="Prejšnja slika"><?php echo t7_ico( 'levo' ); ?></button><button type="button" data-gal="1" aria-label="Naslednja slika"><?php echo t7_ico( 'desno' ); ?></button>
    </div>
    <div class="t7-gal-m"><?php foreach ( array_values( $slike ) as $i => $s ) { echo '<button type="button" class="' . ( $i ? '' : 'on' ) . '" data-slika="' . (int) $i . '" aria-label="Slika ' . (int) ( $i + 1 ) . '">' . wp_get_attachment_image( $s, 'thumbnail' ) . '</button>'; } ?></div>
  </div>
  <form class="t7-info" method="post" action="<?php echo esc_url( get_permalink( $id ) ); ?>">
    <p class="t7-nad">Zeliščno-sadni koncentrat · 500 ml</p>
    <h1><?php echo esc_html( $p->get_name() ); ?></h1>
    <p class="t7-cena"><b data-cena>€13,90</b><s>€22,50</s><span class="t7-zn"><?php echo t7_ico( 'oznaka' ); ?>Prihranite <i data-proc>38</i> %</span></p>
    <button type="button" class="t7-bozic" data-kopiraj="XMAS15"><img src="<?php echo t7_img( 'steklenica-m' ); ?>" alt=""><span><small>Božična cena · koda XMAS15</small><b data-cena15>€11,82</b> / steklenico<i>Klikni in kopiraj kodo</i></span><strong>−15 %<small>na vse</small></strong></button>
    <p class="t7-tags"><span>INGVER</span><span>KURKUMA</span><span>CITRUSI</span></p>
    <ul class="t7-tocke">
      <li><?php echo t7_ico( 'list' ); ?>Sedem sestavin v eni steklenici</li>
      <li><?php echo t7_ico( 'strela' ); ?>Izrazit, pikanten okus ingverja</li>
      <li><?php echo t7_ico( 'steklenica' ); ?>Koncentrat: 1 del TOP7 na 6 delov vode</li>
      <li><?php echo t7_ico( 'kaplja' ); ?>Brez dodanega sladkorja (sladkorji iz sadja)</li>
      <li><?php echo t7_ico( 'evro' ); ?>Do 17 pijač na steklenico, manj kot 1 € na dan</li>
    </ul>
    <a class="t7-dekl" href="#t7-deklaracija">Deklaracija izdelka →</a>
    <div class="t7-kol">
      <h3>Kupite več, prihranite več</h3>
      <div class="t7-kol-v"><span class="t7-st"><button type="button" data-kol="-1" aria-label="Manj">−</button><input type="number" name="quantity" value="1" min="1" max="30" aria-label="Količina"><button type="button" data-kol="1" aria-label="Več">+</button></span><b data-cena>€13,90</b><small>/ steklenico</small><s>€22,50</s><span class="t7-zn"><i data-proc>38</i> % popust</span></div>
      <div class="t7-nap"><p data-nasvet></p><div><i data-crta></i></div><p class="t7-dost"><?php echo t7_ico( 'tovornjak' ); ?><span data-dostava></span></p></div>
    </div>
    <div class="t7-akt"><span class="t7-jelka" aria-hidden="true">🎄</span><p><small>Božič · koda XMAS15</small><b>Dodatnih <em>15 %</em> popusta na vse</b></p><button type="button" data-kupon><?php echo t7_ico( 'darilo' ); ?><span>Aktiviraj božično ponudbo</span></button></div>
    <input type="hidden" name="add-to-cart" value="<?php echo (int) $id; ?>"><input type="hidden" name="t7_kupon" value="">
    <button type="submit" class="t7-btn t7-btn-v">Dodajte v košarico · <span data-skupaj>€13,90</span> <s data-redna>€22,50</s></button>
    <h3 class="t7-vec">Prihranite več s paketno ponudbo</h3>
    <?php foreach ( array( 3, 5, 7, 10 ) as $k ) : $c = noriks_top7_cena( $k ); ?>
    <button type="submit" class="t7-paket" data-paket="<?php echo (int) $k; ?>">
      <?php echo t7_paket( $k ); ?>
      <span><b>Kupite <?php echo (int) $k; ?> <?php echo t7_stekl( $k ); ?><?php if ( 5 === $k ) { echo ' <i class="t7-zn">Najboljša izbira</i>'; } ?></b><em>🎁 s kodo XMAS15: <?php echo t7_eur( $c * $k * 0.85 ); ?></em><strong><?php echo t7_eur( $c ); ?></strong> / steklenico <i class="t7-p">−<?php echo t7_proc( $c ); ?> %</i><small>Skupaj <?php echo t7_eur( $c * $k ); ?> <s><?php echo t7_eur( NORIKS_TOP7_REDNA * $k ); ?></s></small></span>
      <u aria-hidden="true">+</u><?php if ( $c * $k >= 70 ) { echo '<i class="t7-bd">' . t7_ico( 'tovornjak' ) . 'Brezplačna dostava</i>'; } ?>
    </button>
    <?php endforeach; ?>
    <div class="t7-doma"><?php for ( $i = 1; $i <= 4; $i++ ) { echo '<img loading="lazy" src="' . t7_img( 'doma-' . $i ) . '" alt="Priprava napitka TOP7 doma">'; } ?></div>
    <div class="t7-zaup"><span><?php echo t7_ico( 'tovornjak' ); ?>Plačilo po povzetju</span><span><?php echo t7_ico( 'list' ); ?>7 sestavin, nič odveč</span><span><?php echo t7_ico( 'kljucavnica' ); ?>Varno plačilo</span></div>
    <?php foreach ( array(
        'Kaj, če steklenica prispe razbita?' => 'Fotografirajte paket in nam pišite na info@noriks.com. Uredili bomo zamenjavo ali vračilo denarja.',
        'Je to sladek sirup?' => 'Ne. TOP7 je koncentrat brez dodanega sladkorja. Rahla sladkoba pride iz jabolka in citrusov, v ospredju pa je pikanten ingver.',
        'Koliko koncentrata je v steklenici in kako dolgo zdrži?' => 'V steklenici je 500 ml, kar zadošča za približno 17 pijač. Odprto steklenico hranite v hladilniku in porabite v 10 dneh.',
    ) as $v => $o ) { echo '<details class="t7-mini"><summary>' . esc_html( $v ) . '</summary><p>' . esc_html( $o ) . '</p></details>'; } ?>
  </form>
</section>
<?php t7_bozic(); t7_zakaj(); t7_sestavine(); t7_paketi(); t7_deklaracija(); t7_nacini(); t7_pred_po(); t7_primerjava(); t7_vprasanja(); t7_opomba(); ?>
<div class="t7-lepi" hidden><img src="<?php echo t7_img( 'steklenica-m' ); ?>" alt=""><span><b>Noriks TOP7</b><small><i data-cena>€13,90</i> / steklenico</small></span><a class="t7-btn" href="#t7-nakup" data-oddaj>Dodajte v košarico · <span data-skupaj>€13,90</span></a></div>
</main>
<?php get_footer( 'top7' );
