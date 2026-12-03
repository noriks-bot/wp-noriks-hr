<?php
/**
 * NORIKS stitnik protiv hrkanja (orto-universal) - tanki stitnik za usta s prilagodljivim prianjanjem, univerzalna velicina - why sekcije po natancni strukturi originala.
 *
 * STRUKTURA ORIGINALA:
   0. odstevalnik Cyber Monday + galerija/karusel 5 izrisov + kupi gumb (na dnu strani) - pri nas galerija + kartice ponud; odstevalnik izpuscen
   1. uvod "For him. For her. Quiet. Starting tonight." - izris stitnika + "Two people sleep better" + "Tried everything?" 4 kartice (jastuki / trakovi za nos / traka za usta / CPAP) - pri nas slika levo, besedilo desno, pod tem 4 kartice z ikonami v vrsti
   2. "How it works" - 3 ostevilceni koraki + izris (crno ozadje) - pri nas slika desno, 3 koraki v krogcih levo
   3. "Fits you. Exactly." - 4 lastnosti (Adaptive Fit / bez kuhanja / bez stomatologa / svaki polozaj), brez slike - pri nas izris (pogled na zglob) levo + 4 kartice z ikonami
   4. "So thin, you forget it's there" - izris + 2,3 mm + "What changes" casovnica (1. noc / 3. noc / 1. tjedan / 30. dan) - pri nas slika desno, stevilka + casovnica v 4 korakih
   5. 4 video mnenja v vrsti - pri nas 4 video mnenja v vrsti v istem vrstnem redu (mobil karusel); v 1. videu vzgani angleski podnapisi zamenjani s hrvaskimi, napis tuje znamke na skatli prekrit z NORIKS; v 2. videu kadri 28,0-31,0 s (nagnjena tuja skatla) izrezani. David 2.12.2026: HR podnapisi na VSEH 4 videih (2., 3., 4. po prepisu govora); napis na skatli (1. in 3. video) na mestu izvirnega napisa: NORIKS + STITNIK PROTIV HRKANJA, poravnano z nagibom in velikostjo skatle
   6. FAQ (8 vprasanj) - pri nas FAQ_HR_universal.php
   7. "Sleep on it. 60 nights." jamstvo - pri nas NORIKS pogoji (30 dana)
   Izpusceno: 60-nocno jamstvo, "Made in the UK", stevilo mnenj originala (26.000+), tuja znamka.
 * SLIKE: /img/universal/noriks-universal-01-izris.webp, /img/universal/noriks-universal-02-sprijeda.webp, /img/universal/noriks-universal-03-bok.webp, /img/universal/noriks-universal-04-zglob.webp
 * VIDEO: /img/universal/noriks-universal-video-4d.mp4, /img/universal/noriks-universal-video-1e.mp4, /img/universal/noriks-universal-video-2e.mp4, /img/universal/noriks-universal-video-3b.mp4
 * BARVA ORIGINALA: #0b3aa5 (modra - poudarki, gumbi in embalaza na originalu); svetel ton za --bg #eef2fb, akcent #0b3aa5
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$un_u  = get_template_directory_uri() . '/img/universal/';
$un_ik = array(
	'jastuk' => '<rect x="3" y="7" width="18" height="10" rx="5"/><path d="M7 12h10"/>',
	'nos'    => '<path d="M12 4c-1 4-3 7-3 10a3 3 0 0 0 6 0c0-3-2-6-3-10z"/><path d="M5 18h14"/>',
	'traka'  => '<rect x="4" y="9" width="16" height="6" rx="2"/><path d="M8 9v6M16 9v6"/>',
	'maska'  => '<path d="M5 10c0-3 3-6 7-6s7 3 7 6c0 5-3 10-7 10s-7-5-7-10z"/><path d="M12 20v2"/>',
	'ruka'   => '<path d="M12 21c-4.5-2.5-8-6-8-10a4 4 0 0 1 8-1 4 4 0 0 1 8 1c0 4-3.5 7.5-8 10z"/>',
	'vatra'  => '<path d="M12 3c2 3 5 5 5 9a5 5 0 0 1-10 0c0-2 1-3 2-4 0 2 1 3 2 3 0-3-1-5 1-8z"/>',
	'zub'    => '<path d="M7 4c-2 0-3 2-3 4 0 3 1 5 2 8 .5 2 1 4 2 4s1.5-3 2-5h4c.5 2 1 5 2 5s1.5-2 2-4c1-3 2-5 2-8 0-2-1-4-3-4-2 0-3 1-5 1S9 4 7 4z"/>',
	'krevet' => '<path d="M3 18V7"/><path d="M3 14h18v4"/><path d="M21 14v-2a3 3 0 0 0-3-3h-7v5"/><circle cx="7" cy="11" r="2"/>',
	'ne'     => '<path d="M7 7l10 10M17 7L7 17"/>',
);
$un_svg = function ( $d, $s = 24 ) {
	return '<svg viewBox="0 0 24 24" width="' . (int) $s . '" height="' . (int) $s . '" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $d . '</svg>';
};
?>
<div class="wsun">

<!-- 1. Uvod + "Probali ste sve?" -->
<section class="wsun__s wsun__s--bg">
	<div class="wsun__v">
		<div class="wsun__dva">
			<div class="wsun__media wsun__media--kv"><img src="<?php echo esc_url( $un_u . 'noriks-universal-01-izris.webp' ); ?>" alt="NORIKS štitnik protiv hrkanja, pogled sa strane" loading="eager" decoding="async"></div>
			<div>
				<div class="wsun__kicker">ZA NJEGA. ZA NJU.</div>
				<h2 class="wsun__h2">Tišina. <em>Već od večeras.</em></h2>
				<p class="wsun__p">NORIKS štitnik protiv hrkanja zaustavlja hrkanje od prve noći. Mali, tanki štitnik nosite u ustima dok spavate – lagano drži donju čeljust naprijed, da zrak slobodno prolazi.</p>
				<p class="wsun__p">Hrkanje ne muči samo onoga tko hrče. Muči i osobu do njega, koja se budi, okreće i seli na kauč. Kad prestane hrkanje, <strong>dvoje ljudi spava bolje</strong>.</p>
				<p class="wsun__p">Bez aparata, bez kabela, bez maske. Samo jedna mala stvar koja stane u dlan.</p>
				<p class="wsun__z">Jedna tiha noć. Za oboje.</p>
			</div>
		</div>
		<h3 class="wsun__h3 wsun__c">Probali ste sve?</h3>
		<div class="wsun__g4">
			<div class="wsun__k"><span class="wsun__ki"><?php echo $un_svg( $un_ik['jastuk'], 22 ); ?></span><strong>Jastuci</strong><p>Okrenete se u snu – i hrkanje se vrati.</p><span class="wsun__nok"><?php echo $un_svg( $un_ik['ne'], 11 ); ?></span></div>
			<div class="wsun__k"><span class="wsun__ki"><?php echo $un_svg( $un_ik['nos'], 22 ); ?></span><strong>Trake za nos</strong><p>Djeluju na pogrešnom mjestu.</p><span class="wsun__nok"><?php echo $un_svg( $un_ik['ne'], 11 ); ?></span></div>
			<div class="wsun__k"><span class="wsun__ki"><?php echo $un_svg( $un_ik['traka'], 22 ); ?></span><strong>Traka za usta</strong><p>Grlo i dalje vibrira.</p><span class="wsun__nok"><?php echo $un_svg( $un_ik['ne'], 11 ); ?></span></div>
			<div class="wsun__k"><span class="wsun__ki"><?php echo $un_svg( $un_ik['maska'], 22 ); ?></span><strong>CPAP aparat</strong><p>Glasna maska na licu cijelu noć.</p><span class="wsun__nok"><?php echo $un_svg( $un_ik['ne'], 11 ); ?></span></div>
		</div>
	</div>
</section>

<!-- 2. Kako djeluje -->
<section class="wsun__s">
	<div class="wsun__v wsun__dva wsun__dva--rev">
		<div class="wsun__media wsun__media--kv"><img src="<?php echo esc_url( $un_u . 'noriks-universal-02-sprijeda.webp' ); ?>" alt="NORIKS štitnik protiv hrkanja, pogled sprijeda" loading="eager" decoding="async"></div>
		<div>
			<div class="wsun__kicker">KAKO DJELUJE</div>
			<h2 class="wsun__h2">Jedan mali pomak. <em>Otvoreni dišni put.</em></h2>
			<p class="wsun__p">Kad zaspite, mišići se opuste, a donja čeljust lagano sklizne unatrag. Prostor u grlu se suzi, zrak prolazi teže – i tkivo počne vibrirati. To je hrkanje.</p>
			<ol class="wsun__kor">
				<li><span>1</span><div><strong>Čeljust u snu klizi unatrag</strong><p>Opušteni mišići povuku donju čeljust i jezik prema grlu.</p></div></li>
				<li><span>2</span><div><strong>NORIKS štitnik je drži naprijed</strong><p>Tanki štitnik nježno zadržava čeljust u prirodnom, malo isturenom položaju.</p></div></li>
				<li><span>3</span><div><strong>Zrak prolazi. Hrkanje prestaje.</strong><p>Dišni put ostaje otvoren, zrak struji slobodno – i u sobi je tiho.</p></div></li>
			</ol>
		</div>
	</div>
</section>

<!-- 3. Prilagodi se vama -->
<section class="wsun__s wsun__s--bg">
	<div class="wsun__v wsun__dva">
		<div class="wsun__media wsun__media--kv"><img src="<?php echo esc_url( $un_u . 'noriks-universal-04-zglob.webp' ); ?>" alt="NORIKS štitnik protiv hrkanja, pogled na zglob" loading="eager" decoding="async"></div>
		<div>
			<div class="wsun__kicker">PRIANJA TOČNO</div>
			<h2 class="wsun__h2">Pristaje vama. <em>Točno.</em></h2>
			<p class="wsun__p">Štitnik omekša na toplini vaših usta i oblikuje se prema vašem zagrizu. Jedna veličina za sve – bez mjerenja, bez kalupa i bez odlaska stomatologu.</p>
			<div class="wsun__k4">
				<div class="wsun__k"><span class="wsun__ki"><?php echo $un_svg( $un_ik['ruka'], 22 ); ?></span><strong>Prilagodljivo prianjanje</strong><p>Oblikuje se prema zagrizu za otprilike minutu.</p></div>
				<div class="wsun__k"><span class="wsun__ki"><?php echo $un_svg( $un_ik['vatra'], 22 ); ?></span><strong>Bez kuhanja</strong><p>Spreman za upotrebu čim ga izvadite iz kutijice.</p></div>
				<div class="wsun__k"><span class="wsun__ki"><?php echo $un_svg( $un_ik['zub'], 22 ); ?></span><strong>Bez stomatologa</strong><p>Pristaje i manjim ustima i neravnim zubima.</p></div>
				<div class="wsun__k"><span class="wsun__ki"><?php echo $un_svg( $un_ik['krevet'], 22 ); ?></span><strong>Bilo koji položaj</strong><p>Na leđima, na boku ili na trbuhu.</p></div>
			</div>
		</div>
	</div>
</section>

<!-- 4. Tanak + casovnica -->
<section class="wsun__s">
	<div class="wsun__v wsun__dva wsun__dva--rev">
		<div class="wsun__media wsun__media--kv"><img src="<?php echo esc_url( $un_u . 'noriks-universal-03-bok.webp' ); ?>" alt="NORIKS štitnik protiv hrkanja, profil" loading="eager" decoding="async"></div>
		<div>
			<div class="wsun__kicker">TANAK I MEKAN</div>
			<h2 class="wsun__h2">Toliko tanak da <em>zaboravite da je tu</em></h2>
			<div class="wsun__mm"><strong>2,3 mm</strong><span>Tanji od bankovne kartice. Možete govoriti, piti i disati.<br>Mekan materijal medicinske kvalitete, bez BPA.</span></div>
			<p class="wsun__p">Što se mijenja, prema iskustvima kupaca:</p>
			<div class="wsun__tl">
				<div><span>1. noć</span><strong>Tišina.</strong></div>
				<div><span>3. noć</span><strong>Budite se puni energije.</strong></div>
				<div><span>1. tjedan</span><strong>Bez jutarnjih glavobolja.</strong></div>
				<div><span>30. dan</span><strong>Drugi primijete razliku.</strong></div>
			</div>
			<p class="wsun__nap">*Prema izjavama kupaca. Rezultati se razlikuju.</p>
		</div>
	</div>
</section>

<!-- 5. Video mnenja -->
<section class="wsun__s wsun__s--bg">
	<div class="wsun__v">
		<div class="wsun__kicker wsun__c">ISKUSTVA KUPACA</div>
		<h2 class="wsun__h2 wsun__c">Što kažu oni <em>koji su ga isprobali</em></h2>
		<div class="wsun__g3 wsun__kar">
			<?php
			foreach ( array(
				array( 'video-4d', 'Kupac pokazuje NORIKS štitnik protiv hrkanja i kutiju' ),
				array( 'video-1e', 'Kupkinja pokazuje kako je štitnik oblikovala prema zubima' ),
				array( 'video-2e','Kupkinja pokazuje štitnik protiv hrkanja' ),
				array( 'video-3b', 'Kupac stavlja štitnik u usta i pokazuje kako pristaje' ),
			) as $v ) :
				?>
				<div class="wsun__vm"><video autoplay muted loop playsinline webkit-playsinline preload="metadata" poster="<?php echo esc_url( $un_u . 'noriks-universal-' . $v[0] . '.jpg' ); ?>" aria-label="<?php echo esc_attr( $v[1] ); ?>"><source src="<?php echo esc_url( $un_u . 'noriks-universal-' . $v[0] . '.mp4' ); ?>" type="video/mp4"></video></div>
			<?php endforeach; ?>
		</div>
		<p class="wsun__z wsun__zc">Mali štitnik. Velika razlika – za vas i za osobu do vas.</p>
	</div>
</section>

<section class="wsun__s npg-s"><?php $npg = array( 'izdelek' => 'NORIKS štitnik protiv hrkanja', 'barva' => '#0b3aa5' ); include __DIR__ . '/noriks-pogoji.php'; ?></section>

</div>
<style>
.wsun{color:#1d1d1f;font-family:inherit}
.wsun__s{padding:72px 0;background:#fff}.wsun__s.wsun__s--bg{background:#eef2fb}
.wsun__v{width:100%;max-width:1240px;margin:0 auto;padding:0 24px;box-sizing:border-box}
.wsun__c{text-align:center}
.wsun__kicker{display:inline-flex;align-items:center;gap:10px;font-size:13px;letter-spacing:1.4px;text-transform:uppercase;color:#0b3aa5;margin:0 0 10px;font-weight:800}
.wsun__kicker::before{content:"";width:26px;height:2px;background:#0b3aa5;border-radius:2px}
.wsun__kicker.wsun__c{display:flex;justify-content:center}
.wsun__h2{font-size:clamp(26px,3vw,36px);font-weight:800;line-height:1.2;margin:0 0 16px;color:#111}.wsun__h2 em{font-style:italic;color:#0b3aa5}
.wsun__h3{font-size:24px;font-weight:800;margin:56px 0 0;color:#111}
.wsun__p{font-size:16px;line-height:1.65;color:#45454a;margin:0 0 14px}
.wsun__z{font-weight:800;font-size:17px;color:#111;margin:16px 0 0;padding-left:14px;border-left:3px solid #0b3aa5}
.wsun__zc{border-left:0;padding-left:0;text-align:center;margin-top:26px}
.wsun__nap{font-size:13px;color:#6e6e73;margin:12px 0 0}
.wsun__dva{display:grid;grid-template-columns:1fr 1fr;gap:56px;align-items:center}.wsun__dva>div{min-width:0}
.wsun__dva--rev>.wsun__media{order:2}
.wsun__media{border-radius:18px;overflow:hidden;box-shadow:0 14px 36px rgba(11,58,165,.12);aspect-ratio:4/5;background:#fff}
.wsun__media--kv{aspect-ratio:1/1}
.wsun__media img{width:100%;height:100%;object-fit:cover;display:block}
.wsun__g4{display:grid;grid-template-columns:repeat(4,1fr);gap:20px;margin-top:22px}
.wsun__k4{display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-top:18px}
.wsun__k{position:relative;background:#fff;border-radius:16px;padding:22px;box-shadow:0 6px 20px rgba(11,58,165,.09);transition:transform .2s,box-shadow .2s}
.wsun__k:hover{transform:translateY(-3px);box-shadow:0 12px 28px rgba(11,58,165,.14)}
.wsun__k strong{display:block;font-size:16px;margin:12px 0 4px;color:#111}
.wsun__k p{margin:0;font-size:14.5px;line-height:1.5;color:#55555a}
.wsun__ki{width:50px;height:50px;border-radius:50%;background:#dfe6f8;border:1.5px solid #0b3aa5;color:#0b3aa5;display:inline-flex;align-items:center;justify-content:center;box-sizing:border-box}
.wsun__nok{position:absolute;top:18px;right:18px;width:22px;height:22px;border-radius:50%;background:#fbe5e2;color:#c0392b;display:inline-flex;align-items:center;justify-content:center}
.wsun__kor{list-style:none;margin:8px 0 0;padding:0;display:flex;flex-direction:column;gap:14px}
.wsun__kor li{display:flex;gap:16px;align-items:flex-start;background:#f5f7fc;border-radius:16px;padding:18px 20px}
.wsun__kor li>span{flex:0 0 40px;width:40px;height:40px;border-radius:50%;background:#0b3aa5;color:#fff;font-weight:800;font-size:17px;display:flex;align-items:center;justify-content:center}
.wsun__kor strong{display:block;font-size:16px;color:#111;margin:2px 0 4px}
.wsun__kor p{margin:0;font-size:14.5px;line-height:1.5;color:#55555a}
.wsun__mm{display:flex;gap:20px;align-items:center;background:#eef2fb;border-radius:16px;padding:18px 22px;margin:4px 0 20px}
.wsun__mm strong{font-size:40px;font-weight:800;color:#0b3aa5;white-space:nowrap;line-height:1}
.wsun__mm span{font-size:15px;line-height:1.5;color:#45454a}
.wsun__tl{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;position:relative;align-items:stretch}
.wsun__tl>div{height:100%;box-sizing:border-box;background:#fff;border-radius:14px;padding:14px 14px 12px;box-shadow:0 6px 18px rgba(11,58,165,.09);border-top:3px solid #0b3aa5}
.wsun__tl strong{display:block}
.wsun__tl span{display:block;font-size:13px;font-weight:800;letter-spacing:1px;text-transform:uppercase;color:#0b3aa5;margin-bottom:6px}
.wsun__tl strong{font-size:15px;line-height:1.35;color:#111}
.wsun__g3{display:grid;grid-template-columns:repeat(4,1fr);gap:20px;margin-top:26px}
.wsun__vm{border-radius:18px;overflow:hidden;box-shadow:0 14px 36px rgba(11,58,165,.14);aspect-ratio:9/16;background:#dfe6f8}
.wsun__vm video{width:100%;height:100%;object-fit:cover;display:block}
@media (max-width:860px){
.wsun__s{padding:48px 0}
.wsun__dva{grid-template-columns:minmax(0,1fr);gap:26px}.wsun__dva--rev>.wsun__media{order:0}
.wsun__g4{grid-template-columns:1fr 1fr}
.wsun__tl{grid-template-columns:1fr 1fr}
.wsun__g3.wsun__kar{display:flex;overflow-x:auto;scroll-snap-type:x mandatory;gap:14px;padding-bottom:0;background:transparent;scrollbar-width:none;-webkit-overflow-scrolling:touch}
.wsun__g3.wsun__kar::-webkit-scrollbar{display:none}
.wsun__kar>.wsun__vm{flex:0 0 72%;scroll-snap-align:start}
}
@media (max-width:767px){.wsun__v{padding:0 16px}}
@media (max-width:600px){.wsun__h2{font-size:25px}.wsun__k4{grid-template-columns:1fr}.wsun__mm strong{font-size:32px}}
</style>
