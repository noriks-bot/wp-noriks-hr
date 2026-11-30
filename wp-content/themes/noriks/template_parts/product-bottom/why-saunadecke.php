<?php
/**
 * NORIKS infracrvena sauna deka (orto-saunadecke) - prijenosna infracrvena sauna za kucu, crna ili ljubicasta - why sekcije po natancni strukturi originala.
 *
 * STRUKTURA ORIGINALA:
   0. galerija (6 slik, med njimi slika s kupci) + izbira barve (crna / vijolicna) + paketi z vlozki - pri nas galerija 6 (slika s kupci lokalizirana: 120.000+, brez Nr. 1) + kartice ponud
   1. uvod v buyboxu: "Schmerzen, Verspannungen, Stress - aber kein Platz fur eine eigene Sauna?" + 5 prednosti s kljukicami + 4 kratki videi - pri nas slika levo (vijolicna deka), besedilo + 5 prednosti z ikonami desno; pod tem video kupkinje (1. video originala: nemski podnapisi prekriti z neprosojnim pasom + HR besedilo, kadri z logotipom tuje znamke na deki/torbi izrezani - ostane 23 s) + citat; IZPUSCENI: 2. video (oglasuje vlozek - brisaco, ki je ne prodajamo), 3. video (logotip tuje znamke na deki/torbi skoraj v vsakem kadru - po izrezu manj kot 6 s), 4. video (priporocilo resnicne zdravnice za tujo znamko)
   2. "Wie ein Spa, aber in der Privatsphare deines Zuhauses" - video 16:9 + besedilo - pri nas video desno, besedilo levo (kadri z logotipom in koncna kartica izrezani)
   3. "Warum Koanna die bessere Wahl ist" - primerjava deka vs sauna kabina (5 vrstic) - pri nas tabela s slikama v glavi
   4. "Wie du ... dein wahres Potenzial entfaltest" - 6 prednosti z ikonami (opustanje, regeneracija, bolecine, kalorije, spanec, razstrupljanje) - pri nas 6 kartic z ikonami originala (3 v vrsti)
   5. "Deshalb entscheiden sich Athleten & Gesundheits-Experten" - 6 priporocil resnicnih oseb z imeni in fotografijami - IZPUSCENO (resnicne osebe priporocajo tujo znamko, ne NORIKS)
   6. "Was ist im Lieferumfang enthalten?" - 3 kartice s sliko (deka / upravljalnik / torba) - pri nas 3 kartice s sliko v vrsti (mobil: karusel scroll-snap)
   7. "Eine Decke, viele Vorteile" - 3 bloki slika + besedilo (prenosna / od napetosti do sprostitve / sijaj kot po spa dnevu) - pri nas 3 bloki cik-cak, oznaka nad naslovom v stolpcu besedila
   8. "Kein Grund fur Zweifel. Infrarot ist wissenschaftlich erwiesen." - animacija toplote v misicah + besedilo - pri nas video desno, besedilo levo
   9. mnenja kupcev (widget) - pri nas mnenja v reviews.php
   10. sorodni izdelki - izpusceno
   11. FAQ (12 vprasanj: garancija, mere, uporaba ...) - pri nas FAQ_HR_saunadecke.php; 2-letna garancija izpuscena
   Izpusceno: Black Friday odstevalnik in darilo, Klarna obroki, vlozek (brisaca - je ne prodajamo), ocena in stevilo mnenj originala, "Nr. 1 v Nemciji / 70.000+", tuja znamka.
 * SLIKE: /img/saunadecke/noriks-saunadecke-02-ljubicasta.webp, /img/saunadecke/noriks-saunadecke-kabina.webp, /img/saunadecke/noriks-saunadecke-opustanje-ik.webp, /img/saunadecke/noriks-saunadecke-deka-cista.webp, /img/saunadecke/noriks-saunadecke-upravljac.webp, /img/saunadecke/noriks-saunadecke-torba-cela.webp, /img/saunadecke/noriks-saunadecke-prijenosna.webp, /img/saunadecke/noriks-saunadecke-opustanje.webp, /img/saunadecke/noriks-saunadecke-sjaj.webp
 * VIDEO: /img/saunadecke/noriks-saunadecke-kupkinja.mp4, /img/saunadecke/noriks-saunadecke-spa.mp4, /img/saunadecke/noriks-saunadecke-toplina.mp4
 * BARVA ORIGINALA: #2f6b55 (tamno zelena - ozadja slik in poudarki na originalu); svetel ton za --bg #eef4f1, akcent #2f6b55
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$sd_u  = get_template_directory_uri() . '/img/saunadecke/';
$sd_ik = array(
	'bol'     => '<path d="M12 3v4M12 17v4M3 12h4M17 12h4"/><circle cx="12" cy="12" r="4"/>',
	'mjesec'  => '<path d="M20 14.5A8 8 0 1 1 9.5 4a6.5 6.5 0 0 0 10.5 10.5z"/>',
	'oporavak'=> '<path d="M3 12h4l3-7 4 14 3-7h4"/>',
	'kap'     => '<path d="M12 3c3 4 6 7.5 6 11a6 6 0 0 1-12 0c0-3.5 3-7 6-11z"/>',
	'dom'     => '<path d="M3 11l9-7 9 7"/><path d="M5 10v10h14V10"/><path d="M10 20v-5h4v5"/>',
);
$sd_svg = function ( $d, $s = 24 ) {
	return '<svg viewBox="0 0 24 24" width="' . (int) $s . '" height="' . (int) $s . '" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $d . '</svg>';
};
?>
<div class="wssd">

<!-- 1. Uvod + 5 prednosti -->
<section class="wssd__s wssd__s--bg">
	<div class="wssd__v wssd__dva">
		<div class="wssd__media wssd__media--kv"><img src="<?php echo esc_url( $sd_u . 'noriks-saunadecke-02-ljubicasta.webp' ); ?>" alt="Žena se opušta u ljubičastoj NORIKS infracrvenoj sauna deki na kauču" loading="eager" decoding="async"></div>
		<div>
			<div class="wssd__kicker">SAUNA KOD KUĆE</div>
			<h2 class="wssd__h2">Bolovi, napetost, stres – <em>a nemate mjesta za saunu?</em></h2>
			<p class="wssd__p">Uz NORIKS infracrvenu sauna deku uživate u ugodnoj infracrvenoj toplini udobno kod kuće – u kompaktnoj deki koju je lako održavati.</p>
			<ul class="wssd__lst">
				<li><span class="wssd__li"><?php echo $sd_svg( $sd_ik['bol'], 20 ); ?></span><div><strong>Ublažite bolove i upalu mišića</strong> dubinskom infracrvenom toplinom.</div></li>
				<li><span class="wssd__li"><?php echo $sd_svg( $sd_ik['mjesec'], 20 ); ?></span><div><strong>Duboko se opustite i smanjite stres</strong> – za mirne večeri i miran san.</div></li>
				<li><span class="wssd__li"><?php echo $sd_svg( $sd_ik['oporavak'], 20 ); ?></span><div><strong>Brži oporavak</strong> nakon sporta ili fizičkog napora.</div></li>
				<li><span class="wssd__li"><?php echo $sd_svg( $sd_ik['kap'], 20 ); ?></span><div><strong>Znojite se kao u pravoj sauni</strong> – a glava vam ostaje vani.</div></li>
				<li><span class="wssd__li"><?php echo $sd_svg( $sd_ik['dom'], 20 ); ?></span><div><strong>Luksuzni spa kod kuće</strong> – samo se uvucite i opustite.</div></li>
			</ul>
		</div>
	</div>
	<div class="wssd__v">
		<div class="wssd__ugc">
			<div class="wssd__ugcv"><video autoplay muted loop playsinline webkit-playsinline preload="metadata" poster="<?php echo esc_url( $sd_u . 'noriks-saunadecke-kupkinja.jpg' ); ?>" aria-label="Kupkinja pokazuje kako koristi NORIKS infracrvenu sauna deku kod kuće"><source src="<?php echo esc_url( $sd_u . 'noriks-saunadecke-kupkinja.mp4' ); ?>" type="video/mp4"></video></div>
			<div class="wssd__ugct">
				<div class="wssd__kicker">ISKUSTVO KUPKINJE</div>
				<p class="wssd__q">„Prije sam stotine eura trošila na spa i masaže. Sad ublažavam bolove i napetost udobno od kuće.“</p>
				<p class="wssd__p">Samo je raširite, uvucite se i namjestite temperaturu – infracrvena toplina prodire duboko u tkivo, ublažava bolne zglobove i opušta napete mišiće.</p>
				<p class="wssd__z">Nakon samo 30 minuta – lakše i pokretljivije.</p>
			</div>
		</div>
	</div>
</section>

<!-- 2. Spa kod kuce (video) -->
<section class="wssd__s">
	<div class="wssd__v wssd__dva wssd__dva--rev">
		<div class="wssd__media wssd__media--169"><video autoplay muted loop playsinline webkit-playsinline preload="metadata" poster="<?php echo esc_url( $sd_u . 'noriks-saunadecke-spa.jpg' ); ?>" aria-label="Žena i muškarac se opuštaju u NORIKS infracrvenoj sauna deki u krevetu i na kauču"><source src="<?php echo esc_url( $sd_u . 'noriks-saunadecke-spa.mp4' ); ?>" type="video/mp4"></video></div>
		<div>
			<div class="wssd__kicker">SPA KOD KUĆE</div>
			<h2 class="wssd__h2">Kao u spa centru – ali u privatnosti <em>vašeg doma</em></h2>
			<p class="wssd__p">Ugodna toplina NORIKS infracrvene sauna deke njeguje tijelo, um i dušu – da se osjećate potpuno dobro.</p>
			<p class="wssd__p">Bez rezervacije termina i bez odlaska od kuće: raširite deku na krevet ili kauč, uvucite se i prepustite se toplini.</p>
			<p class="wssd__z">Vaš privatni spa – kad god poželite.</p>
		</div>
	</div>
</section>

<!-- 3. Primerjava: sauna deka vs sauna kabina -->
<section class="wssd__s wssd__s--bg">
	<div class="wssd__v">
		<div class="wssd__kicker wssd__c">USPOREDBA</div>
		<h2 class="wssd__h2 wssd__c">Zašto je NORIKS sauna deka <em>bolji izbor</em></h2>
		<div class="wssd__cmp">
			<table>
				<thead><tr>
					<th class="wssd__cmp-n"><img src="<?php echo esc_url( $sd_u . 'noriks-saunadecke-deka-cista.webp' ); ?>" alt="NORIKS infracrvena sauna deka" loading="eager" decoding="async"><span>NORIKS sauna deka</span></th>
					<th><img src="<?php echo esc_url( $sd_u . 'noriks-saunadecke-kabina.webp' ); ?>" alt="Klasična drvena sauna kabina" loading="eager" decoding="async"><span>Sauna kabina</span></th>
				</tr></thead>
				<tbody>
					<?php
					foreach ( array(
						array( 'Vrhunska kvaliteta po poštenoj cijeni', 'Cijene počinju od 1.500 €' ),
						array( 'Kompaktna i prenosiva', 'Zahtijeva puno prostora' ),
						array( 'Bez instalacije', 'Skupa instalacija' ),
						array( 'Legnete i opustite se', 'Neudobna drvena klupa' ),
						array( 'Vodootporna i laka za čišćenje', 'Plodno tlo za bakterije i gljivice' ),
					) as $r ) :
						?>
						<tr><td class="wssd__cmp-n"><span class="wssd__da"><?php echo $sd_svg( '<path d="M5 12l5 5 9-10"/>', 14 ); ?></span><?php echo esc_html( $r[0] ); ?></td><td><span class="wssd__ne"><?php echo $sd_svg( '<path d="M7 7l10 10M17 7L7 17"/>', 12 ); ?></span><?php echo esc_html( $r[1] ); ?></td></tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
		<p class="wssd__z wssd__zc">Sauna koja stane u ormar – bez gradnje i bez kompromisa.</p>
	</div>
</section>

<!-- 4. 6 prednosti -->
<section class="wssd__s">
	<div class="wssd__v">
		<div class="wssd__kicker wssd__c">ZA TIJELO I UM</div>
		<h2 class="wssd__h2 wssd__c">Kako uz NORIKS sauna deku <em>izvući najbolje iz sebe</em></h2>
		<div class="wssd__g6">
			<?php
			foreach ( array(
				array( 'opustanje', 'Za opuštanje', 'Stres se pretvara u euforiju i oslobađaju se endorfini dok se zagrijavate u deki. Doživite duboko opuštanje i izađite osnaženi i puni energije.' ),
				array( 'oporavak', 'Za oporavak', 'Skratite vrijeme oporavka nakon treninga i ubrzajte proces regeneracije. Infracrvena sauna deka znanstveno dokazano potiče oporavak – bilo da ste profesionalni sportaš ili se samo želite dovesti u formu.' ),
				array( 'bol', 'Za ublažavanje bolova', 'Smanjite svakodnevne bolove i kronične tegobe poput artritisa i fibromialgije snagom infracrvene topline. Zrake pokreću prirodan proces oporavka u tijelu koji potiče cirkulaciju i obnovu stanica.' ),
				array( 'kalorije', 'Za potrošnju kalorija', 'Potrošite do 600 kalorija u 45 minuta dok udobno ležite u krevetu. Infracrveno zračenje pokreće metabolizam i potiče znojenje kada nemate vremena za teretanu.' ),
				array( 'san', 'Za bolji san', 'Uložite u dobar san! Najbolje se osjećamo kad smo naspavani, no nakon stresnog dana teško se opustiti. Infracrvene zrake smiruju tijelo i potiču hormone opuštanja – spavate kao beba.' ),
				array( 'detoks', 'Za detoksikaciju', 'Umor i rastresenost mogu biti znak da se u tijelu nakupilo previše toksina. Već 45 minuta u sauni omogućuje tijelu da se očisti prirodnim znojenjem.' ),
			) as $b ) :
				?>
				<div class="wssd__b"><span class="wssd__bi"><img src="<?php echo esc_url( $sd_u . 'noriks-saunadecke-' . $b[0] . '-ik.webp' ); ?>" alt="" loading="eager" decoding="async"></span><strong><?php echo esc_html( $b[1] ); ?></strong><p><?php echo esc_html( $b[2] ); ?></p></div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- 5. Sadrzaj paketa -->
<section class="wssd__s wssd__s--bg">
	<div class="wssd__v">
		<div class="wssd__kicker wssd__c">U PAKETU</div>
		<h2 class="wssd__h2 wssd__c">Što dobivate uz <em>NORIKS sauna deku?</em></h2>
		<div class="wssd__g3 wssd__kar">
			<div class="wssd__k"><div class="wssd__km"><img src="<?php echo esc_url( $sd_u . 'noriks-saunadecke-deka-cista.webp' ); ?>" alt="Složena NORIKS infracrvena sauna deka" loading="eager" decoding="async"></div><div class="wssd__kt"><strong>Sauna deka</strong><p>Infracrvena deka od kvalitetne PU kože, vodootporna i laka za čišćenje.</p></div></div>
			<div class="wssd__k"><div class="wssd__km"><img src="<?php echo esc_url( $sd_u . 'noriks-saunadecke-upravljac.webp' ); ?>" alt="Upravljač NORIKS sauna deke s razinom i vremenom" loading="eager" decoding="async"></div><div class="wssd__kt"><strong>Upravljač</strong><p>6 razina topline i tajmer do 60 minuta – sve jednim dodirom.</p></div></div>
			<div class="wssd__k"><div class="wssd__km"><img src="<?php echo esc_url( $sd_u . 'noriks-saunadecke-torba-cela.webp' ); ?>" alt="Torba za nošenje NORIKS sauna deke" loading="eager" decoding="async"></div><div class="wssd__kt"><strong>Torba za nošenje</strong><p>Za spremanje kod kuće i za put – deka uvijek ide s vama.</p></div></div>
		</div>
	</div>
</section>

<!-- 6a. Jedna deka, puno prednosti: prenosna -->
<section class="wssd__s">
	<div class="wssd__v wssd__dva">
		<div class="wssd__media wssd__media--kv"><img src="<?php echo esc_url( $sd_u . 'noriks-saunadecke-prijenosna.webp' ); ?>" alt="Žena nosi NORIKS sauna deku u torbi" loading="eager" decoding="async"></div>
		<div>
			<div class="wssd__kicker">JEDNA DEKA, PUNO PREDNOSTI</div>
			<h2 class="wssd__h2">Vaš spa doživljaj – <em>u svakom trenutku</em></h2>
			<p class="wssd__p">Infracrvena deka je lagana i prenosiva, pa je možete koristiti bilo gdje u domu – od kauča do kreveta.</p>
			<p class="wssd__p">Zahvaljujući praktičnoj torbi za nošenje možete je ponijeti čak i na godišnji odmor. Samo je raširite, uvucite se i uživajte.</p>
			<p class="wssd__z">Sauna koja stane u torbu.</p>
		</div>
	</div>
</section>

<!-- 6b. Od napetosti do opustanja -->
<section class="wssd__s wssd__s--bg">
	<div class="wssd__v wssd__dva wssd__dva--rev">
		<div class="wssd__media wssd__media--kv"><img src="<?php echo esc_url( $sd_u . 'noriks-saunadecke-opustanje.webp' ); ?>" alt="Žena se opušta u crnoj NORIKS sauna deki u krevetu" loading="eager" decoding="async"></div>
		<div>
			<div class="wssd__kicker">OPUŠTANJE</div>
			<h2 class="wssd__h2">Od napetosti <em>do opuštenosti</em></h2>
			<p class="wssd__p">Sauna deka obavija tijelo dalekom infracrvenom toplinom i potiče prirodno znojenje. Kao nakon intenzivnog treninga, tijelo oslobađa endorfine.</p>
			<p class="wssd__p">Osjećate se opušteno i ispunjeno u isto vrijeme – bez odlaska u wellness i bez gužve.</p>
			<p class="wssd__z">30 minuta samo za vas.</p>
		</div>
	</div>
</section>

<!-- 6c. Sjaj -->
<section class="wssd__s">
	<div class="wssd__v wssd__dva">
		<div class="wssd__media wssd__media--kv"><img src="<?php echo esc_url( $sd_u . 'noriks-saunadecke-sjaj.webp' ); ?>" alt="Nasmijana žena u kuhinji nakon saune" loading="eager" decoding="async"></div>
		<div>
			<div class="wssd__kicker">SVJEŽINA</div>
			<h2 class="wssd__h2">Blistajte kao <em>nakon dana u spa centru</em></h2>
			<p class="wssd__p">Uživajte u osjećaju blistave kože – kao da ste u jednom danu imali i wellness i trening.</p>
			<p class="wssd__p">Nakon samo 30 minuta u NORIKS sauna deki osjećate se puni energije, osvježeni i spremni za dan.</p>
			<p class="wssd__z">Wellness i trening u jednom.</p>
		</div>
	</div>
</section>

<!-- 7. Infracrvena toplina -->
<section class="wssd__s wssd__s--bg">
	<div class="wssd__v wssd__dva wssd__dva--rev">
		<div class="wssd__media wssd__media--lez"><video autoplay muted loop playsinline webkit-playsinline preload="metadata" poster="<?php echo esc_url( $sd_u . 'noriks-saunadecke-toplina.jpg' ); ?>" aria-label="Prikaz infracrvene topline u mišićima leđa i ramena"><source src="<?php echo esc_url( $sd_u . 'noriks-saunadecke-toplina.mp4' ); ?>" type="video/mp4"></video></div>
		<div>
			<div class="wssd__kicker">INFRACRVENA TOPLINA</div>
			<h2 class="wssd__h2">Bez razloga za sumnju – <em>infracrvena toplina djeluje</em></h2>
			<p class="wssd__p">Infracrvena toplina nije samo trend – to je dokazano wellness rješenje s prednostima za tijelo i um.</p>
			<p class="wssd__p">Godinama vodeći spa i terapijski centri koriste infracrvene saune za brži oporavak, smanjenje stresa i opuštanje. NORIKS deka koristi daleke infracrvene zrake valne duljine 8–14 µm koje tijelo zagrijavaju iznutra – zato se znojite jače nego u običnoj sauni, a pri nižoj temperaturi.</p>
			<p class="wssd__z">Toplina koja ide dublje.</p>
		</div>
	</div>
</section>

<section class="wssd__s npg-s"><?php $npg = array( 'izdelek' => 'NORIKS infracrvenu sauna deku', 'barva' => '#2f6b55' ); include __DIR__ . '/noriks-pogoji.php'; ?></section>

</div>
<style>
.wssd{color:#16221d;font-family:inherit}
.wssd__s{padding:72px 0;background:#fff}.wssd__s.wssd__s--bg{background:#eef4f1}
.wssd__v{width:100%;max-width:1240px;margin:0 auto;padding:0 24px;box-sizing:border-box}
.wssd__c{text-align:center}
.wssd__kicker{display:inline-flex;align-items:center;gap:10px;font-size:13px;letter-spacing:1.4px;text-transform:uppercase;color:#2f6b55;margin:0 0 10px;font-weight:800}
.wssd__kicker::before{content:"";width:26px;height:2px;background:#2f6b55;border-radius:2px}
.wssd__kicker.wssd__c{display:flex;justify-content:center}
.wssd__h2{font-size:clamp(26px,3vw,36px);font-weight:800;line-height:1.2;margin:0 0 16px;color:#111a16}.wssd__h2 em{font-style:italic;color:#2f6b55}
.wssd__p{font-size:16px;line-height:1.65;color:#3f4b46;margin:0 0 14px}
.wssd__z{font-weight:800;font-size:17px;color:#111a16;margin:16px 0 0;padding-left:14px;border-left:3px solid #2f6b55}
.wssd__dva{display:grid;grid-template-columns:1fr 1fr;gap:56px;align-items:center}.wssd__dva>div{min-width:0}
.wssd__dva--rev>.wssd__media{order:2}
.wssd__media{border-radius:18px;overflow:hidden;box-shadow:0 14px 36px rgba(30,70,55,.14);aspect-ratio:4/5;background:#dfe9e4}
.wssd__media--kv{aspect-ratio:1/1}.wssd__media--lez{aspect-ratio:7/5;background:#000}
.wssd__media img,.wssd__media video{width:100%;height:100%;object-fit:cover;display:block}
.wssd__lst{list-style:none;margin:8px 0 0;padding:0;display:flex;flex-direction:column;gap:12px}
.wssd__lst li{display:flex;gap:14px;align-items:center;background:#fff;border-radius:14px;padding:12px 16px;box-shadow:0 4px 14px rgba(30,70,55,.07);font-size:15.5px;line-height:1.45;color:#3f4b46}
.wssd__lst strong{color:#111a16}
.wssd__li{flex:0 0 42px;width:42px;height:42px;border-radius:50%;background:#dfe9e4;border:1.5px solid #2f6b55;color:#2f6b55;display:inline-flex;align-items:center;justify-content:center;box-sizing:border-box}
.wssd__g3{display:grid;grid-template-columns:repeat(3,1fr);gap:24px;margin-top:26px;align-items:stretch}
.wssd__k{background:#fff;border-radius:18px;overflow:hidden;box-shadow:0 8px 24px rgba(30,70,55,.10);display:flex;flex-direction:column;transition:transform .2s}
.wssd__k:hover{transform:translateY(-3px)}
.wssd__km{aspect-ratio:4/5;background:#fff}.wssd__km img{width:100%;height:100%;object-fit:contain;display:block}
.wssd__kt{padding:20px 24px 24px;text-align:center}
.wssd__kt strong{display:block;font-size:18px;color:#111a16;margin-bottom:6px}
.wssd__kt p{margin:0;font-size:15px;line-height:1.5;color:#4a5751}
.wssd__media--169{aspect-ratio:16/9;background:#000}
.wssd__ugc{display:grid;grid-template-columns:300px minmax(0,1fr);gap:48px;align-items:center;margin-top:48px;background:#fff;border-radius:18px;padding:28px;box-shadow:0 8px 24px rgba(30,70,55,.10)}
.wssd__ugcv{border-radius:14px;overflow:hidden;aspect-ratio:9/16;background:#000}.wssd__ugcv video{width:100%;height:100%;object-fit:cover;display:block}
.wssd__q{font-size:clamp(20px,2.2vw,26px);font-weight:800;font-style:italic;line-height:1.35;color:#111a16;margin:0 0 16px}
.wssd__zc{display:table;margin:26px auto 0}
.wssd__cmp{margin-top:28px;background:#fff;border-radius:18px;box-shadow:0 8px 24px rgba(30,70,55,.10);overflow:hidden}
.wssd__cmp table{width:100%;border-collapse:collapse;table-layout:fixed;margin:0}
.wssd__cmp th,.wssd__cmp td{padding:16px 22px;text-align:left;border:0;border-bottom:1px solid #e6eeea;font-size:16px;line-height:1.4;color:#3f4b46;vertical-align:middle;background:transparent}
.wssd__cmp tr:last-child td{border-bottom:0}
.wssd__cmp th{text-align:center;padding:22px 16px 16px;font-size:17px;font-weight:800;color:#111a16}
.wssd__cmp th img{display:block;width:100%;max-width:170px;height:150px;object-fit:contain;margin:0 auto 10px}
.wssd__cmp .wssd__cmp-n{background:#f5f9f7;color:#111a16;font-weight:700}
.wssd__cmp th.wssd__cmp-n{color:#2f6b55}
.wssd__cmp td{display:table-cell}
.wssd__da,.wssd__ne{display:inline-flex;width:24px;height:24px;border-radius:50%;align-items:center;justify-content:center;margin-right:12px;vertical-align:middle;flex:0 0 24px}
.wssd__da{background:#2f6b55;color:#fff}.wssd__ne{background:#f6e3e1;color:#b6453a}
.wssd__g6{display:grid;grid-template-columns:repeat(3,1fr);gap:24px;margin-top:28px}
.wssd__b{background:#fff;border-radius:18px;padding:28px 26px;box-shadow:0 8px 24px rgba(30,70,55,.10);text-align:center;transition:transform .2s,box-shadow .2s}
.wssd__b:hover{transform:translateY(-3px);box-shadow:0 14px 30px rgba(30,70,55,.15)}
.wssd__bi{display:inline-flex;width:76px;height:76px;border-radius:50%;background:#eef4f1;align-items:center;justify-content:center;margin-bottom:12px}
.wssd__bi img{width:54px;height:54px;object-fit:contain;display:block}
.wssd__b strong{display:block;font-size:18px;color:#111a16;margin-bottom:8px}
.wssd__b p{margin:0;font-size:15px;line-height:1.55;color:#4a5751}
@media (max-width:860px){
.wssd__g6{grid-template-columns:1fr 1fr;gap:14px}
.wssd__b{padding:22px 16px}
.wssd__cmp th,.wssd__cmp td{padding:12px 12px;font-size:14px}
.wssd__cmp th img{height:100px}
.wssd__da,.wssd__ne{margin-right:8px;width:20px;height:20px}
.wssd__s{padding:48px 0}
.wssd__dva{grid-template-columns:minmax(0,1fr);gap:26px}.wssd__dva--rev>.wssd__media{order:0}
.wssd__g3.wssd__kar{display:flex;overflow-x:auto;scroll-snap-type:x mandatory;gap:16px;padding:4px 16px 36px;margin:26px -16px -32px;scroll-padding-left:16px;background:transparent;scrollbar-width:none;-webkit-overflow-scrolling:touch}
.wssd__g3.wssd__kar::-webkit-scrollbar{display:none}
.wssd__ugc{grid-template-columns:minmax(0,1fr);gap:22px;padding:18px;margin-top:32px}.wssd__ugcv{max-width:320px;width:100%;margin:0 auto}
.wssd__kar>.wssd__k{flex:0 0 80%;scroll-snap-align:start}
}
@media (max-width:767px){.wssd__v{padding:0 16px}}
@media (max-width:600px){.wssd__h2{font-size:25px}.wssd__g6{grid-template-columns:1fr}}
</style>
