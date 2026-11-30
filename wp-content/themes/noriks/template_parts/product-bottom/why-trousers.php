<?php
/**
 * NORIKS zimske hlace s flis podstavom (orto-trousers) - vodoodbojne, vjetronepropusne hlace s 4 sloja - why sekcije po natancni strukturi originala.
 *
 * STRUKTURA ORIGINALA:
   0. galerija (14 slik) + izbira stila/barve, velikosti in dolzine nogavice, harmonike (Size & fit, Product details, Shipping, Returns, Care) - pri nas galerija + kartice ponud; vsebina harmonik v opisu, tablici velicin in FAQ
   1. "Why the cold stops here" - naslov + podnaslov, pod tem velik video slojev tkanine - pri nas naslov nad, video levo + razlaga desno
   2. "Why they actually work" - naslov, diagram 4 slojev (Outside -> 1, 2 -> Cold stops here -> 3, 4 -> You) + 2 kartici primerjave (Ordinary fleece-lined / nasa) + iskrena opomba - pri nas besedilo + 2 kartici primerjave levo, diagram 4 slojev desno
   3. temni trak "-17 C" + fotografija kupke levo, citat desno - pri nas citat levo, fotografija desno (cik-cak), velika oznaka -17 C
   4. "Our story - Designed in the UK" - fotografija levo, besedilo + 3 dejstva desno (temna podlaga) - pri nas fotografija levo, besedilo + 3 dejstva z ikonami (brez tujih podatkov o ustanovitelju in drzavi)
   5. "Real reviews - Warm legs, whatever you're out doing" - 4 statistike + zavihki po dejavnosti + karusel kartic mnenj - pri nas 3 NORIKS statistike z ikonami + zavihki + karusel 18 kartic
   6. "The experts who live in it recommend it" - karusel 5 strokovnjakov (fotografija + citat) - pri nas 2 kartici s fotografijo (logotipi tujih zdruzenj/znamk in imena izpusceni)
   7. "Better Fit, Better Features - See How We Stack Up" - primerjalna tabela (6 vrstic) - pri nas <table> NORIKS / Ostali
   8. "30-Day Money-Back Guarantee" - pri nas NORIKS pogoji (30 dana)
   Izpusceno: FAQ (-> FAQ_HR_trousers.php), Trustpilot pasice, tuje stevilke kupcev (60.000+ / 100.000+ / 200.000+), ime ustanovitelja, slika partnerja BGA (tudi iz galerije).
 * SLIKE: /img/trousers/noriks-trousers-minus17.webp, /img/trousers/noriks-trousers-prica.webp, /img/trousers/noriks-trousers-strucnjak-1.webp, /img/trousers/noriks-trousers-strucnjak-2.webp
 * VIDEO: /img/trousers/noriks-trousers-sloji.mp4
 * BARVA ORIGINALA: #1c2a3e (temno modra - temni trakovi, gumbi in glava tabele na originalu); svetel ton za --bg #eef1f6, akcent #2c4566
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$tr_u  = get_template_directory_uri() . '/img/trousers/';
$tr_ik = array(
	'oblak'   => '<path d="M7 17a4.5 4.5 0 1 1 .9-8.9A6 6 0 0 1 19 10.5a3.5 3.5 0 0 1-.5 6.5H7z"/><path d="M8 20l1-2M12 20l1-2M16 20l1-2"/>',
	'vjetar'  => '<path d="M3 8h11a3 3 0 1 0-3-3"/><path d="M3 12h16a3 3 0 1 1-3 3"/><path d="M3 16h8"/>',
	'stit'    => '<path d="M12 3l7 3v5.5c0 4.4-3 8.2-7 9.5-4-1.3-7-5.1-7-9.5V6z"/>',
	'sloj'    => '<path d="M12 3l9 5-9 5-9-5z"/><path d="M3 13l9 5 9-5"/>',
	'plamen'  => '<path d="M12 21c-3.9 0-6.5-2.6-6.5-6 0-3.6 3-5.6 4-9 2.4 1.6 3.4 3.6 3.5 5.5 1-.7 1.6-1.8 1.8-3 1.8 1.6 3.7 4 3.7 6.5 0 3.4-2.6 6-6.5 6z"/>',
	'osoba'   => '<circle cx="12" cy="7.5" r="3.5"/><path d="M5 20c0-3.9 3.1-7 7-7s7 3.1 7 7"/>',
	'skica'   => '<path d="M4 20l4-1L19 8l-3-3L5 16z"/><path d="M14 7l3 3"/>',
	'ravnalo' => '<rect x="2.5" y="8" width="19" height="8" rx="1.5"/><path d="M6.5 8v3M10 8v4M13.5 8v3M17 8v4"/>',
	'ljudi'   => '<circle cx="9" cy="8" r="3"/><circle cx="17" cy="9" r="2.5"/><path d="M3 20c0-3.3 2.7-6 6-6s6 2.7 6 6M14.5 14.3A5 5 0 0 1 21 19"/>',
	'zvijezda'=> '<path d="M12 3.5l2.6 5.3 5.9.9-4.3 4.1 1 5.8-5.2-2.7-5.2 2.7 1-5.8-4.3-4.1 5.9-.9z"/>',
	'poruka'  => '<path d="M4 5h16v11H8l-4 4z"/><path d="M8 9h8M8 12h5"/>',
	'citat'   => '<path d="M5 17c0-4 1.5-7 5-9M12 17c0-4 1.5-7 5-9"/><path d="M5 17h4v-4H5zM12 17h4v-4h-4z"/>',
	'da'      => '<path d="M5 12.5l4.5 4.5L19 7.5"/>',
	'ne'      => '<path d="M7 7l10 10M17 7L7 17"/>',
);
$tr_svg = function ( $d, $s = 24 ) {
	return '<svg viewBox="0 0 24 24" width="' . (int) $s . '" height="' . (int) $s . '" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $d . '</svg>';
};
$tr_mnenja = array(
	array( 'jahanje', 'Jahanje', 'Umjesto da se u štali žale na hladnoću, sad se žale koliko im je toplo! Ostali u štali su malo ljubomorni.', 'Nikolina' ),
	array( 'jahanje', 'Jahanje', 'Jako tople i u zimama ispod nule. Preporučila sam ih svim prijateljicama koje su lude za konjima!', 'Petra' ),
	array( 'jahanje', 'Jahanje', 'Zime su nam hladne, kišne, snježne i vjetrovite. Svaki dan brinem o konjima, a ove hlače su stvarno, stvarno tople.', 'Branka D.' ),
	array( 'plivanje', 'Plivanje na otvorenom', 'Bilo mi je lijepo toplo nakon hladnog plivanja u jezeru. Kakvo olakšanje napokon imati tople noge!', 'Barbara A.' ),
	array( 'plivanje', 'Plivanje na otvorenom', 'Promijenile su mi plivanje. Inače mi treba dobar sat da se ugrijem, a sad su mi noge tople odmah, dok stojim na obali.', 'Sanja P.' ),
	array( 'plivanje', 'Plivanje na otvorenom', 'Naručila sam 17 pari za našu grupu koja pliva u moru. Svi su oduševljeni.', 'Jasna O.' ),
	array( 'pas', 'Šetnja psa', 'Hladne, mokre šetnje sa psom više mi nisu problem otkad imam ove nevjerojatno tople hlače. Prava promjena.', 'Karmen N.' ),
	array( 'pas', 'Šetnja psa', 'Savršeno pristaju i ugodne su na nozi. Odlične za šetnju psa.', 'Cvita' ),
	array( 'pas', 'Šetnja psa', 'Odmah sam pomislila koliko su tople i udobne. S njima idem bilo kamo.', 'Ana D.' ),
	array( 'rad', 'Rad na otvorenom', 'Mislio sam da će biti loše. Nakon smjene od 14 sati u jako hladnoj kuhinji – oduševljen sam. Više nikad bez njih.', 'Davor F.' ),
	array( 'rad', 'Rad na otvorenom', 'Imam farmu koza i usred sezone jarenja na −2 °C nosila sam ih i nije mi bilo hladno.', 'Kristina V.' ),
	array( 'rad', 'Rad na otvorenom', 'Sve troje ih volimo. Radimo vani na hladnoći oko konja i vozimo se po snijegu. Nevjerojatno tople.', 'Lucija' ),
	array( 'kolica', 'Invalidska kolica', 'Kao korisnica invalidskih kolica tražila sam nešto osim deke da mi grije noge. Napokon sam našla – i naručila još dva para.', 'Tea B.' ),
	array( 'kolica', 'Invalidska kolica', 'Probala sam i hlače s električnim grijanjem na svom električnom skuteru, ali ove su iznimno tople.', 'Vesna F.' ),
	array( 'kolica', 'Invalidska kolica', 'Koristim električni skuter za kretanje. S ovim hlačama toplo mi je, kakvo god vrijeme bilo.', 'Helena J.' ),
	array( 'zima', 'Zimski sportovi', 'Savršene za stajanje uz rub igrališta na vjetru i kiši dok dijete trenira. Ne mogu ih dovoljno preporučiti.', 'Sara-Jana F.' ),
	array( 'zima', 'Zimski sportovi', 'Tako tople i udobne, a nisu glomazne. U njima ću provesti cijelu zimu.', 'Nevena L.' ),
	array( 'zima', 'Zimski sportovi', 'Nevjerojatno tople. Apsolutno vrijedne čekanja.', 'Jelena W.' ),
);
$tr_kat = array( 'sve' => 'Sve', 'jahanje' => 'Jahanje', 'plivanje' => 'Plivanje', 'pas' => 'Šetnja psa', 'rad' => 'Rad na otvorenom', 'kolica' => 'Invalidska kolica', 'zima' => 'Zimski sportovi' );
?>
<div class="wstr">

<!-- 1. Zasto hladnoca staje ovdje: video slojeva -->
<section class="wstr__s wstr__s--bg">
	<div class="wstr__v">
		<div class="wstr__kicker wstr__c">ČETIRI SLOJA</div>
		<h2 class="wstr__h2 wstr__c">Zašto hladnoća <em>staje ovdje</em></h2>
		<p class="wstr__p wstr__c">Većina hlača samo izolira – grije vas tek kad je hladnoća već ušla. NORIKS hlače je zaustavljaju na površini.</p>
		<div class="wstr__dva wstr__dva--top">
			<div class="wstr__media wstr__media--kv">
				<video autoplay muted loop playsinline webkit-playsinline preload="metadata" poster="<?php echo esc_url( $tr_u . 'noriks-trousers-sloji.jpg' ); ?>" aria-label="Animacija četiri sloja tkanine NORIKS hlača"><source src="<?php echo esc_url( $tr_u . 'noriks-trousers-sloji.mp4' ); ?>" type="video/mp4"></video>
			</div>
			<div>
				<h3 class="wstr__h3">Vani ostaje vrijeme, <em>unutra ostaje toplina</em></h3>
				<p class="wstr__p">Obične podstavljene hlače imaju jednu flis podstavu koja istodobno pokušava zaustaviti vjetar i grijati. To ne ide – vjetar prolazi kroz tkaninu i odnosi toplinu prije nego što je podstava stigne zadržati.</p>
				<p class="wstr__p">Zato su NORIKS hlače građene od <strong>četiri sloja</strong> i svaki ima samo jedan zadatak. Vanjski sloj i membrana zaustavljaju kišu i vjetar na površini, a vata i debeli šerpa flis zadržavaju toplinu koju stvara vaše tijelo.</p>
				<p class="wstr__p">Rezultat osjetite čim ih obučete: toplo i suho, bez termo rublja, bez slojeva ispod i bez hladnoće koja se polako uvlači.</p>
				<p class="wstr__z">Dva sloja zaustavljaju vrijeme. Dva sloja čuvaju toplinu.</p>
			</div>
		</div>
	</div>
</section>

<!-- 2. Zasto stvarno djeluju: diagram 4 slojeva + usporedba -->
<section class="wstr__s">
	<div class="wstr__v wstr__dva wstr__dva--tab">
		<div>
			<div class="wstr__kicker">ZAŠTO STVARNO DJELUJU</div>
			<h2 class="wstr__h2">Problem nikad nije bila hladnoća. <em>Bila je odjeća koja ju je puštala unutra.</em></h2>
			<p class="wstr__p">Većina toplih hlača ima jednu flis podstavu koja radi sve poslove. NORIKS hlače građene su od četiri sloja, a svaki ima jedan jedini zadatak.</p>
			<div class="wstr__usp">
				<div class="wstr__uk">
					<span class="wstr__uki wstr__uki--ne"><?php echo $tr_svg( $tr_ik['ne'], 18 ); ?></span>
					<strong>Obične hlače s flis podstavom</strong>
					<div class="wstr__crte"><i></i></div>
					<p>Jedna podstava pokušava istodobno blokirati vjetar i grijati vas.</p>
				</div>
				<div class="wstr__uk wstr__uk--da">
					<span class="wstr__uki"><?php echo $tr_svg( $tr_ik['da'], 18 ); ?></span>
					<strong>NORIKS zimske hlače</strong>
					<div class="wstr__crte"><i></i><i></i><i></i><i></i></div>
					<p>Dva sloja zaustavljaju vrijeme, dva čuvaju toplinu. Nijedan ne radi dvostruki posao.</p>
				</div>
			</div>
			<p class="wstr__nap"><strong>Iskreno:</strong> hlače su vodoodbojne i otporne na vremenske uvjete, a ne potpuno vodootporne. Napravljene su za vjetar, pljuskove i hladne dane vani.</p>
		</div>
		<div class="wstr__dg">
			<div class="wstr__dgv"><span><?php echo $tr_svg( $tr_ik['oblak'], 18 ); ?> VANI</span><em>vjetar, kiša, hladnoća</em></div>
			<div class="wstr__dgt">ZADRŽAVA VRIJEME VANI</div>
			<div class="wstr__dsl"><span class="wstr__dbr">1</span><span class="wstr__dsi"><?php echo $tr_svg( $tr_ik['stit'], 22 ); ?></span><div><strong>Vodoodbojni vanjski sloj</strong><p>Odbija pljuskove i vjetar na površini, prije nego stignu do slojeva ispod.</p></div></div>
			<div class="wstr__dsl"><span class="wstr__dbr">2</span><span class="wstr__dsi"><?php echo $tr_svg( $tr_ik['vjetar'], 22 ); ?></span><div><strong>Membrana protiv vjetra</strong><p>Ne pušta vjetar kroz tkaninu – baš onu ljutu hladnoću koju osjetite u običnim hlačama.</p></div></div>
			<div class="wstr__dst"><span>HLADNOĆA STAJE OVDJE</span></div>
			<div class="wstr__dgt">ČUVA VAŠU TOPLINU</div>
			<div class="wstr__dsl"><span class="wstr__dbr">3</span><span class="wstr__dsi"><?php echo $tr_svg( $tr_ik['sloj'], 22 ); ?></span><div><strong>Pamučna vata</strong><p>Zadržava sloj mirnog zraka, pa toplina koju stvara tijelo ostaje uz vas.</p></div></div>
			<div class="wstr__dsl"><span class="wstr__dbr">4</span><span class="wstr__dsi"><?php echo $tr_svg( $tr_ik['plamen'], 22 ); ?></span><div><strong>Debela šerpa flis podstava</strong><p>Mekana uz kožu. Toplina cijeli dan bez glomaznih dodatnih slojeva.</p></div></div>
			<div class="wstr__dgv wstr__dgv--vi"><span><?php echo $tr_svg( $tr_ik['osoba'], 18 ); ?> VI</span><em>toplo, suho, udobno</em></div>
		</div>
	</div>
</section>

<!-- 3. -17 C: citat + fotografija -->
<section class="wstr__s wstr__s--bg">
	<div class="wstr__v wstr__dva wstr__dva--rev">
		<div class="wstr__media"><img src="<?php echo esc_url( $tr_u . 'noriks-trousers-minus17.webp' ); ?>" alt="Kupkinja u NORIKS zimskim hlačama na snijegu kod konjušnice" loading="eager" decoding="async"></div>
		<div>
			<div class="wstr__kicker">ISPROBANO NA HLADNOĆI</div>
			<div class="wstr__temp">−17 °C</div>
			<h2 class="wstr__h2">Toplo i kad je <em>vani ledeno</em></h2>
			<blockquote class="wstr__cit">
				<span class="wstr__citi"><?php echo $tr_svg( $tr_ik['citat'], 22 ); ?></span>
				<p>„Nosim ih svako jutro i svaku večer dok brinem o konjima. Nikad mi nije hladno, ni u najhladnijoj zimi. Isprobala sam ih na −17 °C i bilo mi je toplo i ugodno.“</p>
				<cite>Lana W. · uzgajivačica konja</cite>
			</blockquote>
			<p class="wstr__p">Upravo za takva jutra hlače su i napravljene: za štalu, dvorište, šetnju i obalu – svugdje gdje stojite ili radite vani dok vas hladnoća pokušava probiti.</p>
			<p class="wstr__z">Bez termo rublja, bez slojeva – samo tople noge.</p>
		</div>
	</div>
</section>

<!-- 4. Nasa prica -->
<section class="wstr__s">
	<div class="wstr__v wstr__dva">
		<div class="wstr__media"><img src="<?php echo esc_url( $tr_u . 'noriks-trousers-prica.webp' ); ?>" alt="Zadovoljan kupac leži na NORIKS zimskoj odjeći s flis podstavom" loading="eager" decoding="async"></div>
		<div>
			<div class="wstr__kicker">NAŠA PRIČA</div>
			<h2 class="wstr__h2">Napravljene za <em>pravu zimu</em></h2>
			<p class="wstr__p">Sve je počelo jednostavnim problemom: hladnoćom zimi uz vodu, a ništa na tržištu nije stvarno zadržavalo hladnoću vani. Zato su napravljene hlače koje to rade.</p>
			<p class="wstr__p">Krojene su za vrijeme kakvo stvarno imamo – sivo, vlažno, vjetrovito i hladno. Svaki par isproban je u stvarnim uvjetima s kojima se kupci susreću, a ne u blagoj predodžbi o „hladnom“.</p>
			<p class="wstr__p">Nose ih jahači, plivači, vlasnici pasa, poljoprivrednici i mnogi kojima je jednostavno uvijek hladno. Čitamo svako mišljenje, a proizvod je zbog njih sve bolji.</p>
			<div class="wstr__cinj">
				<div><span class="wstr__ci"><?php echo $tr_svg( $tr_ik['sloj'], 20 ); ?></span><strong>4 sloja</strong><small>protiv vjetra i kiše</small></div>
				<div><span class="wstr__ci"><?php echo $tr_svg( $tr_ik['ravnalo'], 20 ); ?></span><strong>4 duljine</strong><small>nogavice, od 69 do 86 cm</small></div>
				<div><span class="wstr__ci"><?php echo $tr_svg( $tr_ik['ljudi'], 20 ); ?></span><strong>120.000</strong><small>zadovoljnih kupaca</small></div>
			</div>
		</div>
	</div>
</section>

<!-- 5. Stvarna misljenja -->
<section class="wstr__s wstr__s--bg">
	<div class="wstr__v">
		<div class="wstr__kicker wstr__c">STVARNA MIŠLJENJA</div>
		<h2 class="wstr__h2 wstr__c">Tople noge, <em>što god radili vani</em></h2>
		<div class="wstr__stat">
			<div><span class="wstr__ci"><?php echo $tr_svg( $tr_ik['ljudi'], 20 ); ?></span><strong>120.000</strong><small>zadovoljnih kupaca</small></div>
			<div><span class="wstr__ci"><?php echo $tr_svg( $tr_ik['zvijezda'], 20 ); ?></span><strong>4,8 / 5</strong><small>prosječna ocjena</small></div>
			<div><span class="wstr__ci"><?php echo $tr_svg( $tr_ik['poruka'], 20 ); ?></span><strong>1.081</strong><small>recenzija kupaca</small></div>
		</div>
		<div class="wstr__tabs" role="tablist">
			<?php foreach ( $tr_kat as $k => $n ) : ?>
				<button type="button" class="wstr__tab<?php echo 'sve' === $k ? ' is-on' : ''; ?>" data-k="<?php echo esc_attr( $k ); ?>"><?php echo esc_html( $n ); ?></button>
			<?php endforeach; ?>
		</div>
		<div class="wstr__karw">
			<div class="wstr__kar">
				<?php foreach ( $tr_mnenja as $m ) : ?>
					<div class="wstr__r" data-k="<?php echo esc_attr( $m[0] ); ?>">
						<span class="wstr__zv">★★★★★</span>
						<p>„<?php echo esc_html( $m[2] ); ?>“</p>
						<div class="wstr__ri"><span class="wstr__av"><?php echo esc_html( mb_substr( $m[3], 0, 1 ) ); ?></span><div><strong><?php echo esc_html( $m[3] ); ?></strong><small><?php echo esc_html( $m[1] ); ?></small></div></div>
					</div>
				<?php endforeach; ?>
			</div>
			<button type="button" class="wstr__pus wstr__pus--l" aria-label="Prethodno">&#8249;</button>
			<button type="button" class="wstr__pus wstr__pus--d" aria-label="Sljedeće">&#8250;</button>
		</div>
	</div>
</section>

<!-- 6. Preporucuju ih strucnjaci -->
<section class="wstr__s">
	<div class="wstr__v">
		<div class="wstr__kicker wstr__c">PREPORUČUJU IH ONI KOJI ŽIVE NA HLADNOĆI</div>
		<h2 class="wstr__h2 wstr__c">Oni koji su vani svaki dan <em>ih preporučuju</em></h2>
		<div class="wstr__ek">
			<div class="wstr__ekk">
				<div class="wstr__ekm"><img src="<?php echo esc_url( $tr_u . 'noriks-trousers-strucnjak-1.webp' ); ?>" alt="Timariteljica konja u NORIKS zimskim hlačama s konjem u štali" loading="eager" decoding="async"></div>
				<div class="wstr__ekt">
					<span class="wstr__ekr">Međunarodna timariteljica konja</span>
					<p>„Brinem o konjima jahača koji se natječu diljem Europe, po svakom vremenu. Na ledeno jutro posegnem upravo za ovim hlačama – dovoljno su tople da stojim na hladnoći, a i dalje se mogu slobodno kretati i raditi.“</p>
				</div>
			</div>
			<div class="wstr__ekk">
				<div class="wstr__ekm"><img src="<?php echo esc_url( $tr_u . 'noriks-trousers-strucnjak-2.webp' ); ?>" alt="Plivačica u ledenoj vodi na zaleđenom jezeru" loading="eager" decoding="async"></div>
				<div class="wstr__ekt">
					<span class="wstr__ekr">Maratonska plivačica u ledenoj vodi</span>
					<p>„Čim izađete iz vode, tijelo se bori da se ponovno ugrije. Kad navučem ove hlače, ugrijem se puno brže nego ikad s ručnicima i slojevima odjeće.“</p>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- 7. Usporedba -->
<section class="wstr__s wstr__s--bg">
	<div class="wstr__v">
		<div class="wstr__kicker wstr__c">USPOREDBA</div>
		<h2 class="wstr__h2 wstr__c">Bolji kroj, bolje značajke – <em>pogledajte razliku</em></h2>
		<p class="wstr__p wstr__c">Zašto NORIKS zimske hlače nude bolju kvalitetu, kroj i zaštitu od običnih podstavljenih hlača.</p>
		<div class="wstr__tw">
			<table class="wstr__t">
				<thead><tr><th></th><th class="wstr__tn">NORIKS</th><th>Ostali</th></tr></thead>
				<tbody>
				<?php
				foreach ( array(
					array( 'Otporne na vremenske uvjete', 'Samo vodoodbojne' ),
					array( 'Europske veličine', 'Krojene za azijsko tržište (sitne veličine)' ),
					array( 'Kvalitetna izrada', 'Loši šavovi, viseći konci, nejednak kroj' ),
					array( 'Više duljina nogavice', 'Jedna duljina za sve (kratke)' ),
					array( 'Kvalitetni materijali', 'Jeftine, tanke tkanine' ),
					array( 'Vodoodbojni džepovi sprijeda i straga', 'Nisu vodoodbojni, bez stražnjeg džepa' ),
				) as $red ) {
					echo '<tr><th>' . esc_html( $red[0] ) . '</th><td class="wstr__tn"><span class="wstr__ok">' . $tr_svg( $tr_ik['da'], 13 ) . '</span></td><td><span class="wstr__x">' . $tr_svg( $tr_ik['ne'], 12 ) . '</span> ' . esc_html( $red[1] ) . '</td></tr>';
				}
				?>
				</tbody>
			</table>
		</div>
	</div>
</section>

<section class="wstr__s npg-s"><?php $npg = array( 'izdelek' => 'NORIKS zimske hlače', 'barva' => '#1c2a3e' ); include __DIR__ . '/noriks-pogoji.php'; ?></section>

</div>
<style>
.wstr{color:#16202e;font-family:inherit}
.wstr__s{padding:72px 0;background:#fff}.wstr__s.wstr__s--bg{background:#eef1f6}
.wstr__v{width:100%;max-width:1240px;margin:0 auto;padding:0 24px;box-sizing:border-box}
.wstr__c{text-align:center}
.wstr__kicker{display:inline-flex;align-items:center;gap:10px;font-size:13px;letter-spacing:1.4px;text-transform:uppercase;color:#2c4566;margin:0 0 10px;font-weight:800}
.wstr__kicker::before{content:"";width:26px;height:2px;background:#1c2a3e;border-radius:2px}
.wstr__kicker.wstr__c{display:flex;justify-content:center}
.wstr__h2{font-size:clamp(26px,3vw,36px);font-weight:800;line-height:1.2;margin:0 0 16px;color:#111b29}.wstr__h2 em{font-style:italic;color:#2c4566}
.wstr__h3{font-size:22px;font-weight:800;line-height:1.3;margin:0 0 14px;color:#111b29}.wstr__h3 em{font-style:italic;color:#2c4566}
.wstr__p{font-size:16px;line-height:1.65;color:#3f4a5a;margin:0 0 14px}
.wstr__p.wstr__c{max-width:none}
.wstr__z{font-weight:800;font-size:17px;color:#111b29;margin:16px 0 0;padding-left:14px;border-left:3px solid #1c2a3e}
.wstr__dva{display:grid;grid-template-columns:1fr 1fr;gap:56px;align-items:center}.wstr__dva>div{min-width:0}
.wstr__dva--rev>.wstr__media{order:2}
.wstr__dva--top{margin-top:30px}
.wstr__dva--tab{grid-template-columns:1fr 1fr;align-items:start}
.wstr__media{border-radius:18px;overflow:hidden;box-shadow:0 14px 36px rgba(20,35,60,.14);aspect-ratio:4/5;background:#dfe5ee}
.wstr__media--kv{aspect-ratio:1/1;background:#ececec}
.wstr__media img,.wstr__media video{width:100%;height:100%;object-fit:cover;display:block}
.wstr__usp{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin:18px 0}
.wstr__uk{background:#fff;border-radius:16px;padding:22px;box-shadow:0 6px 20px rgba(20,35,60,.08);position:relative}
.wstr__uk strong{display:block;font-size:15.5px;margin:10px 0 10px;color:#111b29}
.wstr__uk p{margin:10px 0 0;font-size:14.5px;line-height:1.55;color:#4a5566}
.wstr__uk--da{background:#1c2a3e}.wstr__uk--da strong,.wstr__uk--da p{color:#fff}
.wstr__uki{width:34px;height:34px;border-radius:50%;background:#e3e9f2;color:#1c2a3e;display:inline-flex;align-items:center;justify-content:center}
.wstr__uki--ne{background:#fbe5e2;color:#c0392b}
.wstr__uk--da .wstr__uki{background:#fff}
.wstr__crte{display:flex;flex-direction:column;gap:4px}.wstr__crte i{display:block;height:6px;border-radius:4px;background:#cfd8e4}
.wstr__uk--da .wstr__crte i{background:#c9d6e8}
.wstr__nap{font-size:14px;line-height:1.55;color:#5b6676;margin:0;background:#f3f5f9;border-radius:12px;padding:12px 16px}
.wstr__dg{background:#fff;border-radius:18px;box-shadow:0 14px 36px rgba(20,35,60,.12);overflow:hidden;padding-bottom:4px}
.wstr__dgv{display:flex;justify-content:space-between;align-items:center;background:#1c2a3e;color:#fff;padding:14px 20px;font-size:13px}
.wstr__dgv span{display:inline-flex;align-items:center;gap:8px;font-weight:800;letter-spacing:1.2px}
.wstr__dgv em{font-style:normal;opacity:.85}
.wstr__dgv--vi{background:#f4efe4;color:#3b3326;margin-top:12px}
.wstr__dgt{text-align:center;font-size:12px;letter-spacing:1.4px;font-weight:800;color:#2c4566;margin:16px 0 8px}
.wstr__dsl{display:flex;gap:14px;align-items:center;margin:0 16px 10px;border-radius:14px;padding:14px 16px;background:#f5f7fa}
.wstr__dsl strong{display:block;font-size:15.5px;color:#111b29}
.wstr__dsl p{margin:3px 0 0;font-size:14px;line-height:1.5;color:#4a5566}
.wstr__dbr{flex:0 0 28px;height:28px;border-radius:50%;background:#1c2a3e;color:#fff;font-weight:800;font-size:13px;display:flex;align-items:center;justify-content:center}
.wstr__dsi{flex:0 0 44px;height:44px;border-radius:50%;background:#e3e9f2;color:#1c2a3e;display:flex;align-items:center;justify-content:center}
.wstr__dst{position:relative;text-align:center;margin:14px 16px}
.wstr__dst::before{content:"";position:absolute;left:0;right:0;top:50%;border-top:2px dashed #9fb0c6}
.wstr__dst span{position:relative;background:#fff;border:1.5px solid #1c2a3e;border-radius:20px;padding:5px 14px;font-size:12px;font-weight:800;letter-spacing:1.2px;color:#1c2a3e}
.wstr__temp{font-size:clamp(48px,6vw,72px);font-weight:900;line-height:1;color:#1c2a3e;margin:4px 0 10px;letter-spacing:-1px}
.wstr__cit{margin:6px 0 18px;background:#fff;border-radius:16px;padding:22px 24px;box-shadow:0 6px 20px rgba(20,35,60,.08);position:relative}
.wstr__citi{width:40px;height:40px;border-radius:50%;background:#e3e9f2;color:#1c2a3e;display:inline-flex;align-items:center;justify-content:center;margin-bottom:8px}
.wstr__cit p{margin:0 0 10px;font-size:17px;line-height:1.6;font-style:italic;color:#1d2735}
.wstr__cit cite{font-style:normal;font-weight:700;font-size:14px;color:#2c4566}
.wstr__cinj,.wstr__stat{display:grid;grid-template-columns:repeat(3,1fr);gap:14px;margin-top:20px}
.wstr__cinj>div,.wstr__stat>div{background:#fff;border-radius:16px;padding:18px 14px;text-align:center;box-shadow:0 6px 20px rgba(20,35,60,.08)}
.wstr__cinj strong,.wstr__stat strong{display:block;font-size:22px;font-weight:900;color:#1c2a3e;margin-top:8px}
.wstr__cinj small,.wstr__stat small{display:block;font-size:13.5px;color:#5b6676;margin-top:2px}
.wstr__cinj>div{background:#f3f5f9;box-shadow:none}
.wstr__ci{width:44px;height:44px;border-radius:50%;background:#e3e9f2;color:#1c2a3e;display:inline-flex;align-items:center;justify-content:center}
.wstr__stat{margin:26px 0 22px}
.wstr__tabs{display:flex;flex-wrap:wrap;justify-content:center;gap:8px;margin:0 0 22px}
.wstr__tab{border:1.5px solid #c6d1e0;background:#fff;color:#2c4566;border-radius:30px;padding:8px 16px;font-size:14px;font-weight:700;cursor:pointer;font-family:inherit}
.wstr__tab.is-on{background:#1c2a3e;border-color:#1c2a3e;color:#fff}
.wstr__karw{position:relative}
.wstr__kar{display:grid;grid-auto-flow:column;grid-auto-columns:calc((100% - 44px)/3);gap:22px;overflow-x:auto;scroll-snap-type:x mandatory;scrollbar-width:none;padding:4px 2px 10px}
.wstr__kar::-webkit-scrollbar{display:none}
.wstr__r{background:#fff;border-radius:16px;padding:24px;box-shadow:0 6px 20px rgba(20,35,60,.08);scroll-snap-align:start;display:flex;flex-direction:column;transition:transform .2s,box-shadow .2s}
.wstr__r:hover{transform:translateY(-3px);box-shadow:0 12px 28px rgba(20,35,60,.13)}
.wstr__r.is-skrit{display:none}
.wstr__zv{color:#e0a33c;letter-spacing:2px;font-size:17px}
.wstr__r p{flex:1;margin:10px 0 16px;font-size:15.5px;line-height:1.55;color:#2a3442}
.wstr__ri{display:flex;gap:12px;align-items:center}
.wstr__ri strong{display:block;font-size:15px;color:#111b29}.wstr__ri small{font-size:13px;color:#2c4566;font-weight:600}
.wstr__av{width:40px;height:40px;border-radius:50%;background:#1c2a3e;color:#fff;font-weight:800;display:flex;align-items:center;justify-content:center;flex:0 0 40px}
.wstr__pus{position:absolute;top:50%;transform:translateY(-50%);width:44px;height:44px;border-radius:50%;border:0;background:#fff;box-shadow:0 4px 14px rgba(0,0,0,.18);font-size:24px;line-height:44px;cursor:pointer;z-index:2;color:#1c2a3e;padding:0}
.wstr__pus--l{left:-16px}.wstr__pus--d{right:-16px}
.wstr__ek{display:grid;grid-template-columns:1fr 1fr;gap:24px;margin-top:26px}
.wstr__ekk{display:grid;grid-template-columns:44% 1fr;background:#fff;border-radius:18px;overflow:hidden;box-shadow:0 10px 30px rgba(20,35,60,.10);transition:transform .2s}
.wstr__ekk:hover{transform:translateY(-3px)}
.wstr__ekm{aspect-ratio:4/5}.wstr__ekm img{width:100%;height:100%;object-fit:cover;display:block}
.wstr__ekt{padding:26px 24px;display:flex;flex-direction:column;justify-content:center;background:#1c2a3e;color:#fff}
.wstr__ekr{display:inline-block;align-self:flex-start;font-size:12px;letter-spacing:1px;text-transform:uppercase;font-weight:800;background:rgba(255,255,255,.12);border-radius:20px;padding:5px 12px;margin-bottom:14px}
.wstr__ekt p{margin:0;font-size:16px;line-height:1.6;font-style:italic}
.wstr__tw{overflow-x:auto;margin-top:22px;border-radius:16px;box-shadow:0 10px 30px rgba(20,35,60,.10)}
.wstr__t{width:100%;border-collapse:collapse;background:#fff;font-size:15px}
.wstr__t th,.wstr__t td{padding:15px 18px;border-bottom:1px solid #edf0f4;text-align:left;vertical-align:middle}
.wstr__t thead th{background:#1c2a3e!important;color:#fff!important;font-weight:800;font-size:14px;letter-spacing:.6px}
.wstr__t tbody th{font-weight:700;color:#111b29;width:34%}
.wstr__t td{color:#5b6676}
.wstr__t .wstr__tn{text-align:center;width:16%;background:#f3f6fa}
.wstr__t thead .wstr__tn{background:#2c4566!important}
.wstr__ok,.wstr__x{width:24px;height:24px;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;vertical-align:middle}
.wstr__ok{background:#1c2a3e;color:#fff}.wstr__x{background:#fbe5e2;color:#c0392b;margin-right:6px}
@media (max-width:1024px){.wstr__kar{grid-auto-columns:calc((100% - 22px)/2)}.wstr__ek{grid-template-columns:1fr}}
@media (max-width:860px){
.wstr__s{padding:48px 0}
.wstr__dva,.wstr__dva--tab{grid-template-columns:minmax(0,1fr);gap:26px}.wstr__dva--rev>.wstr__media{order:0}
.wstr__usp{grid-template-columns:1fr}
.wstr__kar{grid-auto-columns:86%}
.wstr__pus--l{left:4px}.wstr__pus--d{right:4px}
}
@media (max-width:767px){.wstr__v{padding:0 16px}}
@media (max-width:600px){.wstr__h2{font-size:25px}.wstr__cinj,.wstr__stat{gap:8px}.wstr__cinj>div,.wstr__stat>div{padding:14px 6px}.wstr__cinj strong,.wstr__stat strong{font-size:17px}.wstr__cinj small,.wstr__stat small{font-size:12px}
.wstr__ekk{grid-template-columns:1fr}.wstr__ekm{aspect-ratio:4/3}
.wstr__t{font-size:13px}.wstr__t th,.wstr__t td{padding:11px 8px}.wstr__dsl{margin:0 10px 10px;padding:12px}.wstr__dsi{display:none}}
</style>
<script>
(function(){
	var w=document.querySelector('.wstr');if(!w)return;
	var k=w.querySelector('.wstr__kar');
	w.querySelectorAll('.wstr__pus').forEach(function(b){b.addEventListener('click',function(){var x=k.querySelector('.wstr__r:not(.is-skrit)');var d=x?x.getBoundingClientRect().width+22:300;k.scrollBy({left:b.classList.contains('wstr__pus--l')?-d:d,behavior:'smooth'});});});
	w.querySelectorAll('.wstr__tab').forEach(function(t){t.addEventListener('click',function(){
		w.querySelectorAll('.wstr__tab').forEach(function(o){o.classList.remove('is-on');});t.classList.add('is-on');
		var s=t.getAttribute('data-k');
		k.querySelectorAll('.wstr__r').forEach(function(r){r.classList.toggle('is-skrit',s!=='sve'&&r.getAttribute('data-k')!==s);});
		k.scrollLeft=0;
	});});
})();
</script>
