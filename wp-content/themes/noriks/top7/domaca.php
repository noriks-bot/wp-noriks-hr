<?php
/** Domaca stran NORIKS TOP7, vrstni red sekcij po predlogi. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header( 'top7' );
$u = esc_url( noriks_top7_izdelek_url() );
$video = get_template_directory_uri() . '/img/ginger/noriks-go7-domaca';
?>
<main>
<section class="t7-hero">
  <video autoplay muted loop playsinline poster="<?php echo esc_url( $video ); ?>.jpg"><source src="<?php echo esc_url( $video ); ?>.mp4" type="video/mp4"></video>
  <div>
    <p class="t7-hero-z">7 sestavin<i></i>🎄 Božič <?php echo esc_html( gmdate( 'Y' ) ); ?></p>
    <h1>Sedem sestavin. <em>Eno toplo darilo.</em></h1>
    <p>Pod smreko letos postavite koncentrat iz ingverja, kurkume, limone, limete, jabolka, črne kumine in črnega popra.<br><b>S kodo XMAS15 dodatnih −15 % na vse.</b></p>
    <p class="t7-hero-g"><a class="t7-btn t7-btn-r" href="<?php echo $u; ?>">🎁 Podarite TOP7</a><a class="t7-btn t7-btn-o" href="#t7-sestavine">Oglejte si 7 sestavin ↓</a></p>
    <ul><li><?php echo t7_ico( 'kljuka' ); ?>7 sestavin</li><li><?php echo t7_ico( 'kljuka' ); ?>Brez dodanega sladkorja*</li><li><?php echo t7_ico( 'kljuka' ); ?>Do 17 pijač</li></ul>
    <small>*Vsebuje sladkorje, ki so naravno prisotni v sadju.</small>
  </div>
</section>
<div class="t7-trak" aria-hidden="true"><div><?php for ( $i = 0; $i < 4; $i++ ) { echo '<b>TOP7</b><span>7 izbranih sestavin</span><span>Brez dodanega sladkorja</span><b>TOP7</b><span>3 načini uživanja</span><span>Do 17 pijač iz steklenice</span>'; } ?></div></div>
<section class="t7-izjava"><?php echo t7_sadje( array( 'limona', 'ingver', 'kurkuma', 'limeta', 'kumina', 'jabolko' ) ); ?><h2>Sedem sestavin iz narave. Ena preprosta navada za vsak dan.</h2><p><?php foreach ( t7_seznam() as $s ) { echo '<span>' . esc_html( $s[0] ) . '</span>'; } ?></p></section>
<section class="t7-film"><img loading="lazy" src="<?php echo t7_img( 'polnilnica-s' ); ?>" alt="Polnjenje steklenic"><h2>Od korenine do steklenice</h2></section>
<?php t7_bozic(); t7_paketi(); t7_deklaracija(); t7_zakaj(); t7_sestavine(); t7_pred_po(); ?>
<section class="t7-s t7-belo"><div class="t7-w"><p class="t7-nad t7-c">TOP7 doma</p><h2 class="t7-h">Natočite. Premešajte. Uživajte.</h2><p class="t7-pod">Priprava traja nekaj sekund, kozarec pa je vsakič drugačen.</p><div class="t7-doma t7-doma-v"><?php for ( $i = 1; $i <= 4; $i++ ) { echo '<a href="' . $u . '"><img loading="lazy" src="' . t7_img( 'doma-' . $i ) . '" alt="Priprava napitka TOP7 doma"><i>+</i></a>'; } ?></div></div></section>
<section class="t7-s"><div class="t7-w t7-zgodba"><img loading="lazy" src="<?php echo t7_img( 'zgodba' ); ?>" alt="Steklenica Noriks TOP7 v sadovnjaku"><div><p class="t7-oz">Naša ideja</p><h2>Preprosta zamisel.<br><em>Sedem dobrih razlogov.</em></h2><p>Želeli smo si napitek, ki ima res okus po ingverju in <b>ga z veseljem spijete vsak dan</b>. Brez dodanega sladkorja in brez dolgega seznama sestavin.</p><p>Zato se držimo enega pravila:</p><blockquote>V steklenico gre samo tisto, kar bi dali v svoj kozarec.</blockquote><p class="t7-podpis">Ekipa NORIKS</p><a class="t7-btn" href="<?php echo $u; ?>">Preizkusite TOP7 <?php echo t7_ico( 'puscica' ); ?></a></div></div></section>
<?php t7_nacini(); t7_primerjava(); ?>
<section class="t7-s"><form class="t7-w t7-ponudba" method="post" action="<?php echo $u; ?>"><div class="t7-pon-s"><span class="t7-zn">Do <i data-pijac>85</i> pijač</span><span data-pon-slika><?php echo t7_paket( 5 ); ?></span></div><div><p class="t7-nad">Pripravljeni?</p><h2>Izberite svoj paket TOP7.</h2>
<div class="t7-izbor"><?php foreach ( array( 1, 3, 5, 10 ) as $k ) { $c = noriks_top7_cena( $k ); echo '<label><input type="radio" name="quantity" value="' . (int) $k . '"' . ( 5 === $k ? ' checked' : '' ) . '><span><b>' . (int) $k . '</b>' . t7_stekl( $k ) . '</span><template>' . t7_paket( $k ) . '</template></label>'; } ?></div>
<p class="t7-cena"><b data-cena>€11,50</b><small>/ steklenico</small><s>€22,50</s><span class="t7-zn">−<i data-proc>49</i> %</span></p><p>Skupaj <b data-skupaj>€57,50</b> · prihranite <span data-prihranek>€55,00</span></p><p class="t7-dost"><?php echo t7_ico( 'tovornjak' ); ?><span data-dostava></span></p>
<input type="hidden" name="add-to-cart" value="<?php echo (int) noriks_top7_id(); ?>"><button class="t7-btn t7-btn-v" type="submit">Dodajte v košarico · <span data-skupaj>€57,50</span></button></div></form></section>
<?php t7_vprasanja(); ?>
<section class="t7-novice"><div class="t7-w"><div><h2>Več idej za vaš kozarec.</h2><p>Recepti, novosti in občasne ponudbe po e-pošti.</p></div><form data-novice><input type="email" required placeholder="E-pošta" aria-label="E-pošta"><button class="t7-btn">Prijavite se</button><p role="status"></p></form></div></section>
<?php t7_opomba(); ?>
</main>
<?php get_footer( 'top7' );
