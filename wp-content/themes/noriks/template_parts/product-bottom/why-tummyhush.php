<?php
/**
 * NORIKS pojas za bebin trbuscic (orto-tummyhush) - mekani Minky Dot pojas s toplim ulozkom od crvenog graha za bebe 0-12 mjeseci, 4 boje - why sekcije po natancni strukturi originala.
 *
 * STRUKTURA ORIGINALA:
   0. galerija (11 slik + 1 video na 2. mestu) + izbira barve (krem / plava / mint / roza) + paketi - pri nas galerija 11 slik (napisi lokalizirani s Higgsfieldom, tuja znamka -> NORIKS) + video za glavno sliko + kartice ponud
   1. trak prednosti (dostava, jamstvo, Minky Dot, bez lijekova) + 3 kartice z ikonami (metoda tople obloge / Minky Dot mekoca / 30-nocno jamstvo) - pri nas 3 kartice z ikonami (jamstvo -> 30 dana za povrat), naslov "pazi na kopije s Amazona" izpuscen (tuja znamka)
   2. "8,700+ BANDS SOLD" - 3 videi ustvarjalk v vrsti (baka / mlada mama / kako se stavi) - pri nas 3 videi v vrsti (mobil karusel), stevilo prodanih izpusceno
   3. "What people are saying" - komentarji s Facebooka (12) - pri nas 12 kartic komentarjev (3 v vrsti, mobil karusel), hrvaska imena
   4. "If you've been up since 3am, this is for you." - zgodba nastanka, slika levo, besedilo desno - pri nas slika levo, besedilo desno (brez imen ustanoviteljev)
   5. "Two evidence-backed methods, one soft band." - 3 kartice s sliko (zagrljaj kao u maternici / toplo, nikad vruce / Minky Dot) - pri nas 3 kartice s sliko (napisi na slikah lokalizirani)
   6. "8,217 verified reviews" - izpostavljeno mnenje s sliko + 5 citatov - pri nas slika desno + izpostavljeno mnenje, pod tem 5 citatov (+1 slika kupca) v mrezi 3 v vrsti; stevilo mnenj originala izpusceno
   7. mnenja iz trgovine (8 kratkih, z barvo pojasa) - pri nas 8 kartic (4 v vrsti) z oznako barve
   8. "You've probably already spent $200+" - besedilo + primerjalna tabela (pojas / kapi / caj / trikovi s grijacem) - pri nas besedilo s kljukicami levo, tabela desno
   9. pismo ustanoviteljev (Sarah & James) - IZPUSCENO (tuji ustanovitelji in znamka)
   10. izbira paketa - pri nas kartice ponud zgoraj v buyboxu
   11. 30-nocno jamstvo vracila - pri nas NORIKS pogoji (30 dana za povrat)
   12. brezplacna e-knjiga - IZPUSCENO (je ne nudimo)
   13. FAQ - pri nas FAQ_HR_tummyhush.php
   14. donacija tuji ustanovi (ASRM) + zakljucni CTA - IZPUSCENO
   Izpusceno: ocena in stevilo mnenj originala (4.9 / 8,217), 6,500+ kupcev, 8,700+ prodanih, e-knjiga, tuje jamstvo 30 noci, tuja znamka.
 * SLIKE: /img/tummyhush/noriks-tummyhush-noc.webp, /img/tummyhush/noriks-tummyhush-podesivo.webp, /img/tummyhush/noriks-tummyhush-toplina.webp, /img/tummyhush/noriks-tummyhush-sigurno.webp, /img/tummyhush/noriks-tummyhush-mama.webp, /img/tummyhush/noriks-tummyhush-tata.webp, /img/tummyhush/noriks-tummyhush-galerija-01-spava-krem.webp
 * VIDEO: /img/tummyhush/noriks-tummyhush-video-baka.mp4, /img/tummyhush/noriks-tummyhush-video-mama.mp4, /img/tummyhush/noriks-tummyhush-video-postavljanje.mp4
 * BARVA ORIGINALA: #F5F0E8 (krem ozadje sekcij originala, krem pojas); za --bg uporabljena neposredno #f5f0e8, akcent #a06a4f (topla karamela)
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$th_u   = get_template_directory_uri() . '/img/tummyhush/';
$th_svg = function ( $d, $s = 24 ) {
	return '<svg viewBox="0 0 24 24" width="' . (int) $s . '" height="' . (int) $s . '" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $d . '</svg>';
};
$th_ik = array(
	'toplina' => '<path d="M8 4c-1.5 2 1.5 3 0 5M12 4c-1.5 2 1.5 3 0 5M16 4c-1.5 2 1.5 3 0 5"/><rect x="4" y="12" width="16" height="8" rx="3"/>',
	'meko'    => '<circle cx="7" cy="9" r="1.2"/><circle cx="12" cy="7" r="1.2"/><circle cx="17" cy="9" r="1.2"/><circle cx="9" cy="14" r="1.2"/><circle cx="15" cy="14" r="1.2"/><circle cx="12" cy="18" r="1.2"/><rect x="3" y="3" width="18" height="18" rx="6"/>',
	'povrat'  => '<path d="M4 12a8 8 0 1 0 2.4-5.7"/><path d="M4 4v4.5h4.5"/><path d="M12 8v4l2.6 2"/>',
	'tick'    => '<path d="M5 12l5 5 9-10"/>',
	'x'       => '<path d="M7 7l10 10M17 7L7 17"/>',
);
?>
<div class="wsth">

<!-- 1. Prednosti: 3 kartice z ikonami -->
<section class="wsth__s wsth__s--bg">
	<div class="wsth__v">
		<div class="wsth__kicker wsth__c">NJEŽNO I SIGURNO</div>
		<h2 class="wsth__h2 wsth__c">Toplina i lagani pritisak – <em>bez kapi i bez lijekova</em></h2>
		<p class="wsth__p wsth__c">Za svakodnevnu upotrebu kod beba od 0 do 12 mjeseci. Mekani Minky Dot omotač i uložak od crvenog graha koji se vadi.</p>
		<div class="wsth__g3">
			<div class="wsth__b"><span class="wsth__bi"><?php echo $th_svg( $th_ik['toplina'], 28 ); ?></span><strong>Metoda tople obloge</strong><p>Pristup koji pedijatri najčešće preporučuju kao prvi korak – topla obloga i nježan pritisak na trbuščić u jednom pojasu.</p></div>
			<div class="wsth__b"><span class="wsth__bi"><?php echo $th_svg( $th_ik['meko'], 28 ); ?></span><strong>Minky Dot mekoća</strong><p>Ugodno mekan pliš sa sitnim izbočenim točkicama. Bez kapi, bez mirisa – samo mekoća koju beba voli.</p></div>
			<div class="wsth__b"><span class="wsth__bi"><?php echo $th_svg( $th_ik['povrat'], 28 ); ?></span><strong>30 dana za povrat</strong><p>Isprobajte pojas kod kuće. Ako vam ne odgovara, imate 30 dana za povrat novca – bez kompliciranja.</p></div>
		</div>
	</div>
</section>

<!-- 2. 3 videi ustvarjalk -->
<section class="wsth__s">
	<div class="wsth__v">
		<div class="wsth__kicker wsth__c">ISKUSTVA RODITELJA</div>
		<h2 class="wsth__h2 wsth__c">Pogledajte pojas <em>u stvarnom životu</em></h2>
		<p class="wsth__p wsth__c">Videi snimljeni s NORIKS pojasom za trbuščić – od bake do mlade mame.</p>
		<div class="wsth__g3 wsth__kar">
			<div class="wsth__vk"><div class="wsth__vm"><video autoplay muted loop playsinline webkit-playsinline preload="metadata" poster="<?php echo esc_url( $th_u . 'noriks-tummyhush-video-baka.jpg' ); ?>" aria-label="Baka pokazuje NORIKS pojas za trbuščić"><source src="<?php echo esc_url( $th_u . 'noriks-tummyhush-video-baka.mp4' ); ?>" type="video/mp4"></video></div><div class="wsth__vt"><strong>Iskustvo jedne bake</strong><span>Kako ga koristi s unukom</span></div></div>
			<div class="wsth__vk"><div class="wsth__vm"><video autoplay muted loop playsinline webkit-playsinline preload="metadata" poster="<?php echo esc_url( $th_u . 'noriks-tummyhush-video-mama.jpg' ); ?>" aria-label="Mama pokazuje plavi NORIKS pojas za trbuščić"><source src="<?php echo esc_url( $th_u . 'noriks-tummyhush-video-mama.mp4' ); ?>" type="video/mp4"></video></div><div class="wsth__vt"><strong>Prvi dojam mlade mame</strong><span>Mekoća i uložak izbliza</span></div></div>
			<div class="wsth__vk"><div class="wsth__vm"><video autoplay muted loop playsinline webkit-playsinline preload="metadata" poster="<?php echo esc_url( $th_u . 'noriks-tummyhush-video-postavljanje.jpg' ); ?>" aria-label="Kako se priprema i stavlja NORIKS pojas za trbuščić"><source src="<?php echo esc_url( $th_u . 'noriks-tummyhush-video-postavljanje.mp4' ); ?>" type="video/mp4"></video></div><div class="wsth__vt"><strong>Kako se stavlja</strong><span>Zagrij, omotaj, smiri</span></div></div>
		</div>
	</div>
</section>

<!-- 3. Komentarji -->
<section class="wsth__s wsth__s--bg">
	<div class="wsth__v">
		<div class="wsth__kicker wsth__c">IZ KOMENTARA</div>
		<h2 class="wsth__h2 wsth__c">Što ljudi <em>kažu</em></h2>
		<div class="wsth__g3 wsth__kar">
			<?php
			foreach ( array(
				array( 'Katica P.', 'Gdje je ovo bilo kad sam rodila kćer? Provela sam toliko noći na kauču s njezinim trbuščićem na svom – samo je tako mogla zaspati!' ),
				array( 'Kristina L.', 'Kupila sam i oduševljena sam.' ),
				array( 'Marija B.', 'Kako bi mi ovo dobro došlo prije 40 godina za mog sina s grčevima! Još se sjećam koliko je boljelo što mu nisam mogla pomoći, koliko god se trudila.' ),
				array( 'Jadranka B.', 'Nekad je to bila boca s toplom vodom – bebu bi položili na nju i zaspala bi. Ovo zvuči odlično.' ),
				array( 'Snježana B.', 'Pojasevi za trbuščić davali su se mamama u bolnici prije odlaska kući. Drago mi je što se vraćaju!' ),
				array( 'Jasna B.', 'Imala sam bebu s grčevima 1989. i ovo bi bilo pravo čudo. Kupujem za prijateljicu koja rađa u ožujku!' ),
				array( 'Kata N.', 'Kćeri sam oko trbuščića vezala dugu čarapu. Malo je pomoglo, ali s toplim uloškom ovaj pojas sigurno pomaže puno više.' ),
				array( 'Dragica V.', 'Naručujem dva, možda i tri – stižu mi nova unučad i prva unuka u rujnu.' ),
				array( 'Kruno T.', 'I mi smo koristili pojaseve za djecu, moja baka ih je šivala. Mlađe generacije su mislile da su nepotrebni. Ipak smo nešto znali.' ),
				array( 'Sanja L.', 'Ja sam stavljala bocu s toplom vodom između sebe i bebe. Odlično je funkcioniralo – i to prije 50 godina.' ),
				array( 'Karmen B.', 'Genijalno! Pametan poklon za novorođenče. Obožavam.' ),
				array( 'Gordana H.', 'Zvuči kao spas za roditelje čija beba plače čim nije u naručju.' ),
			) as $k ) :
				?>
				<div class="wsth__fb"><div class="wsth__fbh"><span class="wsth__av"><?php echo esc_html( mb_substr( $k[0], 0, 1 ) ); ?></span><strong><?php echo esc_html( $k[0] ); ?></strong></div><p><?php echo esc_html( $k[1] ); ?></p></div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- 4. Zgodba: slika levo, besedilo desno -->
<section class="wsth__s">
	<div class="wsth__v wsth__dva">
		<div class="wsth__media wsth__media--43"><img src="<?php echo esc_url( $th_u . 'noriks-tummyhush-noc.webp' ); ?>" alt="Umorni roditelji noću za kuhinjskim stolom s pojasom za trbuščić" loading="eager" decoding="async"></div>
		<div>
			<div class="wsth__kicker">KAKO JE NASTAO</div>
			<h2 class="wsth__h2">Ako ste budni od 3 ujutro, <em>ovo je za vas.</em></h2>
			<p class="wsth__p">„Probali smo sve. Onda smo napravili ono što smo željeli da postoji.“ Metoda koju pedijatri najčešće spominju – topla obloga i nježan pritisak – stara je, nježna i sigurna prva pomoć za smirivanje beba.</p>
			<p class="wsth__p">No nitko je nije učinio jednostavnom za bebu koja plače u 3:48 ujutro. Zato je nastao mekani Minky Dot pojas koji toplinu i lagani pritisak spaja u jedan jednostavan omotač.</p>
			<p class="wsth__p">Danas većina roditelja kaže da se beba smiri za otprilike 12 minuta, a večeri ponovno postaju podnošljive.</p>
			<p class="wsth__z">Nije čudo – to je alat koji vam vraća večeri.</p>
		</div>
	</div>
</section>

<!-- 5. Kako djeluje: 3 kartice s sliko -->
<section class="wsth__s wsth__s--bg">
	<div class="wsth__v">
		<div class="wsth__kicker wsth__c">KAKO DJELUJE</div>
		<h2 class="wsth__h2 wsth__c">Dvije provjerene metode, <em>jedan mekani pojas</em></h2>
		<p class="wsth__p wsth__c">Topla obloga i nježan pritisak na trbuščić – spojeni u jednom pojasu, bez miješanja, mjerenja i nagađanja.</p>
		<div class="wsth__g3 wsth__kar">
			<div class="wsth__k"><div class="wsth__km"><img src="<?php echo esc_url( $th_u . 'noriks-tummyhush-podesivo.webp' ); ?>" alt="Mama namješta podesivi pojas na bebin trbuščić" loading="eager" decoding="async"></div><div class="wsth__kt"><strong>Zagrljaj kao u maternici</strong><p>Pojas lagano i ravnomjerno pritišće trbuščić, pa se beba osjeća držano, smireno i sigurno.</p></div></div>
			<div class="wsth__k"><div class="wsth__km"><img src="<?php echo esc_url( $th_u . 'noriks-tummyhush-toplina.webp' ); ?>" alt="Prikaz topline uloška na bebinom trbuščiću" loading="eager" decoding="async"></div><div class="wsth__kt"><strong>Toplo, nikad vruće</strong><p>Uložak od crvenog graha zagrije se u mikrovalnoj za oko 10 sekundi i pomaže opustiti trbuščić bez lijekova.</p></div></div>
			<div class="wsth__k"><div class="wsth__km"><img src="<?php echo esc_url( $th_u . 'noriks-tummyhush-sigurno.webp' ); ?>" alt="Krem pojas za trbuščić s pamukom, lavandom i crvenim grahom" loading="eager" decoding="async"></div><div class="wsth__kt"><strong>Mekani Minky Dot</strong><p>Kratak, baršunast pliš sa sitnim točkicama – ugodan na dodir, pere se u perilici, za svakodnevnu upotrebu.</p></div></div>
		</div>
	</div>
</section>

<!-- 6. Mnenja roditeljev: slika desno + izpostavljeno mnenje, pod tem citati -->
<section class="wsth__s">
	<div class="wsth__v wsth__dva wsth__dva--rev">
		<div class="wsth__media wsth__media--kv"><img src="<?php echo esc_url( $th_u . 'noriks-tummyhush-mama.webp' ); ?>" alt="Nasmijana mama drži bebu s roza pojasom za trbuščić" loading="eager" decoding="async"></div>
		<div>
			<div class="wsth__kicker">ŠTO KAŽU RODITELJI</div>
			<div class="wsth__zv">★★★★★</div>
			<h2 class="wsth__h2">„Prve noći s tri sata vrištanja <em>spali smo na dvadesetak minuta nemira.</em>“</h2>
			<p class="wsth__p">Probali smo kapi za grčeve, kapi za plinove, biciklić nogicama, ljuljanje, vožnju autom – sve. Luka se s pojasom smirio već prve noći, a do treće smo ponovno spavali u komadu.</p>
			<p class="wsth__ime">Ivana R. · Osijek · provjerena kupnja</p>
		</div>
	</div>
	<div class="wsth__v">
		<div class="wsth__g3 wsth__g3--q">
			<div class="wsth__q"><span class="wsth__zv">★★★★★</span><strong>„Od 8 buđenja na 3.“</strong><p>Nije savršeno, ali je dramatično bolje. Dovoljno da se opet osjećamo kao ljudi.</p><span class="wsth__ime">Marko i Dana T. · Zagreb</span></div>
			<div class="wsth__q"><span class="wsth__zv">★★★★★</span><strong>„Mehanizam ima smisla.“</strong><p>Radim kao dječja medicinska sestra i pristup topla obloga plus pritisak bio mi je odmah logičan.</p><span class="wsth__ime">Petra P. · Rijeka</span></div>
			<div class="wsth__q wsth__q--img"><img src="<?php echo esc_url( $th_u . 'noriks-tummyhush-tata.webp' ); ?>" alt="Tata drži bebu s plavim pojasom za trbuščić" loading="eager" decoding="async"></div>
			<div class="wsth__q"><span class="wsth__zv">★★★★★</span><strong>„Probajte imati dvije bebe s grčevima.“</strong><p>Oba dečka se sada smire za 15–20 minuta. To je razlika između preživljavanja i potonuća.</p><span class="wsth__ime">Ana C. · Split</span></div>
			<div class="wsth__q"><span class="wsth__zv">★★★★★</span><strong>„Trosatnog vrištanja više nema.“</strong><p>Još ima nemirnih trenutaka. Ali više nemam osjećaj da je cijela večer unaprijed izgubljena.</p><span class="wsth__ime">Tomislav K. · Zadar</span></div>
			<div class="wsth__q"><span class="wsth__zv">★★★★★</span><strong>„Od prvog dana osjećali smo se sigurno.“</strong><p>Našoj pedijatrici se metoda odmah svidjela – nema kapi, lijekova ni sastojaka o kojima treba brinuti.</p><span class="wsth__ime">Lucija M. · provjerena kupnja</span></div>
		</div>
	</div>
</section>

<!-- 7. Kratka mnenja kupcev z barvo -->
<section class="wsth__s wsth__s--bg">
	<div class="wsth__v">
		<div class="wsth__kicker wsth__c">RECENZIJE KUPACA</div>
		<h2 class="wsth__h2 wsth__c">Kupci o pojasu – <em>njihovim riječima</em></h2>
		<div class="wsth__g4 wsth__kar">
			<?php
			foreach ( array(
				array( 'Krem', 'Moj unuk je s pojasom spavao gotovo 5 sati u komadu.', 'Snježana', '17. 10. 2026.' ),
				array( 'Krem', 'Sladak, mekan i umirujući za nemirnu bebu.', 'Marija', '5. 11. 2026.' ),
				array( 'Krem', 'Tako su slatki! Poklonila sam ih na baby showeru. Brzo dostavljeno.', 'Stela', '25. 10. 2026.' ),
				array( 'Krem', 'Pakiranje za spremanje pojaseva je promišljeno. Tekstura pojasa je umirujuća. Upute vrlo korisne. Hvala!', 'Jelena', '8. 11. 2026.' ),
				array( 'Roza', 'Obožavam tu mekoću!', 'Vesna', '3. 12. 2026.' ),
				array( 'Roza', 'Točno ono što sam očekivala, a stiglo je prilično brzo.', 'Kristina', '30. 10. 2026.' ),
				array( 'Krem', 'Odličan proizvod.', 'Lana', '6. 11. 2026.' ),
				array( 'Mint', 'Super proizvod!', 'Josipa', '3. 11. 2026.' ),
			) as $r ) :
				?>
				<div class="wsth__sr"><span class="wsth__oz"><?php echo esc_html( $r[0] ); ?></span><span class="wsth__zv">★★★★★</span><p><?php echo esc_html( $r[1] ); ?></p><div class="wsth__srh"><span class="wsth__av"><?php echo esc_html( mb_substr( $r[2], 0, 1 ) ); ?></span><strong><?php echo esc_html( $r[2] ); ?></strong><small><?php echo esc_html( $r[3] ); ?></small></div></div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- 8. Primerjava: besedilo levo, tabela desno -->
<section class="wsth__s">
	<div class="wsth__v wsth__dva wsth__dva--tab">
		<div>
			<div class="wsth__kicker">ZAŠTO JE BOLJE</div>
			<h2 class="wsth__h2">Vjerojatno ste već potrošili <em>stotine eura.</em></h2>
			<p class="wsth__p">Većina obitelji do nas dođe nakon pola ormarića „možda pomogne“ rješenja: kapi za grčeve, kapi za plinove, probiotici, vibrirajuće ljuljačke – većina pomaže nekoliko minuta ili nimalo.</p>
			<p class="wsth__p">NORIKS pojas je jedna stvar bez ikakvih sastojaka koja radi isto što i držanje bebe na podlaktici („tiger hold“) – samo bez ruke koja vam otpada.</p>
			<ul class="wsth__lst">
				<li><span class="wsth__li"><?php echo $th_svg( $th_ik['tick'], 16 ); ?></span>Toplina i nježan pritisak zajedno</li>
				<li><span class="wsth__li"><?php echo $th_svg( $th_ik['tick'], 16 ); ?></span>Bez lijekova i bez sastojaka</li>
				<li><span class="wsth__li"><?php echo $th_svg( $th_ik['tick'], 16 ); ?></span>Za višekratnu, svakodnevnu večernju rutinu</li>
			</ul>
		</div>
		<div class="wsth__cmp">
			<table>
				<thead><tr><th></th><th class="wsth__cmp-n">NORIKS pojas</th><th>Kapi za plinove</th><th>Kapi za grčeve</th><th>Trikovi s grijačem</th></tr></thead>
				<tbody>
					<?php
					foreach ( array(
						array( 'Toplina + nježan pritisak', '+', '-', '-', 'Djelomično' ),
						array( 'Bez lijekova i sastojaka', '+', '-', '-', '+' ),
						array( 'Za korištenje u 3 ujutro', '+', 'Neuredno', 'Neuredno', 'Nesigurno' ),
						array( 'Višekratna večernja rutina', '+', '-', '-', '-' ),
					) as $r ) :
						echo '<tr><td>' . esc_html( $r[0] ) . '</td>';
						for ( $i = 1; $i < 5; $i++ ) {
							$cls = 1 === $i ? ' class="wsth__cmp-n"' : '';
							if ( '+' === $r[ $i ] ) {
								echo '<td' . $cls . '><span class="wsth__da">' . $th_svg( $th_ik['tick'], 14 ) . '</span></td>';
							} elseif ( '-' === $r[ $i ] ) {
								echo '<td' . $cls . '><span class="wsth__ne">' . $th_svg( $th_ik['x'], 12 ) . '</span></td>';
							} else {
								echo '<td' . $cls . '><small>' . esc_html( $r[ $i ] ) . '</small></td>';
							}
						}
						echo '</tr>';
					endforeach;
					?>
				</tbody>
			</table>
		</div>
	</div>
</section>

<section class="wsth__s wsth__s--bg npg-s"><?php $npg = array( 'izdelek' => 'NORIKS pojas za trbuščić', 'barva' => '#a06a4f' ); include __DIR__ . '/noriks-pogoji.php'; ?></section>

</div>
<style>
.wsth{color:#2b2622;font-family:inherit}
.wsth__s{padding:72px 0;background:#fff}.wsth__s.wsth__s--bg{background:#f5f0e8}
.wsth__v{width:100%;max-width:1240px;margin:0 auto;padding:0 24px;box-sizing:border-box}
.wsth__v+.wsth__v{margin-top:36px}
.wsth__c{text-align:center}
.wsth__kicker{display:inline-flex;align-items:center;gap:10px;font-size:13px;letter-spacing:1.4px;text-transform:uppercase;color:#a06a4f;margin:0 0 10px;font-weight:800}
.wsth__kicker::before{content:"";width:26px;height:2px;background:#a06a4f;border-radius:2px}
.wsth__kicker.wsth__c{display:flex;justify-content:center}
.wsth__h2{font-size:clamp(26px,3vw,36px);font-weight:800;line-height:1.2;margin:0 0 16px;color:#2b2622}.wsth__h2 em{font-style:italic;color:#a06a4f}
.wsth__p{font-size:16px;line-height:1.65;color:#544a43;margin:0 0 14px}
.wsth__p.wsth__c{max-width:none}
.wsth__z{font-weight:800;font-size:17px;color:#2b2622;margin:16px 0 0;padding-left:14px;border-left:3px solid #a06a4f}
.wsth__dva{display:grid;grid-template-columns:1fr 1fr;gap:56px;align-items:center}.wsth__dva>div{min-width:0}
.wsth__dva--rev>.wsth__media{order:2}
.wsth__dva--tab{grid-template-columns:1fr 1.2fr}
.wsth__media{border-radius:18px;overflow:hidden;box-shadow:0 14px 36px rgba(110,70,45,.14);aspect-ratio:4/5;background:#efe5d8}
.wsth__media--kv{aspect-ratio:1/1}.wsth__media--43{aspect-ratio:4/3}
.wsth__media img{width:100%;height:100%;object-fit:cover;display:block}
.wsth__g3{display:grid;grid-template-columns:repeat(3,1fr);gap:24px;margin-top:26px;align-items:stretch}
.wsth__g4{display:grid;grid-template-columns:repeat(4,1fr);gap:20px;margin-top:26px;align-items:stretch}
.wsth__b{background:#fff;border-radius:18px;padding:30px 26px;box-shadow:0 8px 24px rgba(110,70,45,.10);text-align:center;transition:transform .2s,box-shadow .2s}
.wsth__b:hover,.wsth__k:hover,.wsth__fb:hover,.wsth__q:hover,.wsth__sr:hover{transform:translateY(-3px);box-shadow:0 14px 30px rgba(110,70,45,.15)}
.wsth__bi{display:inline-flex;width:64px;height:64px;border-radius:50%;background:#f3e6da;border:1.5px solid #a06a4f;color:#a06a4f;align-items:center;justify-content:center;margin-bottom:14px;box-sizing:border-box}
.wsth__b strong{display:block;font-size:18px;color:#2b2622;margin-bottom:8px}
.wsth__b p{margin:0;font-size:15px;line-height:1.55;color:#5f544c}
.wsth__vk{background:#fff;border-radius:18px;overflow:hidden;box-shadow:0 8px 24px rgba(110,70,45,.10);display:flex;flex-direction:column}
.wsth__vm{aspect-ratio:9/16;background:#000}.wsth__vm video{width:100%;height:100%;object-fit:cover;display:block}
.wsth__vt{padding:16px 20px 18px;text-align:center}.wsth__vt strong{display:block;font-size:17px;color:#2b2622}.wsth__vt span{font-size:14px;color:#7a6d63}
.wsth__fb{background:#fff;border-radius:16px;padding:22px 24px;box-shadow:0 6px 20px rgba(110,70,45,.08);transition:transform .2s,box-shadow .2s}
.wsth__fbh,.wsth__srh{display:flex;align-items:center;gap:10px;margin-bottom:10px}
.wsth__av{flex:0 0 38px;width:38px;height:38px;border-radius:50%;background:#f3e6da;color:#a06a4f;font-weight:800;display:inline-flex;align-items:center;justify-content:center;font-size:16px}
.wsth__fbh strong,.wsth__srh strong{font-size:15.5px;color:#2b2622}
.wsth__fb p{margin:0;font-size:15.5px;line-height:1.55;color:#4d433c}
.wsth__k{background:#fff;border-radius:18px;overflow:hidden;box-shadow:0 8px 24px rgba(110,70,45,.10);display:flex;flex-direction:column;transition:transform .2s,box-shadow .2s}
.wsth__km{aspect-ratio:1/1;background:#efe5d8}.wsth__km img{width:100%;height:100%;object-fit:cover;display:block}
.wsth__kt{padding:20px 24px 24px;text-align:center}.wsth__kt strong{display:block;font-size:18px;color:#2b2622;margin-bottom:6px}.wsth__kt p{margin:0;font-size:15px;line-height:1.55;color:#5f544c}
.wsth__zv{display:block;color:#e0a33c;letter-spacing:2px;font-size:16px;margin:0 0 8px}
.wsth__ime{display:block;font-weight:700;font-size:14px;color:#7a6d63;margin-top:10px}
.wsth__q{background:#f5f0e8;border-radius:18px;padding:26px 26px 24px;transition:transform .2s,box-shadow .2s}
.wsth__q strong{display:block;font-size:18px;line-height:1.35;color:#2b2622;margin-bottom:8px;font-style:italic}
.wsth__q p{margin:0;font-size:15.5px;line-height:1.55;color:#4d433c}
.wsth__g3--q .wsth__q{display:flex;flex-direction:column;justify-content:center}
.wsth__q--img{padding:0;overflow:hidden;position:relative;min-height:200px}.wsth__q--img img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;display:block}
@media (max-width:767px){.wsth__q--img{min-height:0;aspect-ratio:4/3}}
.wsth__sr{background:#fff;border-radius:16px;padding:20px 22px;box-shadow:0 6px 20px rgba(110,70,45,.08);display:flex;flex-direction:column;transition:transform .2s,box-shadow .2s}
.wsth__sr p{margin:0 0 14px;font-size:15px;line-height:1.55;color:#4d433c;flex:1}
.wsth__srh{margin:0}.wsth__srh small{margin-left:auto;font-size:12.5px;color:#9a8d82}
.wsth__oz{align-self:flex-start;font-size:12px;font-weight:800;letter-spacing:.6px;text-transform:uppercase;background:#f3e6da;color:#a06a4f;border-radius:20px;padding:4px 12px;margin-bottom:10px}
.wsth__lst{list-style:none;margin:8px 0 0;padding:0;display:flex;flex-direction:column;gap:12px}
.wsth__lst li{display:flex;gap:12px;align-items:center;font-size:15.5px;color:#2b2622;font-weight:600;list-style:none}
.wsth__li{flex:0 0 30px;width:30px;height:30px;border-radius:50%;background:#a06a4f;color:#fff;display:inline-flex;align-items:center;justify-content:center}
.wsth__cmp{background:#fff;border-radius:18px;box-shadow:0 8px 24px rgba(110,70,45,.12);overflow-x:auto}
.wsth__cmp table{width:100%;border-collapse:collapse;margin:0;min-width:520px}
.wsth__cmp th,.wsth__cmp td{padding:15px 12px;text-align:center;border:0;border-bottom:1px solid #efe5d8;font-size:15px;line-height:1.35;color:#4d433c;vertical-align:middle;background:transparent}
.wsth__cmp td:first-child{text-align:left;font-weight:700;color:#2b2622;padding-left:20px}
.wsth__cmp tr:last-child td{border-bottom:0}
.wsth__cmp th{font-size:14.5px;font-weight:800;color:#2b2622;background:#fff!important}
.wsth__cmp .wsth__cmp-n{background:#f5f0e8!important;color:#a06a4f}
.wsth__cmp small{font-size:13px;color:#7a6d63}
.wsth__da,.wsth__ne{display:inline-flex;width:26px;height:26px;border-radius:50%;align-items:center;justify-content:center}
.wsth__da{background:#a06a4f;color:#fff}.wsth__ne{background:#f6e3e1;color:#b6453a}
@media (max-width:980px){.wsth__g4{grid-template-columns:repeat(2,1fr)}}
@media (max-width:860px){
.wsth__s{padding:48px 0}
.wsth__dva,.wsth__dva--tab{grid-template-columns:minmax(0,1fr);gap:26px}.wsth__dva--rev>.wsth__media{order:0}
.wsth__g3{grid-template-columns:1fr;gap:16px}
.wsth__g3.wsth__kar,.wsth__g4.wsth__kar{display:flex;overflow-x:auto;scroll-snap-type:x mandatory;gap:16px;padding:4px 16px 24px;margin:22px -16px 0;scroll-padding-left:16px;scrollbar-width:none;-webkit-overflow-scrolling:touch}
.wsth__kar::-webkit-scrollbar{display:none}
.wsth__kar>*{flex:0 0 80%;scroll-snap-align:start}
.wsth__g3--q{grid-template-columns:1fr}
}
@media (max-width:767px){.wsth__v{padding:0 16px}}
@media (max-width:600px){.wsth__h2{font-size:25px}}
</style>
