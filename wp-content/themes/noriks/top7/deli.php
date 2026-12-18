<?php
/** Skupni deli strani NORIKS TOP7. Besedila so lastna; trditev o zdravju, certifikatov in mnenj namenoma ni. */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function t7_img( $n ) {
    return esc_url( get_template_directory_uri() . '/img/top7/noriks-top7-' . $n . '.webp' );
}
function t7_eur( $v ) { return '€' . number_format( $v, 2, ',', '.' ); }
function t7_proc( $c ) { return (int) round( ( 1 - $c / NORIKS_TOP7_REDNA ) * 100 ); }
function t7_stekl( $k ) { return 1 === $k ? 'steklenica' : ( 3 === $k ? 'steklenice' : 'steklenic' ); }
function t7_ico( $n ) {
    $p = array(
        'kljuka'      => '<path d="m5 12.5 4.5 4.5L19 7.5"/>',
        'puscica'     => '<path d="M5 12h14M13 6l6 6-6 6"/>',
        'levo'        => '<path d="m15 5-7 7 7 7"/>',
        'desno'       => '<path d="m9 5 7 7-7 7"/>',
        'globus'      => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c3 3 3 15 0 18M12 3c-3 3-3 15 0 18"/>',
        'torba'       => '<path d="M5 8h14l1 13H4z"/><path d="M8.5 8V7a3.5 3.5 0 0 1 7 0v1"/>',
        'oznaka'      => '<path d="M3 12V4h8l10 10-8 8z"/><circle cx="7.5" cy="8" r="1.2"/>',
        'list'        => '<path d="M5 19C4 9 10 4 20 4c0 10-5 16-15 15zM5 19l8-8"/>',
        'strela'      => '<path d="M13 2 5 14h6l-1 8 8-12h-6z"/>',
        'steklenica'  => '<path d="M10 2h4v5l2 3v12H8V10l2-3zM8 14h8"/>',
        'kaplja'      => '<path d="M12 3c4 5 6 8 6 11a6 6 0 0 1-12 0c0-3 2-6 6-11z"/>',
        'evro'        => '<path d="M18 6a7 7 0 1 0 0 12M3 10h10M3 14h10"/>',
        'tovornjak'   => '<path d="M2 6h12v10H2zM14 10h4l3 3v3h-7z"/><circle cx="6.5" cy="17.5" r="2"/><circle cx="17" cy="17.5" r="2"/>',
        'darilo'      => '<path d="M3 8h18v4H3zM5 12h14v9H5zM12 8v13M12 8C7 8 7 3 9.5 3S12 8 12 8s0-5 2.5-5S17 8 12 8z"/>',
        'kljucavnica' => '<rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/>',
        'skodelica'   => '<path d="M4 9h13v6a5 5 0 0 1-5 5H9a5 5 0 0 1-5-5zM17 11h2a2 2 0 0 1 0 5h-2M8 3v3M12 3v3"/>',
    );
    return '<svg class="t7-i" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . ( isset( $p[ $n ] ) ? $p[ $n ] : '' ) . '</svg>';
}
function noriks_top7_logo() {
    return '<span class="t7-logo"><small>NORIKS</small><b>TOP7</b></span>';
}
/** Skupina steklenic za paket. */
function t7_paket( $k ) {
    return '<span class="t7-sk t7-sk-' . (int) $k . '">' . str_repeat( '<img loading="lazy" src="' . t7_img( 'steklenica-m' ) . '" alt="">', $k ) . '</span>';
}
function t7_sadje( $n ) {
    $h = '<span class="t7-sadje" aria-hidden="true">';
    foreach ( $n as $i => $s ) { $h .= '<img loading="lazy" class="f' . ( $i + 1 ) . '" src="' . t7_img( 'izrez-' . $s ) . '" alt="">'; }
    return $h . '</span>';
}
function t7_seznam() {
    return array(
        array( 'Ingver', 'ingver', 'Da napitku pikantnost in toploto, ki jo začutite že ob prvem požirku.' ),
        array( 'Kurkuma', 'kurkuma', 'Zaslužna za zlato barvo in mehko, zemeljsko aromo.' ),
        array( 'Limona', 'limona', 'Svežina in prijetna kislina, ki prebudi okus.' ),
        array( 'Limeta', 'limeta', 'Ublaži ostrino ingverja in doda citrusno noto.' ),
        array( 'Črna kumina', 'kumina', 'Majhno seme z bogatim, polnim okusom.' ),
        array( 'Črni poper', 'poper', 'Ščepec za topel, začinjen zaključek.' ),
        array( 'Jabolko', 'jabolko', 'Poskrbi za naravno sladkobo, brez dodanega sladkorja.' ),
    );
}

function t7_bozic() {
    $piramida = '';
    foreach ( array( 1, 2, 3, 4 ) as $v ) { $piramida .= '<div>' . str_repeat( '<img loading="lazy" src="' . t7_img( 'steklenica-m' ) . '" alt="">', $v ) . '</div>'; }
    $dni = max( 0, (int) floor( ( strtotime( '2026-12-25 00:00:00 +0100' ) - time() ) / DAY_IN_SECONDS ) );
    ?>
<section class="t7-xmas"><span class="t7-lucke" aria-hidden="true"></span><div class="t7-w">
  <div><p class="t7-xn">Božič · koda XMAS15</p><h2>Dodatnih<br><em>15 % popusta</em> na vse.</h2><p>Tudi Božiček ima letos v vreči TOP7. <b>Zdaj ga lahko dobite po isti ceni kot on.</b></p>
  <p><a class="t7-btn t7-btn-r" href="<?php echo esc_url( noriks_top7_izdelek_url() ); ?>#t7-nakup">Kupi po Božičkovi ceni <?php echo t7_ico( 'puscica' ); ?></a></p>
  <p class="t7-xk"><button type="button" class="t7-koda" data-kopiraj="XMAS15"><small>Koda</small>XMAS15</button><?php if ( $dni ) { echo '<span>🎄 Do božiča še <b>' . (int) $dni . ( 1 === $dni ? ' dan' : ' dni' ) . '</b></span>'; } ?></p></div>
  <div class="t7-pir" aria-hidden="true"><i class="k1">−15 %</i><i class="k2">−15 %</i><span>★</span><?php echo $piramida; ?><u class="j1">🎄</u><u class="j2">🎄</u></div>
</div></section>
<?php }

function t7_zakaj() { ?>
<section class="t7-s t7-tint" id="t7-zakaj"><?php echo t7_sadje( array( 'limona', 'kumina', 'limeta', 'jabolko' ) ); ?><div class="t7-w"><p class="t7-nad t7-c">Zakaj TOP7</p><h2 class="t7-h">Sedem sestavin. Ena steklenica.</h2><p class="t7-pod">Vse, kar bi sicer lupili, rezali in stiskali sami, vas že čaka v hladilniku.</p>
<div class="t7-zak"><div class="t7-zak-s"><img loading="lazy" src="<?php echo t7_img( 'polnilnica' ); ?>" alt="Polnjenje steklenic"><span><?php echo t7_ico( 'kljuka' ); ?>7 sestavin</span><span><?php echo t7_ico( 'kljuka' ); ?>Steklena embalaža</span></div><div class="t7-zak-k">
<?php foreach ( array(
    array( 'steklenica', '17 pijač iz ene steklenice', 'Pol litra koncentrata zadošča za približno 17 kozarcev.' ),
    array( 'evro', 'Manj kot 1 € na dan', 'Pri eni steklenici vas kozarec stane približno 0,82 €.' ),
    array( 'skodelica', 'Trije načini uživanja', 'Hladen z ledom, topel v čaju ali kot kratek shot.' ),
    array( 'list', '7 naravnih sestavin', 'Korenine, citrusi, jabolko in začimbe. To je vse.' ),
) as $k ) { echo '<div><i>' . t7_ico( $k[0] ) . '</i><p><b>' . esc_html( $k[1] ) . '</b>' . esc_html( $k[2] ) . '</p></div>'; } ?>
</div></div></div></section>
<?php }

function t7_sestavine() { ?>
<section class="t7-s" id="t7-sestavine"><div class="t7-w t7-w-s"><p class="t7-nad t7-c">V vsaki steklenici</p><h2 class="t7-h">Sedem sestavin in vsaka z razlogom.</h2><p class="t7-pod">Pikantno, kislo, sladko in začinjeno, v ravnovesju, ki ga prepoznate po prvem požirku.</p><div class="t7-ses"><?php foreach ( t7_seznam() as $i => $s ) { echo '<article><span>0' . (int) ( $i + 1 ) . '</span><img loading="lazy" src="' . t7_img( 's-' . $s[1] ) . '" alt="' . esc_attr( $s[0] ) . '"><h3>' . esc_html( $s[0] ) . '</h3><p>' . esc_html( $s[2] ) . '</p></article>'; } ?></div></div></section>
<?php }

function t7_paketi() {
    $n = array( 1 => 'Za prvi poskus', 3 => 'Za dobro navado', 5 => 'Najboljša izbira', 10 => 'Za vso družino' ); ?>
<section class="t7-s t7-tint" id="t7-paketi"><?php echo t7_sadje( array( 'limona', 'kumina', 'limeta', 'jabolko' ) ); ?><div class="t7-w"><h2 class="t7-h">Izberite svoj paket.<br>Prihranite do 54 %.</h2>
<form method="post" action="<?php echo esc_url( noriks_top7_izdelek_url() ); ?>"><input type="hidden" name="add-to-cart" value="<?php echo (int) noriks_top7_id(); ?>"><input type="hidden" name="t7_kupon" value="">
<div class="t7-akt"><span class="t7-jelka" aria-hidden="true">🎄🎁</span><p><small>Božič · koda XMAS15</small><b>Dodatnih <em>15 % popusta</em> na vse</b></p><button type="button" data-kupon><?php echo t7_ico( 'darilo' ); ?><span>Aktiviraj božično ponudbo</span></button></div>
<div class="t7-pk"><img class="t7-pk-o" loading="lazy" src="<?php echo t7_img( 'oseba' ); ?>" alt="Noriks TOP7 doma"><div class="t7-pk-g"><?php foreach ( $n as $k => $ime ) { $c = noriks_top7_cena( $k ); ?>
<article<?php echo 5 === $k ? ' class="naj"' : ''; ?>><?php if ( 5 === $k ) { echo '<u>Priporočamo</u>'; } ?><i class="t7-zn">−<?php echo t7_proc( $c ); ?> %</i><?php echo t7_paket( $k ); ?><h3><?php echo esc_html( $ime ); ?></h3><small><?php echo (int) $k . ' ' . t7_stekl( $k ); ?></small><p><b><?php echo t7_eur( $c ); ?></b> <s><?php echo t7_eur( NORIKS_TOP7_REDNA ); ?></s> / steklenico</p><em><?php echo t7_eur( $c * 0.85 ); ?> z XMAS15</em><?php if ( $c * $k >= 70 ) { echo '<i class="t7-bd">' . t7_ico( 'tovornjak' ) . 'Brezplačna dostava</i>'; } ?><button class="t7-btn" type="submit" name="quantity" value="<?php echo (int) $k; ?>">Dodajte <?php echo (int) $k . ' ' . ( 1 === $k ? 'steklenico' : t7_stekl( $k ) ) . ' ' . t7_ico( 'puscica' ); ?></button></article>
<?php } ?></div></div></form></div></section>
<?php }

function t7_deklaracija() { ?>
<section class="t7-s" id="t7-deklaracija"><div class="t7-w t7-dek"><div><p class="t7-oz">Brez skrivnosti</p><h2>Kaj je v steklenici.<br><em>Črno na belem.</em></h2><p>Seznam je kratek, zato ga lahko preberete, preden popijete prvi kozarec.</p><dl><div><dt>Sestavin</dt><dd>7 + voda</dd></div><div><dt>Količina</dt><dd>500 ml</dd></div><div><dt>Redčenje</dt><dd>1 : 6</dd></div></dl></div>
<div class="t7-list"><b>NORIKS TOP7</b><p>Zeliščno-sadni koncentrat</p><hr><p><strong>Sestavine:</strong> ingver, kurkuma, limona, limeta, jabolko, črna kumina, črni poper, voda.</p><p><strong>Priprava:</strong> 1 del koncentrata zmešajte s 6 deli vode. Pred uporabo pretresite.</p><p><strong>Shranjevanje:</strong> po odprtju v hladilniku, porabite v 10 dneh.</p><p><strong>Neto količina:</strong> 500 ml</p></div></div></section>
<?php }

function t7_nacini() { ?>
<section class="t7-s" id="t7-nacini"><div class="t7-w"><p class="t7-nad t7-c">Kako ga pripravite</p><h2 class="t7-h">Ena steklenica, trije načini.</h2><p class="t7-pod">Osnovno razmerje je 1 : 6, končno besedo pa ima vaš okus.</p><div class="t7-nac"><?php foreach ( array(
    array( 'hladno', 'Hladno', 'Z ledom, za osvežitev', 'Koncentrat prelijte s hladno vodo in dodajte nekaj kock ledu.', '1 del TOP7 + 6 delov hladne vode' ),
    array( 'toplo', 'Toplo', 'V skodelici, za miren večer', 'Vmešajte ga v toplo vodo ali čaj. Okus bo mehkejši, vonj pa močnejši.', '1 del TOP7 + 6 delov tople vode ali čaja' ),
    array( 'shot', 'Shot', 'Na hitro, za polno moč okusa', 'Majhen kozarček nerazredčenega koncentrata za ljubitelje pikantnega.', 'Približno 30 ml koncentrata' ),
) as $n ) { echo '<article><div><img loading="lazy" src="' . t7_img( $n[0] ) . '" alt="' . esc_attr( $n[2] ) . '"><span>' . esc_html( $n[1] ) . '</span></div><h3>' . esc_html( $n[2] ) . '</h3><p>' . esc_html( $n[3] ) . '</p><small>' . t7_ico( 'kaplja' ) . esc_html( $n[4] ) . '</small></article>'; } ?></div><p class="t7-c"><a class="t7-btn t7-btn-v" href="<?php echo esc_url( noriks_top7_izdelek_url() ); ?>#t7-nakup">Izberite paket · €13,90 <s>€22,50</s></a></p></div></section>
<?php }

function t7_pred_po() { ?>
<section class="t7-s"><div class="t7-w t7-pp"><div><p class="t7-oz">Od sadja do steklenice</p><h2>Vse to sadje.<br>V eni steklenici.</h2><p>Povlecite drsnik in poglejte, kaj se skriva za etiketo. Brez dodanega sladkorja in brez konzervansov.</p><p class="t7-znacke"><span><?php echo t7_ico( 'kljuka' ); ?>7 sestavin</span><span><?php echo t7_ico( 'kljuka' ); ?>Brez dodanega sladkorja*</span><span><?php echo t7_ico( 'kljuka' ); ?>Brez konzervansov</span></p><small>*Vsebuje sladkorje, ki so naravno prisotni v sadju.</small><p><a class="t7-btn" href="#t7-paketi">Izberite svoj paket <?php echo t7_ico( 'puscica' ); ?></a></p></div>
<div class="t7-dr" style="--x:50%"><img loading="lazy" src="<?php echo t7_img( 'po' ); ?>" alt="Steklenice Noriks TOP7"><img loading="lazy" class="pred" src="<?php echo t7_img( 'pred' ); ?>" alt="Sveže sestavine"><span>PRED</span><span>PO</span><i></i><input type="range" min="0" max="100" value="50" aria-label="Primerjava pred in po"></div></div></section>
<?php }

function t7_primerjava() { ?>
<section class="t7-s"><div class="t7-w"><p class="t7-nad t7-c">Primerjava</p><h2 class="t7-h">TOP7 in običajni sirupi</h2><table class="t7-pr"><thead><tr><td></td><th><u>Naša izbira</u><img loading="lazy" src="<?php echo t7_img( 'steklenica-m' ); ?>" alt="">TOP7</th><th><span class="t7-siv"></span>Običajni sirup</th></tr></thead><tbody><?php foreach ( array(
    array( 'kaplja', 'Brez dodanega sladkorja', 0 ), array( 'skodelica', 'Hladno, toplo ali kot shot', 0 ), array( 'list', '7 sestavin: korenine, sadje in začimbe', 0 ), array( 'strela', 'Izrazit, pikanten okus ingverja', 0 ), array( 'evro', 'Manj kot 1 € na kozarec', 1 ),
) as $v ) { echo '<tr><th>' . t7_ico( $v[0] ) . esc_html( $v[1] ) . '</th><td><i>✓</i></td><td><i class="' . ( $v[2] ? '' : 'ne' ) . '">' . ( $v[2] ? '✓' : '✕' ) . '</i></td></tr>'; } ?></tbody></table></div></section>
<?php }

function t7_vprasanja() {
    $n = 0; ?>
<section class="t7-s" id="t7-vprasanja"><div class="t7-w t7-faq"><div><p class="t7-oz">Dobro je vedeti</p><h2>Vprašate vi.<br>Odgovorimo mi.</h2><p>Zbrali smo tisto, kar ljudi pred prvim nakupom najbolj zanima.</p><p class="t7-mail"><small>Vas zanima še kaj?</small><a href="mailto:info@noriks.com">info@noriks.com</a></p></div><div><?php foreach ( array(
    'Kaj pa, če se steklenica med potjo razbije?' => 'Pošljite nam fotografijo na info@noriks.com in uredili bomo zamenjavo ali vračilo denarja.',
    'Koliko pijač dobim iz ene steklenice?' => 'Približno 17. Za en kozarec porabite okoli 30 ml koncentrata in šestkrat toliko vode. Pri večjih paketih je cena kozarca še nižja.',
    'Kaj vse je v TOP7?' => 'Ingver, kurkuma, limona, limeta, jabolko, črna kumina, črni poper in voda.',
    'Je to sok ali sirup?' => 'Nič od tega, je koncentrat. Razredčite ga z vodo ali čajem. Če je okus premočan, dodajte več vode.',
    'Ali vsebuje sladkor?' => 'Sladkorja ne dodajamo, sadje pa ga naravno vsebuje. Če imate sladkorno bolezen, ste noseči, dojite ali jemljete zdravila, se pred uživanjem posvetujte z zdravnikom.',
    'Zakaj ga ne bi naredil kar doma?' => 'Seveda ga lahko. Potrebujete sedem svežih sestavin, sokovnik in nekaj časa. TOP7 vam to delo prihrani.',
) as $v => $o ) { $n++; echo '<details' . ( 1 === $n ? ' open' : '' ) . '><summary><i>0' . (int) $n . '</i>' . esc_html( $v ) . '</summary><p>' . esc_html( $o ) . '</p></details>'; } ?></div></div></section>
<?php }

function t7_opomba() { echo '<div class="t7-op"><p>Živilo ni nadomestilo za uravnoteženo in raznovrstno prehrano ter zdrav način življenja. Zaradi močnih začimb naj se nosečnice, doječe matere in osebe, ki jemljejo zdravila, pred uživanjem posvetujejo z zdravnikom.</p></div>'; }
