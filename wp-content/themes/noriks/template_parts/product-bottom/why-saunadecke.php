<?php
/**
 * NORIKS infracrvena sauna deka (orto-saunadecke) - prijenosna infracrvena sauna za kucu, crna ili ljubicasta - why sekcije po natancni strukturi originala.
 *
 * STRUKTURA ORIGINALA:
   0. galerija (6 slik) + izbira barve (crna / vijolicna) + paketi z vlozki + "Was sie so besonders macht" - pri nas galerija + kartice ponud, posebnosti v opisu
   1. uvod v buyboxu: "Schmerzen, Verspannungen, Stress - aber kein Platz fur eine eigene Sauna?" + 5 prednosti s kljukicami + 4 kratki videi - pri nas slika levo (vijolicna deka), besedilo + 5 prednosti z ikonami desno; videi izpusceni (vzgani nemski podnapisi in tuja znamka na deki v vseh kadrih)
   2. "Deshalb entscheiden sich Athleten & Gesundheits-Experten" - 6 priporocil resnicnih oseb z imeni in fotografijami - IZPUSCENO (resnicne osebe priporocajo tujo znamko, ne NORIKS)
   3. "Was ist im Lieferumfang enthalten?" - 3 kartice s sliko (deka / upravljalnik / torba) - pri nas 3 kartice s sliko v vrsti (mobil: karusel scroll-snap, kot karusel originala na mobilcu)
   4. "Eine Decke, viele Vorteile" - 3 bloki slika + besedilo (prenosna / od napetosti do sprostitve / sijaj kot po spa dnevu) - pri nas 3 bloki cik-cak
   5. "Kein Grund fur Zweifel. Infrarot ist wissenschaftlich erwiesen." - animacija toplote v misicah + besedilo - pri nas video (animacija) levo, besedilo desno
   6. mnenja kupcev (widget) - pri nas mnenja v reviews.php
   7. sorodni izdelki - izpusceno
   8. FAQ (12 vprasanj: garancija, mere, uporaba ...) - pri nas FAQ_HR_saunadecke.php; 2-letna garancija izpuscena
   Izpusceno: Black Friday odstevalnik in darilo, Klarna obroki, ocena in stevilo mnenj originala, "Nr. 1 v Nemciji / 70.000+" (slika iz galerije), tuja znamka.
 * SLIKE: /img/saunadecke/noriks-saunadecke-02-ljubicasta.webp, /img/saunadecke/noriks-saunadecke-deka.webp, /img/saunadecke/noriks-saunadecke-upravljac.webp, /img/saunadecke/noriks-saunadecke-torba.webp, /img/saunadecke/noriks-saunadecke-prijenosna.webp, /img/saunadecke/noriks-saunadecke-opustanje.webp, /img/saunadecke/noriks-saunadecke-sjaj.webp
 * VIDEO: /img/saunadecke/noriks-saunadecke-toplina.mp4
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
</section>

<!-- 3. Sadrzaj paketa -->
<section class="wssd__s">
	<div class="wssd__v">
		<div class="wssd__kicker wssd__c">U PAKETU</div>
		<h2 class="wssd__h2 wssd__c">Što dobivate uz <em>NORIKS sauna deku?</em></h2>
		<div class="wssd__g3 wssd__kar">
			<div class="wssd__k"><div class="wssd__km"><img src="<?php echo esc_url( $sd_u . 'noriks-saunadecke-deka.webp' ); ?>" alt="Složena NORIKS infracrvena sauna deka" loading="eager" decoding="async"></div><div class="wssd__kt"><strong>Sauna deka</strong><p>Infracrvena deka od kvalitetne PU kože, vodootporna i laka za čišćenje.</p></div></div>
			<div class="wssd__k"><div class="wssd__km"><img src="<?php echo esc_url( $sd_u . 'noriks-saunadecke-upravljac.webp' ); ?>" alt="Upravljač NORIKS sauna deke s razinom i vremenom" loading="eager" decoding="async"></div><div class="wssd__kt"><strong>Upravljač</strong><p>6 razina topline i tajmer do 60 minuta – sve jednim dodirom.</p></div></div>
			<div class="wssd__k"><div class="wssd__km"><img src="<?php echo esc_url( $sd_u . 'noriks-saunadecke-torba.webp' ); ?>" alt="Torba za nošenje NORIKS sauna deke" loading="eager" decoding="async"></div><div class="wssd__kt"><strong>Torba za nošenje</strong><p>Za spremanje kod kuće i za put – deka uvijek ide s vama.</p></div></div>
		</div>
	</div>
</section>

<!-- 4a. Prenosna -->
<section class="wssd__s wssd__s--bg">
	<div class="wssd__v">
		<div class="wssd__kicker wssd__c">JEDNA DEKA, PUNO PREDNOSTI</div>
		<div class="wssd__dva wssd__dva--rev">
			<div class="wssd__media wssd__media--kv"><img src="<?php echo esc_url( $sd_u . 'noriks-saunadecke-prijenosna.webp' ); ?>" alt="Žena nosi NORIKS sauna deku u torbi" loading="eager" decoding="async"></div>
			<div>
				<h2 class="wssd__h2">Vaš spa doživljaj – <em>u svakom trenutku</em></h2>
				<p class="wssd__p">Infracrvena deka je lagana i prenosiva, pa je možete koristiti bilo gdje u domu – od kauča do kreveta ili prostirke za jogu.</p>
				<p class="wssd__p">Zahvaljujući praktičnoj torbi za nošenje možete je ponijeti čak i na godišnji odmor. Samo je raširite, uvucite se i uživajte.</p>
				<p class="wssd__z">Sauna koja stane u torbu.</p>
			</div>
		</div>
	</div>
</section>

<!-- 4b. Od napetosti do opustanja -->
<section class="wssd__s">
	<div class="wssd__v wssd__dva">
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

<!-- 4c. Sjaj -->
<section class="wssd__s wssd__s--bg">
	<div class="wssd__v wssd__dva wssd__dva--rev">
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

<!-- 5. Infracrvena toplina -->
<section class="wssd__s">
	<div class="wssd__v wssd__dva">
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

<section class="wssd__s wssd__s--bg npg-s"><?php $npg = array( 'izdelek' => 'NORIKS infracrvenu sauna deku', 'barva' => '#2f6b55' ); include __DIR__ . '/noriks-pogoji.php'; ?></section>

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
@media (max-width:860px){
.wssd__s{padding:48px 0}
.wssd__dva{grid-template-columns:minmax(0,1fr);gap:26px}.wssd__dva--rev>.wssd__media{order:0}
.wssd__g3.wssd__kar{display:flex;overflow-x:auto;scroll-snap-type:x mandatory;gap:16px;padding:4px 2px 14px;-webkit-overflow-scrolling:touch}
.wssd__kar>.wssd__k{flex:0 0 80%;scroll-snap-align:start}
}
@media (max-width:767px){.wssd__v{padding:0 16px}}
@media (max-width:600px){.wssd__h2{font-size:25px}}
</style>
