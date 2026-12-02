<?php
/**
 * NORIKS prijenosni inhalator (orto-nebulizer) - tihi bezicni mrezasti inhalator s maskama za odrasle i djecu - why sekcije po natancni strukturi originala.
 *
 * STRUKTURA ORIGINALA:
   0. galerija (9 slik) + paketi 1/2 + torbica, pod kupi gumbom "Real families, real routines" - pri nas galerija + kartice ponud
   1. "Real families, real routines" - 3 UGC videi v vrsti (pod gumbom) - pri nas 2 fotografiji kupkinj levo (2 v vrsti), besedilo desno. David 2.12.2026: videi originala kazejo drug (bel) inhalator -> namesto videov kadra istih kupkinj s NASIM crnim inhalatorjem (Higgsfield, slika); povsod isti izdelek kot v galeriji. Na mestu UGC videov 2 kratka videa (ffmpeg, pocasen zoom na kadra kupkinj s crnim inhalatorjem), autoplay muted loop playsinline + poster
   2. harmonika Overview / Specs / Care + citat kupke (Kara J.) - pri nas slika desno, besedilo + 3 vrstice specifikacij z ikonami + citat
   3. trak logotipov medijev (USA Today, Readers Digest ...) - IZPUSCENO (tuje znamke)
   4. slika cez sirino (infografika 6 znacajk + mere) - pri nas slika levo + 6 kartic z ikonami desno
   5. "Why Owners Never Go Back To The Old Machine" - 3 krogi s procenti (94 / 91 / 96 %) - pri nas 3 kartice s krogi v vrsti
   6. mnenja: povzetek ocen + 8 mnenj s fotografijo kupca - pri nas povzetek (4,8 / 1.081) + 6 mnenj s fotografijo (mobil: karusel scroll-snap) (2 fotografiji s tujo etiketo plastenke izpusceni)
   7. slika "Red flags you need a nebuliser" (6 znakov) - pri nas slika desno, besedilo levo
   8. "The Old Machine vs Nuve Nebulizer" - dve plosci VS (stari aparat / nas) - pri nas dve plosci z VS
   9. FAQ (7 vprasanj) - pri nas FAQ v reviews.php; 30-dnevni povrat -> NORIKS pogoji
   Izpusceno: odstevalnik Cyber Monday, trak logotipov medijev, 3. UGC video (stalen tuj napis, logotip na kapi in skatla tuje znamke), zacetna napisa v videih 1 in 2 (izrezana), tuja znamka.
 * SLIKE: /img/nebulizer/noriks-nebulizer-kupkinja-1.webp, /img/nebulizer/noriks-nebulizer-kupkinja-2.webp, /img/nebulizer/noriks-nebulizer-02-uporaba-b.webp, /img/nebulizer/noriks-nebulizer-04-znacajke.webp, /img/nebulizer/noriks-nebulizer-znakovi-b.webp, /img/nebulizer/noriks-nebulizer-kupac-1.webp, /img/nebulizer/noriks-nebulizer-kupac-2.webp, /img/nebulizer/noriks-nebulizer-kupac-3.webp, /img/nebulizer/noriks-nebulizer-kupac-4.webp, /img/nebulizer/noriks-nebulizer-kupac-5.webp, /img/nebulizer/noriks-nebulizer-kupac-6.webp
 * VIDEO: /img/nebulizer/noriks-nebulizer-kupkinja-1.mp4, /img/nebulizer/noriks-nebulizer-kupkinja-2.mp4 (iz kadrov kupkinj s crnim inhalatorjem; originalni videi kazejo drug, bel aparat)
 * BARVA ORIGINALA: #4e6a9a (modro-siva - krogi statistik, plosca primerjave in poudarki na originalu); svetel ton za --bg #ecf2fb, akcent #3d5684
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$nb_u  = get_template_directory_uri() . '/img/nebulizer/';
$nb_ik = array(
	'tiho'    => '<path d="M11 5L6 9H3v6h3l5 4z"/><path d="M16 9l5 6M21 9l-5 6"/>',
	'mreza'   => '<circle cx="7" cy="7" r="1.2"/><circle cx="12" cy="7" r="1.2"/><circle cx="17" cy="7" r="1.2"/><circle cx="7" cy="12" r="1.2"/><circle cx="12" cy="12" r="1.2"/><circle cx="17" cy="12" r="1.2"/><circle cx="7" cy="17" r="1.2"/><circle cx="12" cy="17" r="1.2"/><circle cx="17" cy="17" r="1.2"/>',
	'baterija'=> '<rect x="3" y="7" width="16" height="10" rx="2"/><path d="M21 11v2"/><path d="M11 9l-2 3h3l-2 3"/>',
	'pero'    => '<path d="M20 4C10 4 5 10 5 19"/><path d="M5 19c6 0 13-4 15-15"/><path d="M9 15h5"/>',
	'dodir'   => '<path d="M9 11V5a2 2 0 0 1 4 0v6"/><path d="M13 10a2 2 0 0 1 4 0v1a2 2 0 0 1 4 0v4a6 6 0 0 1-6 6h-1.5a6 6 0 0 1-4.8-2.4L5 14.5a1.8 1.8 0 0 1 2.7-2.4L9 13.5"/>',
	'stit'    => '<path d="M12 3l7 3v5c0 5-3 8.5-7 10-4-1.5-7-5-7-10V6z"/><path d="M9 12l2 2 4-4"/>',
	'kapljica'=> '<path d="M12 3c3 4 6 7.5 6 11a6 6 0 0 1-12 0c0-3.5 3-7 6-11z"/>',
	'maska'   => '<path d="M5 10c0-3 3-6 7-6s7 3 7 6c0 5-3 10-7 10s-7-5-7-10z"/><circle cx="12" cy="12" r="2.2"/>',
	'citat'   => '<path d="M7 7h4v4c0 3-1.5 5-4 6"/><path d="M14 7h4v4c0 3-1.5 5-4 6"/>',
	'utikac'  => '<path d="M9 3v5M15 3v5"/><path d="M6 8h12v3a6 6 0 0 1-12 0z"/><path d="M12 17v4"/>',
	'kutija'  => '<rect x="3" y="7" width="18" height="11" rx="2"/><path d="M8 7V5h8v2"/>',
	'munja'   => '<path d="M13 2L4.5 13.5H11l-1 8.5 8.5-11.5H12l1-8.5z"/>',
	'ne'      => '<path d="M7 7l10 10M17 7L7 17"/>',
	'da'      => '<path d="M5 12.5l4.5 4.5L19 7.5"/>',
);
$nb_svg = function ( $d, $s = 24 ) {
	return '<svg viewBox="0 0 24 24" width="' . (int) $s . '" height="' . (int) $s . '" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $d . '</svg>';
};
?>
<div class="wsnb">

<!-- 1. Stvarne obitelji, stvarne rutine - kupkinji z NORIKS inhalatorjem -->
<section class="wsnb__s wsnb__s--bg">
	<div class="wsnb__v wsnb__dva">
		<div class="wsnb__vid2">
			<div class="wsnb__vm"><video src="<?php echo esc_url( $nb_u . 'noriks-nebulizer-kupkinja-1.mp4' ); ?>" poster="<?php echo esc_url( $nb_u . 'noriks-nebulizer-kupkinja-1.jpg' ); ?>" autoplay muted loop playsinline webkit-playsinline preload="metadata" aria-label="Kupkinja pokazuje NORIKS prijenosni inhalator s nastavkom za usta"></video></div>
			<div class="wsnb__vm"><video src="<?php echo esc_url( $nb_u . 'noriks-nebulizer-kupkinja-2.mp4' ); ?>" poster="<?php echo esc_url( $nb_u . 'noriks-nebulizer-kupkinja-2.jpg' ); ?>" autoplay muted loop playsinline webkit-playsinline preload="metadata" aria-label="Kupkinja drži NORIKS prijenosni inhalator iz kojeg izlazi fina maglica"></video></div>
		</div>
		<div>
			<div class="wsnb__kicker">STVARNI KUPCI</div>
			<h2 class="wsnb__h2">Stvarne obitelji, <em>stvarne rutine</em></h2>
			<p class="wsnb__p">Roditelji, bake i djedovi i svi koji inhalator koriste svaki dan pokazuju kako im izgleda večer s prijenosnim inhalatorom. Bez velikog aparata na stolu, bez kabela i bez buke koja probudi cijelu kuću.</p>
			<p class="wsnb__p">Umjesto starog, glasnog aparata koji radi samo uz utičnicu, sada koriste mali prijenosni inhalator. U paketu dobijete sve što trebate – <strong>masku za odrasle, masku za djecu i nastavak za usta</strong> – i kako ga pripremiti za manje od minute.</p>
			<p class="wsnb__p">Inhalator stane u dlan, puni se preko USB-C kabela i radi gotovo bešumno, pa ga možete koristiti u krevetu, na kauču ili na putu.</p>
			<p class="wsnb__z">Isti posao kao veliki aparat – samo tiše, manje i bez kabela.</p>
		</div>
	</div>
</section>

<!-- 2. Pregled / specifikacije / njega + citat -->
<section class="wsnb__s">
	<div class="wsnb__v wsnb__dva wsnb__dva--rev">
		<div class="wsnb__media"><img src="<?php echo esc_url( $nb_u . 'noriks-nebulizer-02-uporaba-b.webp' ); ?>" alt="Muškarac koristi NORIKS prijenosni inhalator dok čita na kauču" loading="eager" decoding="async"></div>
		<div>
			<div class="wsnb__kicker">PREGLED</div>
			<h2 class="wsnb__h2">Umirujuća, fina maglica – <em>tiho, bilo kada</em></h2>
			<p class="wsnb__p">NORIKS inhalator stvara umirujuću, vrlo finu maglicu pomoću <strong>mikroporozne mrežaste tehnologije</strong> – dovoljno tiho da ga koristite bilo kada, bez buđenja bebe koja spava ili ometanja mirnog trenutka kod kuće.</p>
			<p class="wsnb__p">Za razliku od glomaznih aparata, bežičan je, puni se preko USB-C kabela i dovoljno je malen da stane u torbicu ili torbu za pelene – pouzdan pratilac kod kuće i na putu.</p>
			<div class="wsnb__spec">
				<div><span class="wsnb__si"><?php echo $nb_svg( $nb_ik['mreza'], 22 ); ?></span><p><strong>Mrežasta tehnologija:</strong> mikroporozna mrežica za ujednačenu, glatku maglicu</p></div>
				<div><span class="wsnb__si"><?php echo $nb_svg( $nb_ik['tiho'], 22 ); ?></span><p><strong>Razina buke:</strong> manje od 25 dB, gotovo bešumno</p></div>
				<div><span class="wsnb__si"><?php echo $nb_svg( $nb_ik['baterija'], 22 ); ?></span><p><strong>Baterija:</strong> punjiva preko USB-C, više dana korištenja s jednim punjenjem</p></div>
				<div><span class="wsnb__si"><?php echo $nb_svg( $nb_ik['maska'], 22 ); ?></span><p><strong>Materijali:</strong> mekane maske koje drže oblik (za odrasle i djecu) i nastavak za usta</p></div>
				<div><span class="wsnb__si"><?php echo $nb_svg( $nb_ik['kapljica'], 22 ); ?></span><p><strong>Njega:</strong> nakon svake upotrebe pokrenite ugrađeni 5-minutni način samočišćenja s toplom vodom – ispire ostatke i sprječava začepljenje</p></div>
			</div>
			<blockquote class="wsnb__q"><span class="wsnb__qi"><?php echo $nb_svg( $nb_ik['citat'], 20 ); ?></span><span class="wsnb__zv">★★★★★</span><p>„Pravo spasenje! Tih je i jednostavan za korištenje. Treba mu vrlo malo da ga izvadim i pripremim.“</p><cite>Karolina J. · <em>provjerena kupkinja</em></cite></blockquote>
		</div>
	</div>
</section>

<!-- 4. Infografika 6 znacajk -->
<section class="wsnb__s wsnb__s--bg">
	<div class="wsnb__v wsnb__dva">
		<div class="wsnb__media wsnb__media--kv"><img src="<?php echo esc_url( $nb_u . 'noriks-nebulizer-04-znacajke.webp' ); ?>" alt="NORIKS inhalator s mjerama 12,5 x 5,8 x 4 cm i šest značajki" loading="eager" decoding="async"></div>
		<div>
			<div class="wsnb__kicker">6 ZNAČAJKI</div>
			<h2 class="wsnb__h2">Kompaktan. Tih. <em>Spreman kad i vi.</em></h2>
			<p class="wsnb__p">Veliko olakšanje u malom uređaju: visok samo 12,5 cm, širok 5,8 cm i debeo 4 cm – stvoren za život u pokretu.</p>
			<div class="wsnb__k6">
				<div class="wsnb__k"><span class="wsnb__ki"><?php echo $nb_svg( $nb_ik['mreza'], 22 ); ?></span><strong>Fina mrežasta tehnologija</strong><p>Fina maglica za brzo olakšanje.</p></div>
				<div class="wsnb__k"><span class="wsnb__ki"><?php echo $nb_svg( $nb_ik['tiho'], 22 ); ?></span><strong>Ultra tih rad</strong><p>Dovoljno tih za diskretnu upotrebu, bilo kada i bilo gdje.</p></div>
				<div class="wsnb__k"><span class="wsnb__ki"><?php echo $nb_svg( $nb_ik['pero'], 22 ); ?></span><strong>Kompaktan i lagan</strong><p>Stane u ruku ili torbu. Savršen za put.</p></div>
				<div class="wsnb__k"><span class="wsnb__ki"><?php echo $nb_svg( $nb_ik['baterija'], 22 ); ?></span><strong>Bežičan i punjiv</strong><p>Ugrađena baterija s USB-C punjenjem.</p></div>
				<div class="wsnb__k"><span class="wsnb__ki"><?php echo $nb_svg( $nb_ik['dodir'], 22 ); ?></span><strong>Jednim dodirom</strong><p>Jedna tipka. Bez muke.</p></div>
				<div class="wsnb__k"><span class="wsnb__ki"><?php echo $nb_svg( $nb_ik['stit'], 22 ); ?></span><strong>Siguran i pouzdan</strong><p>Kvalitetni materijali za svakodnevnu upotrebu.</p></div>
			</div>
		</div>
	</div>
</section>

<!-- 5. Statistika: 3 krogi -->
<section class="wsnb__s">
	<div class="wsnb__v">
		<div class="wsnb__kicker wsnb__c">ZAŠTO SE NE VRAĆAJU</div>
		<h2 class="wsnb__h2 wsnb__c">Zašto se vlasnici nikad ne vraćaju <em>starom aparatu</em></h2>
		<p class="wsnb__p wsnb__c">Dovoljno tih za upotrebu u 2 ujutro, bez buđenja ukućana. Dovoljno malen da živi u torbi. NORIKS inhalator zamjenjuje glasni aparat koji radi samo uz utičnicu.</p>
		<div class="wsnb__g3">
			<div class="wsnb__st"><div class="wsnb__ring" style="--p:94"><span>94 %</span></div><p>koriste ga noću, a da ne probude nikoga u kući</p></div>
			<div class="wsnb__st"><div class="wsnb__ring" style="--p:91"><span>91 %</span></div><p>zamijenilo je glasni stolni aparat s kabelom koji su imali godinama</p></div>
			<div class="wsnb__st"><div class="wsnb__ring" style="--p:96"><span>96 %</span></div><p>drži ga u džepu ili torbi, da je pri ruci kad zatreba</p></div>
		</div>
		<p class="wsnb__nap wsnb__c">*Prema iskustvima i izjavama kupaca.</p>
	</div>
</section>

<!-- 6. Misljenja s fotografijo -->
<section class="wsnb__s wsnb__s--bg">
	<div class="wsnb__v">
		<div class="wsnb__kicker wsnb__c">ISKUSTVA KUPACA</div>
		<h2 class="wsnb__h2 wsnb__c">Što kažu <em>obitelji koje ga koriste</em></h2>
		<div class="wsnb__ocj">
			<div class="wsnb__ocn"><strong>4,8</strong><span class="wsnb__zv">★★★★★</span><span>1.081 ocjena kupaca</span></div>
			<div class="wsnb__bars">
				<?php foreach ( array( array( '5★', 89, '89 %' ), array( '4★', 6, '6 %' ), array( '3★', 3, '3 %' ), array( '2★', 1, '1 %' ), array( '1★', 1, '<1 %' ) ) as $b ) : ?>
					<div class="wsnb__bar"><span><?php echo esc_html( $b[0] ); ?></span><i><b style="width:<?php echo (int) $b[1]; ?>%"></b></i><span><?php echo esc_html( $b[2] ); ?></span></div>
				<?php endforeach; ?>
			</div>
		</div>
		<div class="wsnb__g3 wsnb__kar">
			<?php
			foreach ( array(
				array( 'kupac-1', 'Djeluje izvrsno!', 'Kupila sam ga da ga imam pri ruci za inhalaciju fiziološkom otopinom kad su djeca prehlađena i puna sluzi. Djeluje IZVRSNO! Vrlo je tih i brz, što je savršeno za malu djecu koja ne bi podnijela glasan aparat, pogotovo kad im nije dobro.', 'Gordana M.', 'Kupac drži NORIKS inhalator s maskom' ),
				array( 'kupac-2', 'Pravo spasenje', 'Pravo spasenje! Tih je i jednostavan za korištenje. Treba mu vrlo malo da ga izvadim i pripremim.', 'Karolina J.', 'NORIKS inhalator s nastavkom za usta u ruci' ),
				array( 'kupac-3', 'Jedna od najboljih kupnji', 'Vrlo tih i radi odlično. Jedna od najboljih kupnji do sada.', 'Karlo H.', 'NORIKS inhalator na stolu dok stvara maglicu' ),
				array( 'kupac-4', 'Kupila bih ga ponovno', 'Jako mi se sviđa. Vrlo je jednostavan, spreman za put, jako tih, lako se čisti i kupila bih ga ponovno.', 'Petra B.', 'Kupac koristi NORIKS inhalator s maskom' ),
				array( 'kupac-5', 'Mali inhalator za put', 'Dobar mali inhalator za put, praktičan i jednostavan za korištenje. A za tu cijenu je odličan!', 'Josip i Aleksandra T.', 'NORIKS inhalator s maskom na bijelom stolu' ),
				array( 'kupac-6', 'Savršena veličina', 'Savršena veličina, puno tiši od velikog aparata koji imam i lakši za korištenje.', 'Rubina T.', 'NORIKS inhalator na bijelom stolu' ),
			) as $m ) :
				?>
				<div class="wsnb__r">
					<div class="wsnb__rm"><img src="<?php echo esc_url( $nb_u . 'noriks-nebulizer-' . $m[0] . '.webp' ); ?>" alt="<?php echo esc_attr( $m[4] ); ?>" loading="eager" decoding="async"></div>
					<div class="wsnb__rt">
						<span class="wsnb__zv">★★★★★</span>
						<strong><?php echo esc_html( $m[1] ); ?></strong>
						<p>„<?php echo esc_html( $m[2] ); ?>“</p>
						<span class="wsnb__ime"><?php echo esc_html( $m[3] ); ?> · <em>provjereni kupac</em></span>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- 7. Znakovi da vam treba inhalator -->
<section class="wsnb__s">
	<div class="wsnb__v wsnb__dva wsnb__dva--rev">
		<div class="wsnb__media wsnb__media--kv"><img src="<?php echo esc_url( $nb_u . 'noriks-nebulizer-znakovi-b.webp' ); ?>" alt="Šest znakova da vam treba inhalator i NORIKS inhalator" loading="eager" decoding="async"></div>
		<div>
			<div class="wsnb__kicker">ZNAKOVI UPOZORENJA</div>
			<h2 class="wsnb__h2">Znakovi da vam <em>treba inhalator</em></h2>
			<p class="wsnb__p">Uporan kašalj ili začepljenost prsa koja ne prolazi, kratak dah pri svakodnevnim aktivnostima, česta pogoršanja astme, infekcije dišnih putova kod kojih lijek treba doći do pluća ili pumpice koje ne daju dovoljno olakšanja – to su situacije u kojima ljudi najčešće posegnu za inhalatorom.</p>
			<p class="wsnb__p">Ako vam je liječnik propisao lijek za inhalaciju, prijenosni inhalator omogućuje da ga uzmete kod kuće, noću ili na putu – bez velikog aparata i bez utičnice.</p>
			<p class="wsnb__p">Inhalator ne zamjenjuje propisanu terapiju. Uvijek se pridržavajte uputa liječnika i uputa za uređaj.</p>
			<p class="wsnb__z">Kad zatreba, neka bude pri ruci – u torbi, ne u ormaru.</p>
		</div>
	</div>
</section>

<!-- 8. Stari aparat vs NORIKS -->
<section class="wsnb__s wsnb__s--bg">
	<div class="wsnb__v">
		<div class="wsnb__kicker wsnb__c">PRIJE NEGO KUPITE DRUGI</div>
		<h2 class="wsnb__h2 wsnb__c">Stari aparat <em>ili NORIKS inhalator</em></h2>
		<p class="wsnb__p wsnb__c">Isti posao. Bez buke, bez kabela i bez mjesta u ormaru.</p>
		<div class="wsnb__vs">
			<div class="wsnb__pl wsnb__pl--stari">
				<div class="wsnb__ph"><span class="wsnb__phi"><?php echo $nb_svg( $nb_ik['kutija'], 18 ); ?></span><h3>Aparat u vašem ormaru</h3></div>
				<div class="wsnb__pr"><span class="wsnb__x"><?php echo $nb_svg( $nb_ik['ne'], 12 ); ?></span><p>Glasan kompresor koji se čuje kroz zid – korištenje noću probudi cijelu kuću</p></div>
				<div class="wsnb__pr"><span class="wsnb__x"><?php echo $nb_svg( $nb_ik['ne'], 12 ); ?></span><p>Vezan uz utičnicu – sjedite tamo gdje vam kabel dopusti</p></div>
				<div class="wsnb__pr"><span class="wsnb__x"><?php echo $nb_svg( $nb_ik['ne'], 12 ); ?></span><p>Glomazan stolni uređaj – ostaje kod kuće, a s njim i cijev i maska</p></div>
			</div>
			<div class="wsnb__vsk" aria-hidden="true">VS</div>
			<div class="wsnb__pl wsnb__pl--nas">
				<span class="wsnb__badge">Preporučeno</span>
				<div class="wsnb__ph"><span class="wsnb__phi"><?php echo $nb_svg( $nb_ik['munja'], 18 ); ?></span><h3>NORIKS inhalator</h3></div>
				<div class="wsnb__pr"><span class="wsnb__ok"><?php echo $nb_svg( $nb_ik['da'], 13 ); ?></span><p>Radi gotovo bešumno – koristite ga noću, a da nikoga ne probudite</p></div>
				<div class="wsnb__pr"><span class="wsnb__ok"><?php echo $nb_svg( $nb_ik['da'], 13 ); ?></span><p>Bežičan i punjiv preko USB-C – bez utičnice, bez cijevi, bez pripreme</p></div>
				<div class="wsnb__pr"><span class="wsnb__ok"><?php echo $nb_svg( $nb_ik['da'], 13 ); ?></span><p>Džepne veličine, s maskama za odrasle i djecu – ide u torbu, ne u ormar</p></div>
			</div>
		</div>
		<p class="wsnb__nap wsnb__c">Usporedba prema razini buke, napajanju i prenosivosti.</p>
	</div>
</section>

<section class="wsnb__s npg-s"><?php $npg = array( 'izdelek' => 'NORIKS inhalator', 'barva' => '#4e6a9a' ); include __DIR__ . '/noriks-pogoji.php'; ?></section>

</div>
<style>
.wsnb{color:#16213a;font-family:inherit}
.wsnb__s{padding:72px 0;background:#fff}.wsnb__s.wsnb__s--bg{background:#ecf2fb}
.wsnb__v{width:100%;max-width:1240px;margin:0 auto;padding:0 24px;box-sizing:border-box}
.wsnb__c{text-align:center}
.wsnb__kicker{display:inline-flex;align-items:center;gap:10px;font-size:13px;letter-spacing:1.4px;text-transform:uppercase;color:#3d5684;margin:0 0 10px;font-weight:800}
.wsnb__kicker::before{content:"";width:26px;height:2px;background:#4e6a9a;border-radius:2px}
.wsnb__kicker.wsnb__c{display:flex;justify-content:center}
.wsnb__h2{font-size:clamp(26px,3vw,36px);font-weight:800;line-height:1.2;margin:0 0 16px;color:#111a2e}.wsnb__h2 em{font-style:italic;color:#3d5684}
.wsnb__p{font-size:16px;line-height:1.65;color:#3a4860;margin:0 0 14px}
.wsnb__z{font-weight:800;font-size:17px;color:#111a2e;margin:16px 0 0;padding-left:14px;border-left:3px solid #4e6a9a}
.wsnb__nap{font-size:13px;color:#6b7891;margin:16px 0 0}
.wsnb__dva{display:grid;grid-template-columns:1fr 1fr;gap:56px;align-items:center}.wsnb__dva>div{min-width:0}
.wsnb__dva--rev>.wsnb__media{order:2}
.wsnb__media{border-radius:18px;overflow:hidden;box-shadow:0 14px 36px rgba(40,60,100,.14);aspect-ratio:4/5;background:#dde8f9}
.wsnb__media--kv{aspect-ratio:1/1}
.wsnb__media img,.wsnb__media video{width:100%;height:100%;object-fit:cover;display:block}
.wsnb__vid2{display:grid;grid-template-columns:1fr 1fr;gap:18px}
.wsnb__vm{border-radius:18px;overflow:hidden;box-shadow:0 14px 36px rgba(40,60,100,.14);aspect-ratio:9/16;background:#dde8f9}
.wsnb__vm video,.wsnb__vm img{width:100%;height:100%;object-fit:cover;display:block}
.wsnb__spec{display:flex;flex-direction:column;gap:12px;margin:6px 0 18px}
.wsnb__spec>div{display:flex;gap:14px;align-items:flex-start}
.wsnb__spec p{margin:0;font-size:15px;line-height:1.55;color:#3a4860}.wsnb__spec strong{color:#111a2e}
.wsnb__si{flex:0 0 42px;width:42px;height:42px;border-radius:50%;background:#dde8f9;color:#3d5684;display:inline-flex;align-items:center;justify-content:center}
.wsnb__q{margin:0;background:#ecf2fb;border-radius:16px;padding:20px 22px 18px;position:relative}
.wsnb__qi{position:absolute;top:18px;right:18px;color:#6e8cc4}
.wsnb__q p{margin:6px 0 8px;font-size:16px;line-height:1.55;font-style:italic;color:#111a2e}
.wsnb__q cite{font-style:normal;font-weight:700;font-size:14px;color:#3d5684}.wsnb__q cite em{font-style:normal;font-weight:600;color:#6b7891}
.wsnb__zv{color:#e0a33c;letter-spacing:2px;font-size:17px}
.wsnb__k6{display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-top:18px}
.wsnb__k{background:#fff;border-radius:16px;padding:20px;box-shadow:0 6px 20px rgba(40,60,100,.09);transition:transform .2s,box-shadow .2s}
.wsnb__k:hover{transform:translateY(-3px);box-shadow:0 12px 28px rgba(40,60,100,.14)}
.wsnb__k strong{display:block;font-size:15.5px;margin:12px 0 4px;color:#111a2e}
.wsnb__k p{margin:0;font-size:14px;line-height:1.5;color:#4a5872}
.wsnb__ki{width:48px;height:48px;border-radius:50%;background:#dde8f9;border:1.5px solid #4e6a9a;color:#3d5684;display:inline-flex;align-items:center;justify-content:center;box-sizing:border-box}
.wsnb__g3{display:grid;grid-template-columns:repeat(3,1fr);gap:24px;margin-top:26px;align-items:stretch}
.wsnb__st{background:#fff;border-radius:18px;padding:32px 26px;text-align:center;box-shadow:0 8px 24px rgba(40,60,100,.10);display:flex;flex-direction:column;align-items:center;gap:16px;transition:transform .2s}
.wsnb__st:hover{transform:translateY(-3px)}
.wsnb__st p{margin:0;font-size:16px;line-height:1.5;color:#3a4860}
.wsnb__ring{--p:90;width:120px;height:120px;border-radius:50%;background:conic-gradient(#4e6a9a calc(var(--p)*1%),#dde8f9 0);display:flex;align-items:center;justify-content:center}
.wsnb__ring span{width:96px;height:96px;border-radius:50%;background:#fff;display:flex;align-items:center;justify-content:center;font-size:26px;font-weight:800;color:#3d5684}
.wsnb__ocj{display:grid;grid-template-columns:auto 1fr;gap:36px;align-items:center;background:#fff;border-radius:18px;padding:24px 32px;box-shadow:0 8px 24px rgba(40,60,100,.08);margin-top:18px}
.wsnb__ocn{display:flex;flex-direction:column;align-items:center;gap:2px;padding-right:32px;border-right:1px solid #e3e9f3}
.wsnb__ocn strong{font-size:44px;line-height:1;color:#3d5684}.wsnb__ocn span:last-child{font-size:13px;color:#6b7891}
.wsnb__bars{display:flex;flex-direction:column;gap:7px}
.wsnb__bar{display:grid;grid-template-columns:34px 1fr 46px;gap:12px;align-items:center;font-size:13.5px;color:#3a4860}
.wsnb__bar i{height:8px;border-radius:8px;background:#e3e9f3;overflow:hidden;display:block}.wsnb__bar b{display:block;height:100%;background:#4e6a9a;border-radius:8px}
.wsnb__r{background:#fff;border-radius:18px;overflow:hidden;box-shadow:0 8px 24px rgba(40,60,100,.10);display:flex;flex-direction:column;transition:transform .2s}
.wsnb__r:hover{transform:translateY(-3px)}
.wsnb__rm{aspect-ratio:4/3}.wsnb__rm img{width:100%;height:100%;object-fit:cover;display:block}
.wsnb__rt{padding:22px 24px 24px;display:flex;flex-direction:column;flex:1}
.wsnb__rt strong{font-size:17px;margin:6px 0 8px;color:#111a2e}
.wsnb__rt p{margin:0 0 14px;font-size:15.5px;line-height:1.55;color:#33404f;flex:1}
.wsnb__ime{font-weight:700;font-size:14px;color:#3d5684}.wsnb__ime em{font-style:normal;font-weight:600;color:#6b7891}
.wsnb__vs{display:grid;grid-template-columns:1fr auto 1fr;gap:22px;align-items:center;margin-top:26px}
.wsnb__pl{background:#fff;border-radius:18px;padding:28px 28px 22px;box-shadow:0 8px 24px rgba(40,60,100,.10);position:relative;height:100%;box-sizing:border-box}
.wsnb__pl--stari{background:#f6f7fa;box-shadow:none}
.wsnb__pl--nas{box-shadow:0 14px 36px rgba(40,60,100,.18)}
.wsnb__badge{position:absolute;top:-13px;left:28px;background:#4e6a9a;color:#fff;font-size:12px;font-weight:800;letter-spacing:.8px;text-transform:uppercase;border-radius:20px;padding:6px 14px}
.wsnb__ph{display:flex;gap:12px;align-items:center;margin-bottom:14px}
.wsnb__ph h3{margin:0;font-size:19px;font-weight:800;color:#111a2e}
.wsnb__phi{width:40px;height:40px;border-radius:50%;background:#dde8f9;color:#3d5684;display:inline-flex;align-items:center;justify-content:center}
.wsnb__pl--stari .wsnb__phi{background:#e6e8ee;color:#7a8396}
.wsnb__pr{display:flex;gap:12px;align-items:flex-start;padding:12px 0;border-top:1px solid #edf0f5}
.wsnb__pr p{margin:0;font-size:15px;line-height:1.55;color:#3a4860}
.wsnb__ok,.wsnb__x{flex:0 0 24px;width:24px;height:24px;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;margin-top:1px}
.wsnb__ok{background:#4e6a9a;color:#fff}.wsnb__x{background:#fbe5e2;color:#c0392b}
.wsnb__vsk{width:58px;height:58px;border-radius:50%;background:#111a2e;color:#fff;font-weight:800;font-size:17px;display:flex;align-items:center;justify-content:center}
@media (max-width:860px){
.wsnb__s{padding:48px 0}
.wsnb__dva{grid-template-columns:minmax(0,1fr);gap:26px}.wsnb__dva--rev>.wsnb__media{order:0}
.wsnb__g3{grid-template-columns:1fr}
.wsnb__g3.wsnb__kar{display:flex;overflow-x:auto;scroll-snap-type:x mandatory;gap:16px;padding:4px 2px 14px;-webkit-overflow-scrolling:touch}
.wsnb__kar>.wsnb__r{flex:0 0 84%;scroll-snap-align:start}
.wsnb__vs{grid-template-columns:1fr;gap:16px}.wsnb__vsk{margin:0 auto}
.wsnb__ocj{grid-template-columns:1fr;gap:18px;padding:22px}.wsnb__ocn{padding:0 0 16px;border-right:0;border-bottom:1px solid #e3e9f3}
}
@media (max-width:767px){.wsnb__v{padding:0 16px}}
@media (max-width:600px){.wsnb__h2{font-size:25px}.wsnb__k6{grid-template-columns:1fr}.wsnb__vid2{gap:10px}}
</style>
