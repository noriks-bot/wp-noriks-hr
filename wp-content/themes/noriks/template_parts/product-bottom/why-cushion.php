<?php
/**
 * NORIKS gel jastuk za motor (orto-cushion) - 100 % gel jastuk u obliku saca s kanalom za trticnu kost - why sekcije po natancni strukturi originala.
 *
 * STRUKTURA ORIGINALA:
   0. galerija (9 slik + 1 video) + gumb, 3 mnenja, harmonike (How it works, Who It's For, Installation, Size & Dimensions, Shipping, 60-day) - pri nas galerija + kartice ponud; vsebina harmonik v opisu in FAQ (FAQ_HR_cushion.php)
   1. tekoci trak logotipov proizvajalcev motorjev - pri nas trak 6 vrst motorjev z ikonami (tuje znamke in tekoci trak izpusceni)
   2. karusel 10 fotografij kupcev (jastuk na njihovih motorjih) - pri nas karusel 6 fotografij kupcev (logotipi proizvajalcev odstranjeni)
   3. tekoci trak "60-Day Money Back Guarantee / Effectively Reduces Pain / Promotes Blood Flow" - pri nas trak 3 prednosti z ikonami (30 dana za povrat namesto 60 dni)
   4. "Ride Without Tailbone, Hip or Lower Back Pain" - naslov + besedilo + slika (tlak na trticno kost) + GIF (NORIKS / ostali) - pri nas slika levo, besedilo + video desno
   5. "Why Your Body Stops Hurting After Mile One" - 6 lastnosti z ikonami okoli slike jastuka - pri nas sredina: 3 kartice levo, slika, 3 kartice desno
   6. "Built by a Rider. For Riders" - besedilo + slika (motorist s paketom) - pri nas slika desno, besedilo levo (cik-cak)
   7. "Fits Any Bike. Any Seat." - besedilo + kolaz 6 vrst motorjev - pri nas slika levo, besedilo desno
   8. "Our Guaranteed Difference" - besedilo + grafika S jastukom / BEZ jastuka (dve fotografiji s kljukicami in krizci) - pri nas grafika desno, besedilo + dva seznama levo
   9. "Look At How Others Are Loving Their Seat" - karusel 7 mnenj s fotografijo - pri nas 6 kartic s fotografijo (3 x 2)
  10. FAQ (7 vprasanj) - pri nas FAQ_HR_cushion.php (Informacije o proizvodu); 60-dnevno jamstvo -> NORIKS pogoji (30 dana)
   Izpusceno: "See Holie Rise 2 in action" (video drugega izdelka - budilka), opozorilo o ponaredkih, izbirnik znamke/modela motorja, tuja znamka in tuje stevilke kupcev.
 * SLIKE: /img/cushion/noriks-cushion-kupac-1.webp, /img/cushion/noriks-cushion-kupac-2.webp, /img/cushion/noriks-cushion-kupac-3.webp, /img/cushion/noriks-cushion-kupac-4.webp, /img/cushion/noriks-cushion-kupac-5.webp, /img/cushion/noriks-cushion-kupac-6.webp, /img/cushion/noriks-cushion-tlak.webp, /img/cushion/noriks-cushion-jastuk.webp, /img/cushion/noriks-cushion-vozac.webp, /img/cushion/noriks-cushion-motori.webp, /img/cushion/noriks-cushion-razlika.webp, /img/cushion/noriks-cushion-mnenje-1.webp, /img/cushion/noriks-cushion-mnenje-2.webp, /img/cushion/noriks-cushion-mnenje-3.webp, /img/cushion/noriks-cushion-mnenje-4.webp, /img/cushion/noriks-cushion-mnenje-5.webp, /img/cushion/noriks-cushion-mnenje-6.webp
 * VIDEO: /img/cushion/noriks-cushion-pritisak.mp4
 * BARVA ORIGINALA: #f26b3a (narancasta - gumbi, poudarki in logotip na originalu); svetel ton za --bg #fdf1ec, akcent #c9502a
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$cu_u  = get_template_directory_uri() . '/img/cushion/';
$cu_ik = array(
	'cesta'  => '<path d="M8 3L4 21M16 3l4 18"/><path d="M12 4v3M12 10.5v3M12 17v3"/>',
	'kofer'  => '<rect x="3" y="7" width="18" height="12" rx="2"/><path d="M9 7V5h6v2M3 12h18"/>',
	'planina'=> '<path d="M2 20l7-12 4 6 3-4 6 10z"/><path d="M8 10l1.5 1.5L11 10"/>',
	'brzina' => '<path d="M4 17a8 8 0 1 1 16 0"/><path d="M12 17l4-5"/><circle cx="12" cy="17" r="1.2"/>',
	'tri'    => '<circle cx="5.5" cy="17" r="2.5"/><circle cx="18.5" cy="17" r="2.5"/><circle cx="12" cy="17" r="2.5"/><path d="M8 17h1.5M14.5 17H16M9 11h7l2 3"/>',
	'alat'   => '<path d="M14.5 6.5a4 4 0 0 0-5.3 5.1L4 16.8 7.2 20l5.2-5.2a4 4 0 0 0 5.1-5.3l-2.4 2.4-2.6-.6-.6-2.6z"/>',
	'povrat' => '<path d="M4 12a8 8 0 1 0 2.4-5.7"/><path d="M4 4v4.5h4.5"/>',
	'manje'  => '<path d="M12 3v14"/><path d="M7 12l5 5 5-5"/><path d="M5 21h14"/>',
	'krv'    => '<path d="M12 3c3 4 6 7.5 6 11a6 6 0 0 1-12 0c0-3.5 3-7 6-11z"/><path d="M9.5 14.5a2.5 2.5 0 0 0 2.5 2.5"/>',
	'kanal'  => '<path d="M5 6c0 8 2 13 7 13s7-5 7-13"/><path d="M12 6v13"/>',
	'zrak'   => '<path d="M3 8h11a3 3 0 1 0-3-3"/><path d="M3 12h16a3 3 0 1 1-3 3"/><path d="M3 16h8"/>',
	'udar'   => '<path d="M13 2L5 13h6l-1 9 8-11h-6z"/>',
	'sace'   => '<path d="M12 3l4 2.3v4.6L12 12l-4-2.1V5.3z"/><path d="M8 12l4 2.2v4.6L8 21l-4-2.2v-4.6zM16 12l4 2.2v4.6L16 21l-4-2.2"/>',
	'lokot'  => '<rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/>',
	'opruga' => '<path d="M6 4h12M6 20h12"/><path d="M8 4l8 3-8 3 8 3-8 3 8 4"/>',
	'da'     => '<path d="M5 12.5l4.5 4.5L19 7.5"/>',
);
$cu_svg = function ( $d, $s = 24 ) {
	return '<svg viewBox="0 0 24 24" width="' . (int) $s . '" height="' . (int) $s . '" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $d . '</svg>';
};
?>
<div class="wscu">

<!-- 1. Vrste motorjev (namesto traku logotipov proizvajalcev) -->
<section class="wscu__s wscu__s--bg">
	<div class="wscu__v">
		<div class="wscu__kicker wscu__c">ZA SVAKI MOTOR</div>
		<h2 class="wscu__h2 wscu__c">Motoristi na svim vrstama motora <em>već voze bez boli</em></h2>
		<div class="wscu__trak">
			<?php
			foreach ( array(
				array( 'cesta', 'Cruiser', 'široko i nisko sjedalo' ),
				array( 'kofer', 'Turing', 'duga putovanja s prtljagom' ),
				array( 'planina', 'Avantura', 'asfalt, makadam i šljunak' ),
				array( 'brzina', 'Sport', 'uže sportsko sjedalo' ),
				array( 'tri', 'Tricikl', 'motori na tri kotača' ),
				array( 'alat', 'Custom', 'prerađena i ručno rađena sjedala' ),
			) as $t ) {
				echo '<div class="wscu__tc"><span class="wscu__ti">' . $cu_svg( $cu_ik[ $t[0] ], 24 ) . '</span><div><strong>' . esc_html( $t[1] ) . '</strong><span>' . esc_html( $t[2] ) . '</span></div></div>';
			}
			?>
		</div>
	</div>
</section>

<!-- 2. Karusel fotografij kupcev -->
<section class="wscu__s">
	<div class="wscu__v">
		<div class="wscu__kicker wscu__c">FOTOGRAFIJE KUPACA</div>
		<h2 class="wscu__h2 wscu__c">Jastuk na motorima <em>naših kupaca</em></h2>
		<p class="wscu__p wscu__c">Cruiser, turing ili sportski motor – jastuk se remenima pričvrsti na postojeće sjedalo i ostaje na mjestu cijelu vožnju.</p>
		<div class="wscu__karw">
			<button type="button" class="wscu__kb wscu__kb--l" aria-label="Prethodna fotografija">&#8249;</button>
			<div class="wscu__kar">
				<?php
				for ( $i = 1; $i <= 6; $i++ ) {
					echo '<figure class="wscu__km"><img src="' . esc_url( $cu_u . 'noriks-cushion-kupac-' . $i . '.webp' ) . '" alt="NORIKS gel jastuk na sjedalu motora kupca" loading="eager" decoding="async"></figure>';
				}
				?>
			</div>
			<button type="button" class="wscu__kb wscu__kb--d" aria-label="Sljedeća fotografija">&#8250;</button>
		</div>
	</div>
</section>

<!-- 3. Trak prednosti -->
<section class="wscu__s wscu__s--bg wscu__s--nizko">
	<div class="wscu__v">
		<div class="wscu__t3">
			<div class="wscu__tc"><span class="wscu__ti"><?php echo $cu_svg( $cu_ik['povrat'], 24 ); ?></span><div><strong>30 dana za povrat</strong><span>isprobajte jastuk na svojim vožnjama</span></div></div>
			<div class="wscu__tc"><span class="wscu__ti"><?php echo $cu_svg( $cu_ik['manje'], 24 ); ?></span><div><strong>Manje pritiska i boli</strong><span>trtica, kukovi i donji dio leđa</span></div></div>
			<div class="wscu__tc"><span class="wscu__ti"><?php echo $cu_svg( $cu_ik['krv'], 24 ); ?></span><div><strong>Bolji protok krvi</strong><span>bez utrnulosti na dugim vožnjama</span></div></div>
		</div>
	</div>
</section>

<!-- 4. Vozite bez boli: slika + besedilo + video -->
<section class="wscu__s">
	<div class="wscu__v">
		<div class="wscu__kicker wscu__c">PROBLEM SJEDALA</div>
		<h2 class="wscu__h2 wscu__c">Vozite bez boli u <em>trtici, kukovima i donjem dijelu leđa</em></h2>
		<div class="wscu__dva wscu__dva--top">
			<div class="wscu__media wscu__media--kv"><img src="<?php echo esc_url( $cu_u . 'noriks-cushion-tlak.webp' ); ?>" alt="Pritisak tvrdog sjedala motora na trtičnu kost i krvne žile" loading="eager" decoding="async"></div>
			<div>
				<p class="wscu__p">Većina sjedala na motorima nikad nije napravljena za duge vožnje. Pritišću trtičnu kost, zadržavaju toplinu ispod vas i <strong>prenose svaku neravninu ravno u kralježnicu</strong>. Nakon dva sata više ne uživate u vožnji – samo izdržavate.</p>
				<p class="wscu__p">NORIKS gel jastuk to mijenja. Gel u obliku saća upija udarce s ceste prije nego što stignu do kralježnice, <strong>uklanja pritisak na trtičnu kost kroz plutajući kanal</strong> i cijeli dan propušta zrak ispod vas.</p>
				<p class="wscu__p">Ista tehnologija koja se koristi u kvalitetnim madracima – sada na vašem motoru.</p>
				<div class="wscu__vid">
					<video autoplay muted loop playsinline webkit-playsinline preload="metadata" poster="<?php echo esc_url( $cu_u . 'noriks-cushion-pritisak.jpg' ); ?>" aria-label="Usporedba pritiska: NORIKS gel jastuk i obično sjedalo"><source src="<?php echo esc_url( $cu_u . 'noriks-cushion-pritisak.mp4' ); ?>" type="video/mp4"></video>
				</div>
				<p class="wscu__z">Duge vožnje bez odbrojavanja do sljedeće pauze.</p>
			</div>
		</div>
	</div>
</section>

<!-- 5. 6 lastnosti okoli slike jastuka -->
<section class="wscu__s wscu__s--bg">
	<div class="wscu__v">
		<div class="wscu__kicker wscu__c">KAKO DJELUJE</div>
		<h2 class="wscu__h2 wscu__c">Zašto tijelo prestaje boljeti <em>već nakon prvog kilometra</em></h2>
		<div class="wscu__sred">
			<div class="wscu__sk">
				<div class="wscu__k"><span class="wscu__ki"><?php echo $cu_svg( $cu_ik['kanal'], 24 ); ?></span><strong>Kanal za trtičnu kost</strong><p>Središnji kanal omogućuje da trtica slobodno „lebdi" – bez izravnog pritiska i s boljim protokom krvi na dugim vožnjama.</p></div>
				<div class="wscu__k"><span class="wscu__ki"><?php echo $cu_svg( $cu_ik['zrak'], 24 ); ?></span><strong>Hlađenje protokom zraka</strong><p>Otvorena struktura saća stalno propušta zrak ispod vas – bez nakupljanja topline i znojenja, čak i ljeti.</p></div>
				<div class="wscu__k"><span class="wscu__ki"><?php echo $cu_svg( $cu_ik['udar'], 24 ); ?></span><strong>Upija udarce s ceste</strong><p>Gel ćelije upijaju vibracije prije nego što stignu do kralježnice – neravnine, spojevi na autocesti i šljunak osjeti jastuk, ne vaša leđa.</p></div>
			</div>
			<div class="wscu__sm"><img src="<?php echo esc_url( $cu_u . 'noriks-cushion-jastuk.webp' ); ?>" alt="NORIKS gel jastuk za motor s plavom gel jezgrom u obliku saća" loading="eager" decoding="async"></div>
			<div class="wscu__sk">
				<div class="wscu__k"><span class="wscu__ki"><?php echo $cu_svg( $cu_ik['sace'], 24 ); ?></span><strong>400+ neovisnih gel ćelija</strong><p>Svaka ćelija se savija zasebno i ravnomjerno raspoređuje pritisak – bez točaka pritiska na trtici i sjednim kostima.</p></div>
				<div class="wscu__k"><span class="wscu__ki"><?php echo $cu_svg( $cu_ik['lokot'], 24 ); ?></span><strong>GripLock – ne kliže</strong><p>Protuklizna podloga i podesivi remeni drže jastuk na mjestu – bez pomicanja i poskakivanja, i pri većoj brzini.</p></div>
				<div class="wscu__k"><span class="wscu__ki"><?php echo $cu_svg( $cu_ik['opruga'], 24 ); ?></span><strong>Nikad se ne spljošti</strong><p>Elastični polimer se svaki put vraća u oblik – isti osjećaj na prvoj i na tisućitoj vožnji.</p></div>
			</div>
		</div>
	</div>
</section>

<!-- 6. Napravio motorist -->
<section class="wscu__s">
	<div class="wscu__v wscu__dva wscu__dva--rev">
		<div class="wscu__media wscu__media--kv"><img src="<?php echo esc_url( $cu_u . 'noriks-cushion-vozac.webp' ); ?>" alt="Motorist s paketom NORIKS gel jastuka u skladištu" loading="eager" decoding="async"></div>
		<div>
			<div class="wscu__kicker">NAŠA PRIČA</div>
			<h2 class="wscu__h2">Napravio motorist. <em>Za motoriste.</em></h2>
			<p class="wscu__p">Dvadeset godina vožnje. Isprobana su sva rješenja – zračni jastuci, sjedala po mjeri, podstavljene hlače. Ništa nije potrajalo.</p>
			<p class="wscu__p">Zato je nastao NORIKS gel jastuk za motor: <strong>bez pritiska na trtičnu kost</strong>, s gelom koji upija udarce s ceste i vibracije motora, i s remenima koji ga drže na mjestu cijelu vožnju.</p>
			<ul class="wscu__lst">
				<li><span class="wscu__ok"><?php echo $cu_svg( $cu_ik['da'], 12 ); ?></span><span><strong>Bez pritiska na trticu</strong> – zahvaljujući središnjem kanalu</span></li>
				<li><span class="wscu__ok"><?php echo $cu_svg( $cu_ik['da'], 12 ); ?></span><span><strong>Upija udarce i vibracije</strong> – ceste i motora</span></li>
				<li><span class="wscu__ok"><?php echo $cu_svg( $cu_ik['da'], 12 ); ?></span><span><strong>Ne pomiče se</strong> – podesivi remeni i protuklizna podloga</span></li>
			</ul>
			<p class="wscu__z">Napravljen za vožnje koje traju satima.</p>
		</div>
	</div>
</section>

<!-- 7. Pristaje na svaki motor -->
<section class="wscu__s wscu__s--bg">
	<div class="wscu__v wscu__dva">
		<div class="wscu__media wscu__media--kv"><img src="<?php echo esc_url( $cu_u . 'noriks-cushion-motori.webp' ); ?>" alt="NORIKS gel jastuk na cruiser, turing, avantura, sport, tricikl i custom motorima" loading="eager" decoding="async"></div>
		<div>
			<div class="wscu__kicker">UNIVERZALNO</div>
			<h2 class="wscu__h2">Pristaje na svaki motor. <em>Na svako sjedalo.</em></h2>
			<p class="wscu__p">Postavlja se za 30 sekundi – bez alata i bez prerade sjedala. NORIKS gel jastuk pristaje na svaki motor: cruiser, turing, avanturistički, sportski, tricikl ili custom.</p>
			<p class="wscu__p">Univerzalni remeni i protuklizna podloga GripLock prilagođavaju se svakom obliku sjedala. Jastuk je širok 36,5 cm, dug 40 cm i debeo 4 cm, a sjedalo podiže samo oko 3 cm – <strong>ne mijenja vaš položaj na motoru</strong> ni dohvat nogu do tla.</p>
			<div class="wscu__red3">
				<div><strong>36,5 cm</strong><span>širina</span></div>
				<div><strong>40 cm</strong><span>duljina</span></div>
				<div><strong>4 cm</strong><span>debljina</span></div>
			</div>
			<p class="wscu__z">Bez alata. Bez skidanja sjedala.</p>
		</div>
	</div>
</section>

<!-- 8. Razlika -->
<section class="wscu__s">
	<div class="wscu__v wscu__dva wscu__dva--rev">
		<div class="wscu__media wscu__media--kv"><img src="<?php echo esc_url( $cu_u . 'noriks-cushion-razlika.webp' ); ?>" alt="Usporedba vožnje s NORIKS gel jastukom i bez njega" loading="eager" decoding="async"></div>
		<div>
			<div class="wscu__kicker">RAZLIKA</div>
			<h2 class="wscu__h2">Razlika koju osjetite <em>već na prvoj vožnji</em></h2>
			<p class="wscu__p">Većina motorista odustane nakon dva sata vožnje. Ne zato što žele – nego zato što ih sjedalo na to tjera.</p>
			<div class="wscu__cmp">
				<div class="wscu__cmpk wscu__cmpk--da"><strong>S NORIKS jastukom</strong><ul><li>Bez pritiska na trtičnu kost</li><li>Udarci s ceste upijeni</li><li>Hladno cijeli dan</li><li>Vozite 3x dulje – bez boli</li></ul></div>
				<div class="wscu__cmpk wscu__cmpk--ne"><strong>Bez jastuka</strong><ul><li>Pritisak na trticu svaki kilometar</li><li>Svaka neravnina udara u kralježnicu</li><li>Vrućina i znojenje</li><li>Stajanje svakih 45 minuta</li></ul></div>
			</div>
			<p class="wscu__z">Vozite dalje. Osjetite samo cestu.</p>
		</div>
	</div>
</section>

<!-- 9. Mnenja s fotografijo -->
<section class="wscu__s wscu__s--bg">
	<div class="wscu__v">
		<div class="wscu__kicker wscu__c">ISKUSTVA KUPACA</div>
		<h2 class="wscu__h2 wscu__c">Pogledajte kako drugi <em>uživaju u svom sjedalu</em></h2>
		<div class="wscu__g3">
			<?php
			foreach ( array(
				array( 'mnenje-1', 'Mihael S., Zagreb', 'Stao sam nakon 480 km. Noge su bile umorne. Leđa su bila u redu. To mi se nikad prije nije dogodilo.' ),
				array( 'mnenje-2', 'Krešimir L., Split', '800 km. Sišao sam s motora i jednostavno otišao. Bez ukočenosti, bez boli u trtici. Prvi put u 4 godine vožnje.' ),
				array( 'mnenje-3', 'Jasna M., Rijeka', 'Svaki dan se vozim 45 minuta u jednom smjeru. Donji dio leđa bio mi je uništen kad bih stigla. Ovo je promijenilo sve.' ),
				array( 'mnenje-4', 'Helena J., Osijek', 'Htjela sam kupiti novo sjedalo za 900 €. Umjesto toga kupila sam ovo. Problem riješen. Šteta što ga nisam našla prije 3 godine.' ),
				array( 'mnenje-5', 'Dijana H., Zadar', 'Probala sam zračni jastuk. Pomicao se, poskakivao, bio je gori nego ništa. Ovaj ostaje na mjestu i stvarno djeluje.' ),
				array( 'mnenje-6', 'Kristijan B., Pula', 'Putovanje – 1.300 km u 2 dana. Nula boli u trtici. Moj prijatelj s kojim se vozim naručio je jedan prije nego što smo stigli kući.' ),
			) as $m ) :
				?>
				<div class="wscu__r">
					<div class="wscu__rm"><img src="<?php echo esc_url( $cu_u . 'noriks-cushion-' . $m[0] . '.webp' ); ?>" alt="NORIKS gel jastuk na motoru kupca" loading="eager" decoding="async"></div>
					<div class="wscu__rt">
						<span class="wscu__zv">★★★★★</span>
						<p>„<?php echo esc_html( $m[2] ); ?>“</p>
						<span class="wscu__ime"><?php echo esc_html( $m[1] ); ?> · <em>provjereni kupac</em></span>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="wscu__s npg-s"><?php $npg = array( 'izdelek' => 'NORIKS gel jastuk za motor', 'barva' => '#f26b3a' ); include __DIR__ . '/noriks-pogoji.php'; ?></section>

</div>
<style>
.wscu{color:#1d1d1f;font-family:inherit}
.wscu__s{padding:72px 0;background:#fff}.wscu__s.wscu__s--bg{background:#fdf1ec}
.wscu__s.wscu__s--nizko{padding:40px 0}
.wscu__v{width:100%;max-width:1240px;margin:0 auto;padding:0 24px;box-sizing:border-box}
.wscu__c{text-align:center}
.wscu__kicker{display:inline-flex;align-items:center;gap:10px;font-size:13px;letter-spacing:1.4px;text-transform:uppercase;color:#c9502a;margin:0 0 10px;font-weight:800}
.wscu__kicker::before{content:"";width:26px;height:2px;background:#f26b3a;border-radius:2px}
.wscu__kicker.wscu__c{display:flex;justify-content:center}
.wscu__h2{font-size:clamp(26px,3vw,36px);font-weight:800;line-height:1.2;margin:0 0 16px;color:#1a1a1a}.wscu__h2 em{font-style:italic;color:#c9502a}
.wscu__p{font-size:16px;line-height:1.65;color:#444a52;margin:0 0 14px}
.wscu__p.wscu__c{max-width:none}
.wscu__z{font-weight:800;font-size:17px;color:#1a1a1a;margin:16px 0 0;padding-left:14px;border-left:3px solid #f26b3a}
.wscu__trak{display:grid;grid-template-columns:repeat(6,1fr);gap:16px;margin-top:24px}
.wscu__t3{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}
.wscu__tc{display:flex;gap:14px;align-items:center;background:#fff;border-radius:16px;padding:18px;box-shadow:0 6px 18px rgba(150,60,20,.08)}
.wscu__trak .wscu__tc{flex-direction:column;text-align:center;padding:22px 14px}
.wscu__tc strong{display:block;font-size:16px;color:#1a1a1a;margin-bottom:3px}
.wscu__tc span{font-size:14px;line-height:1.45;color:#5b6168}
.wscu__ti{flex:0 0 50px;width:50px;height:50px;border-radius:50%;background:#fde3d8;border:1.5px solid #f26b3a;color:#c9502a!important;display:inline-flex;align-items:center;justify-content:center;box-sizing:border-box}
.wscu__karw{position:relative;margin-top:26px}
.wscu__kar{display:grid;grid-auto-flow:column;grid-auto-columns:calc((100% - 54px)/4);gap:18px;overflow-x:auto;scroll-snap-type:x mandatory;scrollbar-width:none;scroll-behavior:smooth}
.wscu__kar::-webkit-scrollbar{display:none}
.wscu__km{margin:0;border-radius:16px;overflow:hidden;aspect-ratio:3/4;box-shadow:0 8px 22px rgba(150,60,20,.12);background:#f6e2d9;scroll-snap-align:start}
.wscu__km img{width:100%;height:100%;object-fit:cover;display:block}
.wscu__kb{position:absolute;top:50%;transform:translateY(-50%);z-index:2;width:46px;height:46px;border-radius:50%;border:0;background:#fff;color:#c9502a;font-size:30px;line-height:1;box-shadow:0 6px 18px rgba(0,0,0,.16);cursor:pointer;display:flex;align-items:center;justify-content:center;padding:0 0 4px}
.wscu__kb--l{left:-12px}.wscu__kb--d{right:-12px}
.wscu__dva{display:grid;grid-template-columns:1fr 1fr;gap:56px;align-items:center}.wscu__dva>div{min-width:0}
.wscu__dva--top{margin-top:26px}
.wscu__dva--rev>.wscu__media{order:2}
.wscu__media{border-radius:18px;overflow:hidden;box-shadow:0 14px 36px rgba(150,60,20,.14);aspect-ratio:4/5;background:#f6e2d9}
.wscu__media--kv{aspect-ratio:1/1}
.wscu__media img,.wscu__media video{width:100%;height:100%;object-fit:cover;display:block}
.wscu__vid{border-radius:16px;overflow:hidden;box-shadow:0 10px 28px rgba(150,60,20,.12);aspect-ratio:1/1;max-width:340px;margin:8px 0 0;background:#f6e2d9}
.wscu__vid video{width:100%;height:100%;object-fit:cover;display:block}
.wscu__lst{list-style:none;margin:4px 0 0;padding:0;display:flex;flex-direction:column;gap:10px}
.wscu__lst li{display:flex;gap:10px;align-items:flex-start;font-size:15.5px;line-height:1.5;color:#444a52}
.wscu__lst strong{color:#1a1a1a}
.wscu__ok{flex:0 0 24px;width:24px;height:24px;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;background:#f26b3a;color:#fff}
.wscu__sred{display:grid;grid-template-columns:1fr 1.1fr 1fr;gap:28px;align-items:center;margin-top:30px}
.wscu__sk{display:flex;flex-direction:column;gap:18px}
.wscu__sm{border-radius:18px;overflow:hidden;box-shadow:0 14px 36px rgba(150,60,20,.14);aspect-ratio:1/1;background:#fff}
.wscu__sm img{width:100%;height:100%;object-fit:cover;display:block}
.wscu__k{background:#fff;border-radius:16px;padding:22px;box-shadow:0 6px 20px rgba(150,60,20,.09);transition:transform .2s,box-shadow .2s}
.wscu__k:hover{transform:translateY(-3px);box-shadow:0 12px 28px rgba(150,60,20,.14)}
.wscu__k strong{display:block;font-size:16px;margin:12px 0 6px;color:#1a1a1a}
.wscu__k p{margin:0;font-size:14.5px;line-height:1.55;color:#4f555c}
.wscu__ki{width:50px;height:50px;border-radius:50%;background:#fde3d8;border:1.5px solid #f26b3a;color:#c9502a;display:inline-flex;align-items:center;justify-content:center;box-sizing:border-box}
.wscu__red3{display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin:6px 0 0}
.wscu__red3 div{background:#fff;border-radius:14px;padding:14px 10px;text-align:center;box-shadow:0 6px 18px rgba(150,60,20,.08)}
.wscu__red3 strong{display:block;font-size:22px;font-weight:800;color:#c9502a}
.wscu__red3 span{font-size:13px;color:#5b6168;text-transform:uppercase;letter-spacing:.8px}
.wscu__cmp{display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-top:6px}
.wscu__cmpk{border-radius:16px;padding:18px 18px 14px;box-shadow:0 6px 18px rgba(150,60,20,.08);background:#fff}
.wscu__cmpk strong{display:block;font-size:15px;margin-bottom:10px}
.wscu__cmpk ul{list-style:none;margin:0;padding:0;display:flex;flex-direction:column;gap:8px}
.wscu__cmpk li{position:relative;padding-left:26px;font-size:14.5px;line-height:1.45;color:#444a52}
.wscu__cmpk li::before{position:absolute;left:0;top:1px;width:18px;height:18px;border-radius:50%;font-size:11px;font-weight:800;display:flex;align-items:center;justify-content:center}
.wscu__cmpk--da strong{color:#c9502a}.wscu__cmpk--da li::before{content:"\2713";background:#f26b3a;color:#fff}
.wscu__cmpk--ne strong{color:#6b7178}.wscu__cmpk--ne li::before{content:"\2715";background:#fbe5e2;color:#c0392b}
.wscu__g3{display:grid;grid-template-columns:repeat(3,1fr);gap:24px;margin-top:26px;align-items:stretch}
.wscu__r{background:#fff;border-radius:18px;overflow:hidden;box-shadow:0 8px 24px rgba(150,60,20,.10);display:flex;flex-direction:column;transition:transform .2s}
.wscu__r:hover{transform:translateY(-3px)}
.wscu__rm{aspect-ratio:4/3;position:relative;overflow:hidden;flex:0 0 auto}.wscu__rm img{position:absolute;inset:0;width:100%!important;height:100%!important;max-width:none;object-fit:cover;display:block}
.wscu__rt{padding:20px 24px 22px;display:flex;flex-direction:column;flex:1}
.wscu__zv{color:#e0a33c;letter-spacing:2px;font-size:17px;margin-bottom:6px}
.wscu__rt p{margin:0 0 14px;font-size:15.5px;line-height:1.55;color:#33383f;flex:1}
.wscu__ime{font-weight:700;font-size:14px;color:#c9502a}.wscu__ime em{font-style:normal;font-weight:600;color:#6b7178}
@media (max-width:1024px){.wscu__trak{grid-template-columns:repeat(3,1fr)}.wscu__kar{grid-auto-columns:calc((100% - 36px)/3)}.wscu__sred{grid-template-columns:1fr 1fr}.wscu__sm{grid-column:1/-1;grid-row:1;max-width:460px;width:100%;margin:0 auto}}
@media (max-width:860px){
.wscu__s{padding:48px 0}.wscu__s.wscu__s--nizko{padding:32px 0}
.wscu__dva{grid-template-columns:minmax(0,1fr);gap:26px}.wscu__dva--rev>.wscu__media{order:0}
.wscu__g3,.wscu__t3{grid-template-columns:1fr}
.wscu__sred{grid-template-columns:1fr}
}
@media (max-width:767px){.wscu__v{padding:0 16px}.wscu__kb{display:none}.wscu__kar{grid-auto-columns:72%}}
@media (max-width:600px){.wscu__h2{font-size:25px}.wscu__trak{grid-template-columns:repeat(2,1fr);gap:12px}.wscu__cmp{grid-template-columns:1fr}.wscu__vid{max-width:none}.wscu__red3 strong{font-size:19px}}
</style>
<script>
(function(){document.querySelectorAll('.wscu__karw').forEach(function(w){var k=w.querySelector('.wscu__kar');if(!k)return;var s=function(d){var c=k.querySelector('.wscu__km');var st=c?c.getBoundingClientRect().width+18:300;k.scrollBy({left:d*st,behavior:'smooth'});};var l=w.querySelector('.wscu__kb--l'),r=w.querySelector('.wscu__kb--d');if(l)l.addEventListener('click',function(){s(-1);});if(r)r.addEventListener('click',function(){s(1);});});})();
</script>
