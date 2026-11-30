<?php
/**
 * NORIKS sigurnosna kamera za prozor (orto-valuables) - 2K kamera koja se lijepi s unutarnje strane prozora - why sekcije po natancni strukturi originala.
 *
 * STRUKTURA ORIGINALA:
   0. galerija (13 slik) + paketi 1/2/4, mnenje, 3 UGC videi, harmonika (Why This Beats Doorbell Cameras, Product Details, How To Use, FAQs, Shipping, 90-Day Guarantee) - pri nas galerija + kartice ponud; vsebina harmonike v opisu in FAQ (FAQ_HR_valuables.php)
   1. "The Smarter Way To Protect Your Home" - tekoci trak 7 fotografij kupcev s kamero - pri nas karusel 7 fotografij kupcev
   2. "ATTENTION ... Before / After" - besedilo s 5 X + 5 kljukicami levo, video desno - pri nas video levo, besedilo (Prije / Poslije) desno
   3. "Security That Doesn't Charge You Monthly" - 4 znacilnosti z ikonami (2 levo, 2 desno) okoli slike kamere v sredini - pri nas sredina: 2 kartici levo, slika, 2 kartici desno
   4. "Hear What People Like You Say About It" - karusel 4-5 video mnenj (temna podlaga) - pri nas karusel 4 videov (izrezani deli brez vzganih angleskih podnapisov)
   5. "How it Works" - 3 koraki s slikami in stevilkami - pri nas 3 kartice s sliko in stevilko
   6. tekoci trak prednosti (Instant alerts / Easy to use / 24/7 protection / 2K video) - pri nas trak 4 prednosti z ikonami
   7. "Professional Security Without Professional Prices" - besedilo + 6 alinej levo, video desno - pri nas video desno, besedilo levo
   8. "Trusted by 72,494+ UK Homeowners" - karusel 4 mnenj s fotografijo - pri nas 3 kartice s fotografijo (120.000 kupaca namesto tuje stevilke)
   9. "6 More Reasons You'll Love It" - slika levo + 6 razsiritvenih vrstic z ikonami desno + trak statistike (72k/108k/10k) - pri nas slika levo + 6 harmonik; tuje stevilke izpuscene
  10. "Not Just Another Security Camera" - besedilo levo, primerjalna tabela desno (7 vrstic) - pri nas besedilo levo + <table> desno
  11. "Peace of Mind is Just One Click Away" - kolaz fotografij levo + 3 krogi statistike (95/94/90 %) desno - pri nas kolaz desno (cik-cak) + 3 krogi
  12. "90-Day Money Back Guarantee" - tuje jamstvo, pri nas NORIKS pogoji (30 dana)
   Izpusceno: "Burglar-Proof Home Guide Included" (brezplacna e-knjiga - ponudbe nimamo, tudi slika e-knjige iz galerije izpuscena), trak FAST SHIPPING / 90-DAY GUARANTEE, odstevalnik SALE ENDS, FAQ (14 vprasanj -> FAQ_HR_valuables.php), tuja znamka.
 * SLIKE: /img/valuables/noriks-valuables-kupac-1..7.webp, -znacajke.webp, -korak-1..3.webp, -mnenje-1..3.webp, -6-razloga.webp, -mir.webp
 * VIDEO: /img/valuables/noriks-valuables-prije-poslije.mp4, /img/valuables/noriks-valuables-profesionalna.mp4, /img/valuables/noriks-valuables-iskustvo-1.mp4 .. -iskustvo-4.mp4
 * BARVA ORIGINALA: #0b6bc4 (modra - gumbi, trak prednosti, poudarek "Protect" in glava tabele na originalu); svetel ton za --bg #eef5fc, akcent #0a5aa6
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$vl_u  = get_template_directory_uri() . '/img/valuables/';
$vl_ik = array(
	'oseba'  => '<circle cx="12" cy="8" r="3.5"/><path d="M5 20c0-3.9 3.1-7 7-7s7 3.1 7 7"/><path d="M3 4.5V3h1.5M21 4.5V3h-1.5M3 9.5V11h1.5M21 9.5V11h-1.5"/>',
	'alat'   => '<path d="M14.5 6.5a4 4 0 0 0-5.3 5.1L4 16.8 7.2 20l5.2-5.2a4 4 0 0 0 5.1-5.3l-2.4 2.4-2.6-.6-.6-2.6z"/>',
	'novac'  => '<rect x="2.5" y="6" width="19" height="12" rx="2"/><circle cx="12" cy="12" r="2.6"/><path d="M4 4l16 16"/>',
	'oko'    => '<path d="M2 12s3.6-6.5 10-6.5S22 12 22 12s-3.6 6.5-10 6.5S2 12 2 12z"/><circle cx="12" cy="12" r="3"/>',
	'zvono'  => '<path d="M6 16V11a6 6 0 0 1 12 0v5l1.5 2h-15z"/><path d="M10 20a2 2 0 0 0 4 0"/>',
	'dlan'   => '<path d="M8 11V5.5a1.5 1.5 0 0 1 3 0V11M11 10V4.5a1.5 1.5 0 0 1 3 0V11M14 10.5V6a1.5 1.5 0 0 1 3 0v8a6 6 0 0 1-6 6h-.5A5.5 5.5 0 0 1 5 14.5V12a1.5 1.5 0 0 1 3 0"/>',
	'stit'   => '<path d="M12 3l7 3v5.5c0 4.4-3 8.2-7 9.5-4-1.3-7-5.1-7-9.5V6z"/><path d="M9 12l2 2 4-4"/>',
	'video'  => '<rect x="2.5" y="6.5" width="13" height="11" rx="2"/><path d="M15.5 10.5l6-3.5v10l-6-3.5"/>',
	'sat'    => '<circle cx="12" cy="13" r="7.5"/><path d="M12 9v4l2.5 1.5M9.5 2.5h5"/>',
	'kuca'   => '<path d="M3 11l9-7.5 9 7.5"/><path d="M5.5 9.5V20h13V9.5"/><path d="M10 20v-5h4v5"/>',
	'film'   => '<rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 9h18M8 4l2 5M14 4l2 5"/>',
	'kamere' => '<rect x="3" y="3" width="8" height="8" rx="1.5"/><rect x="13" y="3" width="8" height="8" rx="1.5"/><rect x="3" y="13" width="8" height="8" rx="1.5"/><rect x="13" y="13" width="8" height="8" rx="1.5"/>',
	'nevid'  => '<path d="M3 3l18 18"/><path d="M10.6 5.6A9.7 9.7 0 0 1 12 5.5c6.4 0 10 6.5 10 6.5a17 17 0 0 1-3 3.6M6.6 6.6C3.7 8.4 2 12 2 12s3.6 6.5 10 6.5a9.6 9.6 0 0 0 4.4-1"/>',
	'smjer'  => '<path d="M12 3v18M3 12h18"/><path d="M8.5 6.5L12 3l3.5 3.5M8.5 17.5L12 21l3.5-3.5M6.5 8.5L3 12l3.5 3.5M17.5 8.5L21 12l-3.5 3.5"/>',
	'da'     => '<path d="M5 12.5l4.5 4.5L19 7.5"/>',
	'ne'     => '<path d="M7 7l10 10M17 7L7 17"/>',
);
$vl_svg = function ( $d, $s = 24 ) {
	return '<svg viewBox="0 0 24 24" width="' . (int) $s . '" height="' . (int) $s . '" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $d . '</svg>';
};
$vl_vid = function ( $ime, $alt ) use ( $vl_u ) {
	return '<video autoplay muted loop playsinline webkit-playsinline preload="metadata" poster="' . esc_url( $vl_u . $ime . '.jpg' ) . '" aria-label="' . esc_attr( $alt ) . '"><source src="' . esc_url( $vl_u . $ime . '.mp4' ) . '" type="video/mp4"></video>';
};
?>
<div class="wsvl">

<section class="wsvl__s wsvl__s--bg"><div class="wsvl__v">
	<div class="wsvl__kicker wsvl__c">Ocjena 4,8 · 120.000 kupaca</div>
	<h2 class="wsvl__h2 wsvl__c">Pametniji način da <em>zaštitite</em> svoj dom</h2>
	<p class="wsvl__p wsvl__c">Kupci koji su kameru već zalijepili na svoj prozor – i više ne brinu što se događa ispred kuće dok nisu tu.</p>
	<div class="wsvl__kar">
		<?php
		for ( $i = 1; $i <= 7; $i++ ) {
			echo '<figure class="wsvl__km"><img src="' . esc_url( $vl_u . 'noriks-valuables-kupac-' . $i . '.webp' ) . '" alt="Kupac drži NORIKS sigurnosnu kameru za prozor" decoding="async"></figure>';
		}
		?>
	</div>
</div></section>

<section class="wsvl__s"><div class="wsvl__v wsvl__dva">
	<div class="wsvl__media"><?php echo $vl_vid( 'noriks-valuables-prije-poslije', 'NORIKS kamera se lijepi na prozor i prikazuje snimke na mobitelu' ); ?></div>
	<div>
		<div class="wsvl__kicker">Za vlasnike kuća i stanova</div>
		<h2 class="wsvl__h2">Ne dopustite da vas netko <em>okrade u vlastitom domu</em></h2>
		<span class="wsvl__oz wsvl__oz--ne">Prije</span>
		<ul class="wsvl__lst">
			<li><span class="wsvl__x"><?php echo $vl_svg( $vl_ik['ne'], 12 ); ?></span><span>U vlastitom domu se <strong>ne osjećate sigurno</strong></span></li>
			<li><span class="wsvl__x"><?php echo $vl_svg( $vl_ik['ne'], 12 ); ?></span><span>Dosta vam je <strong>mjesečnih pretplata</strong> za lažne uzbune i mutne snimke</span></li>
			<li><span class="wsvl__x"><?php echo $vl_svg( $vl_ik['ne'], 12 ); ?></span><span>Ne možete se opustiti kad niste kod kuće jer <strong>brinete zbog krađe paketa ili provale</strong></span></li>
			<li><span class="wsvl__x"><?php echo $vl_svg( $vl_ik['ne'], 12 ); ?></span><span>Ne želite <strong>bušiti rupe</strong>, penjati se na ljestve ni komplicirano montirati</span></li>
			<li><span class="wsvl__x"><?php echo $vl_svg( $vl_ik['ne'], 12 ); ?></span><span>Propustili ste snimke zbog <strong>kašnjenja, zrnate slike ili punjenja baterije</strong></span></li>
		</ul>
		<span class="wsvl__oz">Poslije</span>
		<ul class="wsvl__lst">
			<li><span class="wsvl__ok"><?php echo $vl_svg( $vl_ik['da'], 12 ); ?></span><span>Zaštićeni ste <strong>kristalno jasnom 2K snimkom</strong> danju i noću</span></li>
			<li><span class="wsvl__ok"><?php echo $vl_svg( $vl_ik['da'], 12 ); ?></span><span>Platite jednom i imate zaštitu 0–24 – <strong>bez mjesečne pretplate i skrivenih troškova</strong></span></li>
			<li><span class="wsvl__ok"><?php echo $vl_svg( $vl_ik['da'], 12 ); ?></span><span><strong>Mirno spavate</strong> jer znate da ćete dobiti trenutnu obavijest za ono što je važno</span></li>
			<li><span class="wsvl__ok"><?php echo $vl_svg( $vl_ik['da'], 12 ); ?></span><span>Imate <strong>jasne dokaze</strong> s kojima policija i osiguranje mogu raditi</span></li>
			<li><span class="wsvl__ok"><?php echo $vl_svg( $vl_ik['da'], 12 ); ?></span><span>Postavljate je za <strong>manje od 5 minuta</strong> – odlijepite, zalijepite, povežite, gotovo</span></li>
		</ul>
	</div>
</div></section>

<section class="wsvl__s wsvl__s--bg"><div class="wsvl__v">
	<div class="wsvl__kicker wsvl__c">NORIKS vam daje</div>
	<h2 class="wsvl__h2 wsvl__c">Zaštita koja vam <em>ne naplaćuje svaki mjesec</em></h2>
	<p class="wsvl__p wsvl__c">Puna funkcija za zaustavljanje kradljivaca – u maloj kameri koja stoji iza stakla.</p>
	<div class="wsvl__sred">
		<div class="wsvl__sc">
			<div class="wsvl__sf"><span class="wsvl__ki"><?php echo $vl_svg( $vl_ik['oseba'], 26 ); ?></span><h3>AI prepoznavanje osoba</h3><p>Bez lažnih uzbuna zbog kućnih ljubimaca, drveća ili automobila. Obavijest stiže samo kad netko zakorači na vaše imanje.</p></div>
			<div class="wsvl__sf"><span class="wsvl__ki"><?php echo $vl_svg( $vl_ik['alat'], 26 ); ?></span><h3>Postavljanje za 5 minuta</h3><p>Bez bušilice, ljestava i alata. Zalijepite je na bilo koji prozor, uključite i povežite – gotovo za manje od 5 minuta.</p></div>
		</div>
		<div class="wsvl__sm"><img src="<?php echo esc_url( $vl_u . 'noriks-valuables-znacajke.webp' ); ?>" alt="NORIKS sigurnosna kamera i aplikacija s obaviješću o prepoznatoj osobi" decoding="async"></div>
		<div class="wsvl__sc">
			<div class="wsvl__sf"><span class="wsvl__ki"><?php echo $vl_svg( $vl_ik['novac'], 26 ); ?></span><h3>Bez mjesečne pretplate</h3><p>Utor za microSD karticu za lokalnu pohranu. Nema skupih pretplata ni skrivenih troškova koji prazne novčanik.</p></div>
			<div class="wsvl__sf"><span class="wsvl__ki"><?php echo $vl_svg( $vl_ik['oko'], 26 ); ?></span><h3>2K video i noćno snimanje</h3><p>Vidite lica, registarske tablice i detalje i u mraku. Snimke koje policija može upotrijebiti, a osiguranje prihvatiti.</p></div>
		</div>
	</div>
</div></section>

<section class="wsvl__s"><div class="wsvl__v">
	<div class="wsvl__kicker wsvl__c">Iskustva kupaca</div>
	<h2 class="wsvl__h2 wsvl__c">Poslušajte što kažu <em>ljudi poput vas</em></h2>
	<p class="wsvl__p wsvl__c">Kratki snimci kupaca: kako kameru montiraju na prozor, što vide u aplikaciji i kako izgleda snimka danju i noću.</p>
	<div class="wsvl__kar wsvl__kar--v">
		<?php
		for ( $i = 1; $i <= 4; $i++ ) {
			echo '<figure class="wsvl__km">' . $vl_vid( 'noriks-valuables-iskustvo-' . $i, 'Kupac pokazuje NORIKS sigurnosnu kameru za prozor' ) . '</figure>';
		}
		?>
	</div>
	<p class="wsvl__z wsvl__zc">Stvarni ljudi, stvarni prozori – i snimke koje stvarno nešto pokažu.</p>
</div></section>

<section class="wsvl__s wsvl__s--bg"><div class="wsvl__v">
	<div class="wsvl__kicker wsvl__c">Kako radi</div>
	<h2 class="wsvl__h2 wsvl__c">Tri koraka do <em>zaštićenog doma</em></h2>
	<p class="wsvl__p wsvl__c">Bez električara, bez bušenja i bez kompliciranih postavki – sve što trebate je prozor, utičnica i mobitel.</p>
	<div class="wsvl__grid wsvl__g3">
		<?php
		foreach ( array(
			array( 1, 'Zalijepite na bilo koji prozor', 'Odlijepite zaštitnu foliju s ljepljive podloge i pritisnite nosač na unutarnju stranu stakla.' ),
			array( 2, 'Povežite s Wi-Fi mrežom i aplikacijom', 'U besplatnoj aplikaciji povežite kameru s kućnom Wi-Fi mrežom i uključite pametne obavijesti.' ),
			array( 3, 'Uživajte u miru', 'Znate da je vaš dom zaštićen – dobivate obavijest samo kad je netko stvarno tamo, danju i noću.' ),
		) as $k ) {
			echo '<div class="wsvl__kk"><div class="wsvl__kkm"><span class="wsvl__nb">' . (int) $k[0] . '</span><img src="' . esc_url( $vl_u . 'noriks-valuables-korak-' . (int) $k[0] . '.webp' ) . '" alt="' . esc_attr( 'Korak ' . $k[0] . ': ' . $k[1] ) . '" decoding="async"></div><div class="wsvl__kkt"><h3>' . esc_html( $k[1] ) . '</h3><p>' . esc_html( $k[2] ) . '</p></div></div>';
		}
		?>
	</div>
</div></section>

<section class="wsvl__s"><div class="wsvl__v">
	<div class="wsvl__trak">
		<?php
		foreach ( array(
			array( 'zvono', 'Trenutne obavijesti', 'na mobitel, u sekundi' ),
			array( 'dlan', 'Jednostavna upotreba', 'besplatna aplikacija' ),
			array( 'stit', 'Zaštita 0–24', 'bez baterija za punjenje' ),
			array( 'video', '2K video', 'jasna slika danju i noću' ),
		) as $t ) {
			echo '<div class="wsvl__tc"><span class="wsvl__ki wsvl__ki--s">' . $vl_svg( $vl_ik[ $t[0] ], 24 ) . '</span><div><strong>' . esc_html( $t[1] ) . '</strong><span>' . esc_html( $t[2] ) . '</span></div></div>';
		}
		?>
	</div>
</div></section>

<section class="wsvl__s wsvl__s--bg"><div class="wsvl__v wsvl__dva wsvl__dva--rev">
	<div class="wsvl__media"><?php echo $vl_vid( 'noriks-valuables-profesionalna', 'Snimka NORIKS kamere uživo na mobitelu s dvosmjernim zvukom' ); ?></div>
	<div>
		<div class="wsvl__kicker">Profesionalno, a povoljno</div>
		<h2 class="wsvl__h2">Profesionalna zaštita <em>bez profesionalne cijene</em></h2>
		<p class="wsvl__p"><strong>Zbogom lažnim uzbunama, skupim mjesečnim pretplatama i beskorisnim mutnim snimkama</strong> upravo onda kad su vam najpotrebnije.</p>
		<p class="wsvl__p">Dobijte vrhunsku sigurnosnu zaštitu <strong>bez</strong> šokantne cijene, naknada i složene ugradnje:</p>
		<ul class="wsvl__lst wsvl__lst--kv">
			<li><span class="wsvl__ok"><?php echo $vl_svg( $vl_ik['da'], 12 ); ?></span><span><strong>Jednostavna ugradnja</strong> za manje od 5 minuta, bez bušilice i alata</span></li>
			<li><span class="wsvl__ok"><?php echo $vl_svg( $vl_ik['da'], 12 ); ?></span><span><strong>Dvosmjerni zvuk i sirena</strong> pretvaraju kameru u aktivno sredstvo odvraćanja</span></li>
			<li><span class="wsvl__ok"><?php echo $vl_svg( $vl_ik['da'], 12 ); ?></span><span><strong>Bez mjesečne pretplate</strong> – pohrana na microSD karticu, sve funkcije bez plaćanja</span></li>
			<li><span class="wsvl__ok"><?php echo $vl_svg( $vl_ik['da'], 12 ); ?></span><span><strong>Zaštićena od krađe</strong> – izvana je gotovo nevidljiva, zaštićena od vremena, vandala i lopova</span></li>
			<li><span class="wsvl__ok"><?php echo $vl_svg( $vl_ik['da'], 12 ); ?></span><span><strong>Više kamera</strong> – povežite do 4 kamere i gledajte ih sve u jednoj besplatnoj aplikaciji</span></li>
			<li><span class="wsvl__ok"><?php echo $vl_svg( $vl_ik['da'], 12 ); ?></span><span><strong>100 % mira</strong> i potpuna kontrola nad vašim najdražima i vrijednim stvarima</span></li>
		</ul>
	</div>
</div></section>

<section class="wsvl__s"><div class="wsvl__v">
	<div class="wsvl__kicker wsvl__c">Odlična ocjena 4,8</div>
	<h2 class="wsvl__h2 wsvl__c">Vjeruje nam <em>120.000 kupaca</em></h2>
	<p class="wsvl__p wsvl__c">Što kažu kupci kojima kamera već čuva dvorište, prilaz i ulazna vrata.</p>
	<div class="wsvl__rv">
		<?php
		foreach ( array(
			array( 1, 'Natalija S.', 'Noćna snimka je nevjerojatna', 'Nakon što su nam provalili u šupu, a stare kamere snimile samo mrak, očajnički sam tražila nešto što stvarno radi. Noćno snimanje je nevjerojatno – lica se vide jasno kao dan i u 2 ujutro. Prošli mjesec snimila je nekoga kako isprobava kvake na autima, a snimka je bila toliko oštra da je policija stvarno reagirala.' ),
			array( 2, 'Kristina M.', 'Konačno bez obavijesti za svaku mačku', 'Plaćala sam godišnju pretplatu i svejedno dobivala obavijest svaki put kad bi mačka prošla pokraj auta. Već sat vremena nakon postavljanja znala sam da je ovo drugačije – javila se tek kad je susjed stvarno došao na prilaz vratiti paket. Sad spavam cijelu noć bez zujanja mobitela.' ),
			array( 3, 'Dubravka L.', 'Kao zaštitar koji nikad ne odmara', 'Za profesionalni sustav dobila sam ponudu od 900 eura i još mjesečnu naknadu povrh toga. Ovo je bilo puno jeftinije, a radi sve što su obećali i više. Snimka je kristalno jasna i zbog 2K rezolucije možete zumirati, a i dalje je sve oštro. Kao da imam zaštitara koji nikad ne uzima pauzu.' ),
		) as $r ) {
			echo '<div class="wsvl__r"><div class="wsvl__rf"><img src="' . esc_url( $vl_u . 'noriks-valuables-mnenje-' . (int) $r[0] . '.webp' ) . '" alt="' . esc_attr( 'Snimka NORIKS kamere kupca ' . $r[1] ) . '" decoding="async"></div><div class="wsvl__rb"><div class="wsvl__rh"><span class="wsvl__av">' . esc_html( mb_substr( $r[1], 0, 1 ) ) . '</span><div><strong>' . esc_html( $r[1] ) . '</strong><span class="wsvl__ver">' . $vl_svg( $vl_ik['da'], 12 ) . ' Provjereni kupac</span></div><span class="wsvl__zv">★★★★★</span></div><h3>' . esc_html( $r[2] ) . '</h3><p>' . esc_html( $r[3] ) . '</p></div></div>';
		}
		?>
	</div>
</div></section>

<section class="wsvl__s wsvl__s--bg"><div class="wsvl__v">
	<div class="wsvl__kicker wsvl__c">Još razloga</div>
	<h2 class="wsvl__h2 wsvl__c">Još 6 razloga zašto <em>ćete je zavoljeti</em></h2>
	<div class="wsvl__dva wsvl__dva--top">
		<div class="wsvl__media wsvl__media--kv"><img src="<?php echo esc_url( $vl_u . 'noriks-valuables-6-razloga.webp' ); ?>" alt="Dvosmjerni razgovor preko NORIKS kamere na mobitelu" decoding="async"></div>
		<div class="wsvl__acc">
			<?php
			foreach ( array(
				array( 'sat', 'Ugradnja za 5 minuta', 'Zaštićeni ste za manje od 5 minuta – bez bušilice, alata i bez da ste tehnički stručnjak.' ),
				array( 'kuca', 'Prikladna za podstanare i prenosiva', 'Bez bušenja, bez trajnih tragova i bez problema s najmodavcem. Odlijepite je, ponesite kad se selite i ponovno montirajte za nekoliko minuta u novom domu.' ),
				array( 'film', 'Jasni dokazi kad zatrebaju', 'Bilo da je riječ o svađi sa susjedom, krađi paketa ili provali – imat ćete kristalno jasan 2K video dokaz kad vam zatreba.' ),
				array( 'kamere', 'Sustav s više kamera', 'Povežite do 4 kamere u istoj aplikaciji i pokrijte svaki kut svoje nekretnine bez dodatnih troškova pretplate.' ),
				array( 'nevid', 'Nevidljiva provalnicima izvana', 'Diskretno postavljena s unutarnje strane prozora, kamera se s ulice gotovo ne vidi. Tako imate punu pokrivenost, a da provalnike ne upozorite.' ),
				array( 'smjer', 'Nadzor vani ili unutra', 'Usmjerite je van za zaštitu doma ili je okrenite prema unutra da pripazite na ljubimce, djecu ili starije članove obitelji – svestrana zaštita koja se prilagođava vama.' ),
			) as $n => $a ) {
				echo '<details class="wsvl__ad"' . ( 0 === $n ? ' open' : '' ) . '><summary><span class="wsvl__ki wsvl__ki--s">' . $vl_svg( $vl_ik[ $a[0] ], 22 ) . '</span><strong>' . esc_html( $a[1] ) . '</strong><span class="wsvl__plus" aria-hidden="true"></span></summary><p>' . esc_html( $a[2] ) . '</p></details>';
			}
			?>
		</div>
	</div>
</div></section>

<section class="wsvl__s"><div class="wsvl__v wsvl__cmp">
	<div>
		<div class="wsvl__kicker">Usporedba</div>
		<h2 class="wsvl__h2">Nije samo još jedna sigurnosna kamera – <em>evo zašto</em></h2>
		<p class="wsvl__p">Saznajte zašto vlasnici kuća <strong>odustaju od kamera na zvonu</strong>. Zvono vidi samo ulazna vrata, treba ga puniti i za snimke traži pretplatu.</p>
		<p class="wsvl__p">NORIKS kamera stoji iza stakla, gleda ondje gdje provale stvarno počinju i snimke sprema na vašu karticu.</p>
		<p class="wsvl__z">Jedna kupnja – zaštita bez mjesečnih troškova.</p>
	</div>
	<div class="wsvl__tw">
		<table class="wsvl__t">
			<thead><tr><th></th><th class="wsvl__tn">NORIKS</th><th>Ostali</th></tr></thead>
			<tbody>
				<?php
				foreach ( array( 'Kristalno jasan 2K video', 'AI prepoznavanje osoba', 'Bez mjesečne pretplate', 'Noćno snimanje u boji', 'Trenutne obavijesti o pokretu', 'Ugradnja za 5 minuta', '30 dana za povrat' ) as $red ) {
					echo '<tr><th>' . esc_html( $red ) . '</th><td class="wsvl__tn"><span class="wsvl__ok">' . $vl_svg( $vl_ik['da'], 12 ) . '</span></td><td><span class="wsvl__x">' . $vl_svg( $vl_ik['ne'], 12 ) . '</span></td></tr>';
				}
				?>
			</tbody>
		</table>
	</div>
</div></section>

<section class="wsvl__s wsvl__s--bg"><div class="wsvl__v wsvl__dva wsvl__dva--rev">
	<div class="wsvl__media wsvl__media--kv"><img src="<?php echo esc_url( $vl_u . 'noriks-valuables-mir.webp' ); ?>" alt="Fotografije kupaca s NORIKS kamerom na prozoru i snimkama u aplikaciji" decoding="async"></div>
	<div>
		<div class="wsvl__kicker">Rezultati kupaca</div>
		<h2 class="wsvl__h2">Mir je <em>samo jedan klik</em> daleko</h2>
		<div class="wsvl__stats">
			<div class="wsvl__st"><div class="wsvl__ring" style="--p:95"><span>95 %</span></div><p>osjeća se sigurnije jer dobiva obavijesti u stvarnom vremenu koje su stvarno važne</p></div>
			<div class="wsvl__st"><div class="wsvl__ring" style="--p:94"><span>94 %</span></div><p>kaže da je postavljanje bilo brže i lakše nego što su očekivali</p></div>
			<div class="wsvl__st"><div class="wsvl__ring" style="--p:90"><span>90 %</span></div><p>preporučilo bi je prijatelju ili članu obitelji</p></div>
		</div>
		<p class="wsvl__nap">*Rezultati se temelje na uzorku od 50 kupaca nakon dva mjeseca korištenja.</p>
	</div>
</div></section>

<section class="wsvl__s npg-s"><?php $npg = array( 'izdelek' => 'NORIKS sigurnosnu kameru za prozor', 'barva' => '#0b6bc4' ); include __DIR__ . '/noriks-pogoji.php'; ?></section>

</div>
<style>
.wsvl{color:#13233a;font-family:inherit}
.wsvl__s{padding:72px 0;background:#fff}.wsvl__s.wsvl__s--bg{background:#eef5fc}
.wsvl__v{width:100%;max-width:1240px;margin:0 auto;padding:0 24px;box-sizing:border-box}
.wsvl__c{text-align:center}
.wsvl__kicker{display:inline-flex;align-items:center;gap:10px;font-size:13px;letter-spacing:1.4px;text-transform:uppercase;color:#0a5aa6;margin:0 0 10px;font-weight:800}
.wsvl__kicker::before{content:"";width:26px;height:2px;background:#0b6bc4;border-radius:2px}
.wsvl__kicker.wsvl__c{display:flex;justify-content:center}
.wsvl__h2{font-size:clamp(26px,3vw,36px);font-weight:800;line-height:1.2;margin:0 0 16px;color:#0f1d33}.wsvl__h2 em{font-style:italic;color:#0a5aa6}
.wsvl__p{font-size:16px;line-height:1.65;color:#3d4b60;margin:0 0 14px}
.wsvl__z{font-weight:800;font-size:17px;color:#0f1d33;margin:16px 0 0;padding-left:14px;border-left:3px solid #0b6bc4}
.wsvl__zc{text-align:center;border-left:0;padding-left:0;margin-top:26px}
.wsvl__dva{display:grid;grid-template-columns:1fr 1fr;gap:56px;align-items:center}.wsvl__dva>div{min-width:0}
.wsvl__dva--rev>.wsvl__media{order:2}
.wsvl__dva--top{margin-top:30px;align-items:start}
.wsvl__media{border-radius:18px;overflow:hidden;box-shadow:0 14px 36px rgba(11,60,120,.14);aspect-ratio:4/5;background:#dde9f6}
.wsvl__media--kv{aspect-ratio:1/1}
.wsvl__media img,.wsvl__media video{width:100%;height:100%;object-fit:cover;display:block}
.wsvl__oz{display:inline-block;background:#0b6bc4;color:#fff;font-weight:800;font-size:13px;letter-spacing:1px;text-transform:uppercase;border-radius:8px;padding:5px 12px;margin:8px 0 10px}
.wsvl__oz--ne{background:#c0392b}
.wsvl__lst{list-style:none;margin:0 0 14px;padding:0;display:flex;flex-direction:column;gap:9px}
.wsvl__lst li{display:flex;gap:10px;align-items:flex-start;font-size:15.5px;line-height:1.5;color:#3d4b60}
.wsvl__lst strong{color:#0f1d33}
.wsvl__lst--kv{gap:12px;margin-top:6px}
.wsvl__ok,.wsvl__x{flex:0 0 22px;width:22px;height:22px;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;margin-top:1px}
.wsvl__ok{background:#0b6bc4;color:#fff}.wsvl__x{background:#fbe5e2;color:#c0392b}
.wsvl__kar{display:grid;grid-auto-flow:column;grid-auto-columns:calc((100% - 54px)/4);gap:18px;overflow-x:auto;scroll-snap-type:x mandatory;scrollbar-width:thin;margin-top:26px;padding-bottom:8px}
.wsvl__km{margin:0;border-radius:16px;overflow:hidden;aspect-ratio:1/1;box-shadow:0 8px 22px rgba(11,60,120,.12);background:#dde9f6;scroll-snap-align:start}
.wsvl__km img,.wsvl__km video{width:100%;height:100%;object-fit:cover;display:block}
.wsvl__ki{width:56px;height:56px;border-radius:50%;background:#dde9f6;border:1.5px solid #0b6bc4;color:#0a5aa6;display:inline-flex;align-items:center;justify-content:center;box-sizing:border-box;flex:0 0 auto}
.wsvl__ki--s{width:46px;height:46px;border:0}
.wsvl__sred{display:grid;grid-template-columns:1fr 1.15fr 1fr;gap:30px;align-items:center;margin-top:30px}
.wsvl__sc{display:flex;flex-direction:column;gap:22px;min-width:0}
.wsvl__sf{background:#fff;border-radius:16px;padding:26px 24px;text-align:center;box-shadow:0 8px 24px rgba(11,60,120,.10);transition:transform .2s,box-shadow .2s}
.wsvl__sf:hover,.wsvl__kk:hover,.wsvl__tc:hover{transform:translateY(-3px);box-shadow:0 14px 30px rgba(11,60,120,.16)}
.wsvl__sf h3{font-size:17.5px;font-weight:800;margin:12px 0 8px;color:#0f1d33}
.wsvl__sf p{margin:0;font-size:15px;line-height:1.55;color:#3d4b60}
.wsvl__sm{border-radius:18px;overflow:hidden;background:#fff;box-shadow:0 14px 36px rgba(11,60,120,.12)}
.wsvl__sm img{width:100%;height:auto;display:block}
.wsvl__grid{display:grid;gap:22px;margin-top:30px}.wsvl__g3{grid-template-columns:repeat(3,1fr)}
.wsvl__kk{background:#fff;border-radius:16px;overflow:hidden;box-shadow:0 8px 24px rgba(11,60,120,.10);transition:transform .2s,box-shadow .2s;min-width:0}
.wsvl__kkm{position:relative;aspect-ratio:1/1}.wsvl__kkm img{width:100%;height:100%;object-fit:cover;display:block}
.wsvl__nb{position:absolute;top:14px;left:14px;width:40px;height:40px;border-radius:50%;background:#0b6bc4;color:#fff;font-weight:800;font-size:18px;display:flex;align-items:center;justify-content:center;box-shadow:0 4px 12px rgba(0,0,0,.2)}
.wsvl__kkt{padding:20px 22px 24px}
.wsvl__kkt h3{font-size:17.5px;font-weight:800;margin:0 0 6px;color:#0f1d33}
.wsvl__kkt p{margin:0;font-size:15px;line-height:1.55;color:#3d4b60}
.wsvl__trak{display:grid;grid-template-columns:repeat(4,1fr);gap:20px}
.wsvl__tc{display:flex;align-items:center;gap:14px;background:linear-gradient(135deg,#eef5fc,#fff);border-radius:16px;padding:28px 24px;box-shadow:0 8px 24px rgba(11,60,120,.08);transition:transform .2s,box-shadow .2s}
.wsvl__tc strong{display:block;font-size:16.5px;font-weight:800;color:#0f1d33}
.wsvl__tc span span,.wsvl__tc div span{display:block;font-size:14px;color:#5b6a80;margin-top:2px}
.wsvl__rv{display:grid;grid-template-columns:repeat(3,1fr);gap:22px;margin-top:26px;align-items:stretch}
.wsvl__r{background:#fff;border-radius:16px;overflow:hidden;box-shadow:0 8px 24px rgba(11,60,120,.10);min-width:0;display:flex;flex-direction:column}
.wsvl__rf{aspect-ratio:4/3;background:#dde9f6}.wsvl__rf img{width:100%;height:100%;object-fit:cover;display:block}
.wsvl__rb{padding:20px 22px 24px}
.wsvl__rh{display:flex;align-items:center;gap:12px;margin:0 0 12px}.wsvl__rh>div{flex:1;min-width:0}
.wsvl__rh strong{display:block;font-size:16px;color:#0f1d33}
.wsvl__av{width:42px;height:42px;border-radius:50%;background:#dde9f6;color:#0a5aa6;font-weight:800;font-size:18px;display:flex;align-items:center;justify-content:center;flex:0 0 42px}
.wsvl__ver{display:inline-flex;align-items:center;gap:4px;font-size:13px;font-weight:700;color:#0a5aa6}
.wsvl__ver svg{background:#0a5aa6;color:#fff;border-radius:50%;padding:2px}
.wsvl__zv{color:#f5b301;letter-spacing:1px;font-size:15px}
.wsvl__r h3{font-size:17px;font-weight:800;margin:0 0 6px;color:#0f1d33}
.wsvl__r p{margin:0;font-size:15.5px;line-height:1.55;color:#3d4b60}
.wsvl__acc{display:flex;flex-direction:column;gap:12px}
.wsvl__ad{background:#fff;border-radius:14px;box-shadow:0 6px 18px rgba(11,60,120,.08)}
.wsvl__ad summary{list-style:none;cursor:pointer;display:flex;align-items:center;gap:14px;padding:14px 18px}
.wsvl__ad summary::-webkit-details-marker{display:none}
.wsvl__ad summary strong{flex:1;font-size:16.5px;color:#0f1d33}
.wsvl__plus{width:22px;height:22px;position:relative;flex:0 0 22px}
.wsvl__plus::before,.wsvl__plus::after{content:"";position:absolute;left:4px;right:4px;top:10px;height:2px;background:#0a5aa6;border-radius:2px;transition:transform .2s}
.wsvl__plus::after{transform:rotate(90deg)}
.wsvl__ad[open] .wsvl__plus::after{transform:rotate(0)}
.wsvl__ad p{margin:0;padding:0 20px 18px 78px;font-size:15.5px;line-height:1.6;color:#3d4b60}
.wsvl__cmp{display:grid;grid-template-columns:1fr 1.25fr;gap:56px;align-items:center}.wsvl__cmp>div{min-width:0}
.wsvl__tw{overflow-x:auto;border-radius:16px;box-shadow:0 8px 24px rgba(11,60,120,.10);background:#fff}
.wsvl__t{width:100%;border-collapse:collapse;font-size:15.5px;line-height:1.45}
.wsvl__t th,.wsvl__t td{padding:15px 18px;text-align:center;vertical-align:middle;border-bottom:1px solid #e3ebf5}
.wsvl__t tbody tr:last-child th,.wsvl__t tbody tr:last-child td{border-bottom:0}
.wsvl__t thead th{font-size:15px;font-weight:800;color:#0f1d33!important;background:#fff!important}
.wsvl__t thead th.wsvl__tn{background:#0b6bc4!important;color:#fff!important;letter-spacing:1px}
.wsvl__t tbody th{font-weight:700;color:#0f1d33;text-align:left}
.wsvl__t td.wsvl__tn{background:#eef5fc}
.wsvl__t .wsvl__ok,.wsvl__t .wsvl__x{margin:0 auto}
.wsvl__stats{display:flex;flex-direction:column;gap:16px;margin-top:10px}
.wsvl__st{display:flex;align-items:center;gap:20px;background:#fff;border-radius:16px;padding:16px 20px;box-shadow:0 6px 18px rgba(11,60,120,.08)}
.wsvl__st p{margin:0;font-size:15.5px;line-height:1.5;color:#3d4b60}
.wsvl__ring{--p:90;width:84px;height:84px;flex:0 0 84px;border-radius:50%;background:conic-gradient(#0b6bc4 calc(var(--p)*1%),#dde9f6 0);display:flex;align-items:center;justify-content:center}
.wsvl__ring span{width:66px;height:66px;border-radius:50%;background:#fff;display:flex;align-items:center;justify-content:center;font-size:19px;font-weight:800;color:#0a5aa6}
.wsvl__nap{font-size:13px;color:#6b7890;margin:14px 0 0}
@media (max-width:1024px){.wsvl__kar{grid-auto-columns:calc((100% - 36px)/3)}.wsvl__trak{grid-template-columns:repeat(2,1fr)}.wsvl__sred{grid-template-columns:1fr 1fr}.wsvl__sm{grid-column:1/-1;grid-row:1;max-width:460px;margin:0 auto}}
@media (max-width:860px){
.wsvl__s{padding:48px 0}
.wsvl__dva,.wsvl__cmp{grid-template-columns:minmax(0,1fr);gap:26px}.wsvl__dva--rev>.wsvl__media{order:0}
.wsvl__g3,.wsvl__rv,.wsvl__sred{grid-template-columns:1fr}
.wsvl__rv{grid-auto-flow:column;grid-template-columns:none;grid-auto-columns:86%;overflow-x:auto;scroll-snap-type:x mandatory;padding-bottom:8px}.wsvl__r{scroll-snap-align:start}
.wsvl__kar{grid-auto-columns:72%}
}
@media (max-width:767px){.wsvl__v{padding:0 16px}}
@media (max-width:600px){.wsvl__h2{font-size:25px}.wsvl__trak{gap:12px}.wsvl__tc{flex-direction:column;text-align:center;padding:20px 12px;gap:10px}.wsvl__t{font-size:14px}.wsvl__t th,.wsvl__t td{padding:12px 8px}.wsvl__ad p{padding-left:20px}}
</style>
