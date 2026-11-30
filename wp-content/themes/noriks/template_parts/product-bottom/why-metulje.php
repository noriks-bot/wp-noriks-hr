<?php
/**
 * NORIKS kucica za leptire (orto-metulje) - drvena kucica za leptire u obliku kapljice - why sekcije po natancni strukturi originala.
 * Linkana stran (wildvineco.com/products/butterfly-house-teardrop-design-natural-wood-h) je prazna (1 slika, brez opisa);
 * vsebina je z glavne strani istega izdelka v isti trgovini, na katero vodijo oglasi:
 * wildvineco.com/pages/v-wildvine-butterfly-house-pdp-1-buybox-faq-reviews
 *
 * STRUKTURA ORIGINALA:
   0. galerija (4 slike + 2 videa) + izbira paketov, Black Friday odstevalnik, trak (Free Shipping / 90-Day Returns / Secure Checkout / USA Support), "Quick questions" (5 vprasanj) - pri nas galerija + kartice ponud; vprasanja v FAQ (FAQ_HR_metulje.php)
   1. "Backyards Alive With Butterflies" - karusel 7 fotografij/animacij kucice v vrtovih - pri nas karusel 7 medijev (3 slike + 4 videi iz GIF)
   2. "Loved By 10,600+ Gardeners" - karusel 5 kartic mnenj (fotografija + ime + 5 zvezdic + naslov + besedilo) - pri nas karusel 5 kartic s fotografijo (stevilka 10.600 izpuscena, nase 120.000)
   3. "What Makes a Garden Feel Truly Alive" - slika + besedilo - pri nas slika levo, besedilo desno
   4. "Meet the Wooden Butterfly House" - slika + besedilo + 3 ostevilcene tocke + trak pogojev - pri nas slika desno, besedilo levo s 3 tockami v krogcih
   5. "Why ... Holds Up Better" - primerjalna tabela (5 vrstic z ikonami: material, vonj, trajnost, vreme, darilo) s sliko izdelka v glavi - pri nas slika levo + tabela (<table>) desno
   6. "Where ... Looks Best" - besedilo + siroka slika (kolaz 5 vrtov z napisom GARDEN CHARM) - pri nas naslov in besedilo zgoraj, siroka slika cez vsebnik (napis v HR, Higgsfield)
   7. "A Gift That Feels Truly Special" - slika + besedilo + 3 ostevilcene kartice (01/02/03) - pri nas slika levo, besedilo desno + 3 kartice s stevilko
   8. "Why People Love This Tiny House" - 3 krogi statistike (92 % / 81 % / 9/10) - pri nas 3 kartice s krogom (conic-gradient)
   9. "What Your Garden Becomes After You Hang It" - karusel 8 fotografij + 5 prednosti s kljukicami - pri nas karusel 8 fotografij + 5 kartic z ikonami
  10. "90 Days to Fall in Love With It" (90-dnevno jamstvo) - tuje jamstvo, pri nas NORIKS pogoji (30 dana)
  11. "Frequently Asked Questions" (6 vprasanj) - pri nas FAQ v zavihku Informacije o proizvodu (FAQ_HR_metulje.php), mnenja v reviews.php (HR_metulje.php)
   Izpusceno: Black Friday odstevalnik, brezplacni vodic (ponudbe nimamo), posnetek Amazon mnenj (besedila prevedena v HR_metulje.php), tuja znamka.
 * SLIKE: /img/metulje/noriks-metulje-vrt-1..7 (.webp / .mp4 + .jpg), -mnenje-1..5, -zivi-vrt, -prirodno-drvo, -straznja-ploca, -gdje-izgleda (Higgsfield), -poklon (Higgsfield), -postaje-1..8
 * BARVA ORIGINALA: #8bbf72 (zelena - kljukice, krogi statistike in akcenti originala; ozadja sekcij #f3ffed); svetel ton za --bg #f2f8ec, akcent #4f7d3a
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$mt_u  = get_template_directory_uri() . '/img/metulje/';
$mt_ik = array(
	'drvo'    => '<path d="M12 21v-6"/><path d="M12 3c-4 3-6 6-6 9a6 6 0 0 0 12 0c0-3-2-6-6-9z"/><path d="M12 12l-2.5-2M12 15l3-3"/>',
	'nos'     => '<path d="M5 8c2-2 4 2 6 0s4-2 6 0"/><path d="M5 13c2-2 4 2 6 0s4-2 6 0"/><path d="M5 18c2-2 4 2 6 0s4-2 6 0"/>',
	'sat'     => '<circle cx="12" cy="12" r="8.5"/><path d="M12 7.5V12l3 2"/>',
	'kisa'    => '<path d="M7 15a4.5 4.5 0 0 1-.6-8.96A5.5 5.5 0 0 1 17 7a4 4 0 0 1 0 8"/><path d="M8 18l-1 2.5M12 18l-1 2.5M16 18l-1 2.5"/>',
	'poklon'  => '<rect x="3.5" y="9" width="17" height="11.5" rx="1.5"/><path d="M2.5 9h19v-2.5h-19zM12 6.5v14"/><path d="M12 6.5C10 3 6.5 3.5 7.5 6.5M12 6.5c2-3.5 5.5-3 4.5 0"/>',
	'kava'    => '<path d="M4 9h12v5a5 5 0 0 1-5 5H9a5 5 0 0 1-5-5z"/><path d="M16 10.5h1.5a2.5 2.5 0 0 1 0 5H16"/><path d="M8 3.5c-.8 1 .8 2 0 3M12 3.5c-.8 1 .8 2 0 3"/>',
	'cvijet'  => '<circle cx="12" cy="9" r="2.2"/><path d="M12 6.8c0-2 1-3.3 0-3.8-1 .5 0 1.8 0 3.8M14.2 9c2 0 3.3 1 3.8 0-.5-1-1.8 0-3.8 0M9.8 9c-2 0-3.3-1-3.8 0 .5 1 1.8 0 3.8 0M12 11.2c0 2-1 3.3 0 3.8"/><path d="M12 11.5V21M12 17c-2-2-4-2-5-1.5M12 18.5c2-2 4-2 5-1.5"/>',
	'kuka'    => '<path d="M12 3v6"/><path d="M12 9a3 3 0 1 1-3 3"/><path d="M7 21h10"/><path d="M12 15v6"/>',
	'list'    => '<path d="M6 20c-1-4 0-10 6-13 3-1.5 6-1.5 7-1.5 0 1.5-.5 5-2.5 8-3 4.5-8 6-10.5 6.5"/><path d="M6 20c2.5-4.5 5.5-7.5 9-10"/>',
	'kamion'  => '<path d="M3 6h11v9H3z"/><path d="M14 9h4l3 3v3h-7z"/><circle cx="7" cy="17.5" r="1.8"/><circle cx="17" cy="17.5" r="1.8"/>',
	'da'      => '<path d="M5 12.5l4.5 4.5L19 7.5"/>',
	'ne'      => '<path d="M7 7l10 10M17 7L7 17"/>',
);
$mt_svg = function ( $d, $s = 24 ) {
	return '<svg viewBox="0 0 24 24" width="' . (int) $s . '" height="' . (int) $s . '" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $d . '</svg>';
};
?>
<div class="wsmt">

<section class="wsmt__s wsmt__s--bg"><div class="wsmt__v">
	<div class="wsmt__kicker wsmt__c">Vrtovi puni života</div>
	<h2 class="wsmt__h2 wsmt__c">Dvorišta <em>puna leptira</em></h2>
	<p class="wsmt__p wsmt__c">Ovako NORIKS kućica za leptire izgleda u stvarnim vrtovima – na stupu, ogradi ili među cvijećem.</p>
	<div class="wsmt__kar">
		<?php
		for ( $i = 1; $i <= 7; $i++ ) {
			if ( in_array( $i, array( 2, 4, 6, 7 ), true ) ) {
				echo '<figure class="wsmt__km"><video autoplay muted loop playsinline webkit-playsinline preload="metadata" poster="' . esc_url( $mt_u . 'noriks-metulje-vrt-' . $i . '.jpg' ) . '" aria-label="Leptir na NORIKS kućici za leptire u vrtu"><source src="' . esc_url( $mt_u . 'noriks-metulje-vrt-' . $i . '.mp4' ) . '" type="video/mp4"></video></figure>';
			} else {
				echo '<figure class="wsmt__km"><img src="' . esc_url( $mt_u . 'noriks-metulje-vrt-' . $i . '.webp' ) . '" alt="NORIKS drvena kućica za leptire u vrtu s cvijećem" decoding="async"></figure>';
			}
		}
		?>
	</div>
	<p class="wsmt__z wsmt__zc">Objesite je jednom – i vrt dobiva novu, živu točku.</p>
</div></section>

<section class="wsmt__s"><div class="wsmt__v">
	<div class="wsmt__kicker wsmt__c">Iskustva kupaca</div>
	<h2 class="wsmt__h2 wsmt__c">Ocjena <em>4,8 / 5</em> – vole je vrtlari</h2>
	<p class="wsmt__p wsmt__c">Više od 120.000 kupaca vjeruje NORIKS-u. Evo što kažu oni kojima kućica već visi u vrtu.</p>
	<div class="wsmt__rv">
		<?php
		foreach ( array(
			array( 1, 'Karmen L.', 'Prvo što gosti primijete', 'Prvo što gosti primijete kad uđu u dvorište. Prije sam imala dvije plastične kućice i nijedna nije izdržala dulje od sezone. Ova je vani od proljeća i još izgleda kao nova.' ),
			array( 2, 'Jelena H.', 'Jednostavan poklon, veliki pogodak', 'Kupila sam je mami za Majčin dan. Ima vrt desetljećima i zapravo ima sve. Objesila ju je uz gredicu i sad mi svaki tjedan šalje fotografije posudice.' ),
			array( 3, 'Biserka M.', 'Visi mirno i na vjetru', 'Bojala sam se da će se ljuljati za vjetrovitih dana, ali oblik kapljice radi ono što piše. Nakon šest mjeseci drvo lijepo stari i ništa se nije iskrivilo.' ),
			array( 4, 'Mihael V.', 'Napunite posudicu i dolaze', 'Počeo sam stavljati malo vlažnog pijeska i vode u posudicu kako piše u uputama i sad mi nekoliko puta tjedno svrate mali leptiri. Dobra cijena za ono što dobijete.' ),
			array( 5, 'Lidija S.', 'Stvarno lijep komad za vrt', 'Cijenim što proizvod nije prenapuhan. Ovo je stvarno lijep komad za vrt, a posudica je zgodan i koristan dodatak – točno ono što sam htjela.' ),
		) as $r ) {
			echo '<div class="wsmt__r"><div class="wsmt__rf"><img src="' . esc_url( $mt_u . 'noriks-metulje-mnenje-' . (int) $r[0] . '.webp' ) . '" alt="' . esc_attr( 'NORIKS kućica za leptire u vrtu kupca ' . $r[1] ) . '" decoding="async"></div><div class="wsmt__rb"><div class="wsmt__rh"><span class="wsmt__av">' . esc_html( mb_substr( $r[1], 0, 1 ) ) . '</span><div><strong>' . esc_html( $r[1] ) . '</strong><span class="wsmt__ver">' . $mt_svg( $mt_ik['da'], 12 ) . ' Provjereni kupac</span></div><span class="wsmt__zv">★★★★★</span></div><h3>' . esc_html( $r[2] ) . '</h3><p>' . esc_html( $r[3] ) . '</p></div></div>';
		}
		?>
	</div>
</div></section>

<section class="wsmt__s wsmt__s--bg"><div class="wsmt__v wsmt__dva">
	<div class="wsmt__media"><img src="<?php echo esc_url( $mt_u . 'noriks-metulje-zivi-vrt.webp' ); ?>" alt="Vrt s cvjetnim gredicama, posudama i travnjakom" decoding="async"></div>
	<div>
		<div class="wsmt__kicker">Pokret u vrtu</div>
		<h2 class="wsmt__h2">Što vrt čini <em>zaista živim</em></h2>
		<p class="wsmt__p">Vrt možete ispuniti cvijećem, svake sezone posaditi nešto novo i dodati boju u svaki kutak – a i dalje osjećati da nešto nedostaje.</p>
		<p class="wsmt__p"><strong>Vrt oživljava pokret.</strong> Cvijeće mu daje boju, ali nježno lepršanje leptira je ono što prostor čini mjestom na kojem se događa nešto lijepo.</p>
		<p class="wsmt__p">Vrt s leptirima ne izgleda samo ljepše. Osjeća se drugačije – mirnije, toplije i življe, svako jutro iznova.</p>
		<p class="wsmt__z">Osjeća se kao da diše.</p>
	</div>
</div></section>

<section class="wsmt__s"><div class="wsmt__v wsmt__dva wsmt__dva--rev">
	<div class="wsmt__media"><img src="<?php echo esc_url( $mt_u . 'noriks-metulje-prirodno-drvo.webp' ); ?>" alt="NORIKS drvena kućica za leptire visi na kuki uz ogradu" decoding="async"></div>
	<div>
		<div class="wsmt__kicker">Upoznajte NORIKS kućicu za leptire</div>
		<h2 class="wsmt__h2">Pravo drvo, <em>prirodno lijepo</em></h2>
		<p class="wsmt__p">Kućica je izrezana od <strong>punog, neobrađenog tvrdog drva</strong> i glatko izbrušena, bez boje i laka koji bi prekrili prirodne godove. Jednostavna, iskrena ljepota koju osjetite čim je uzmete u ruke.</p>
		<p class="wsmt__p">Nema mirisa kemikalija, nema sjajnog premaza i nema boje koja puca i ljušti se nakon jedne sezone vani – samo toplo, prirodno drvo koje se uklopi u vrt kao da je oduvijek tamo. Objesite je uz gredice, ogradu ili na nisku granu i postaje dio pogleda.</p>
		<ol class="wsmt__nl">
			<li><span class="wsmt__nb">1</span><div><strong>Spremna za nekoliko sekundi, bez sastavljanja.</strong> Iz kutije je odmah spremna za vješanje – na granu ili kuku – i odmah uživate.</div></li>
			<li><span class="wsmt__nb">2</span><div><strong>Stane na mali balkon jednako kao u veliko dvorište.</strong> Imate li hektar ili samo jednu ogradu, za nju uvijek postoji savršeno mjesto.</div></li>
			<li><span class="wsmt__nb">3</span><div><strong>Uživanje bez truda.</strong> Objesite je jednom i uživajte sezonu za sezonom. Bez ponovnog lakiranja i sezonskog čišćenja – samo malo svježe vode u posudici s vremena na vrijeme.</div></li>
		</ol>
	</div>
</div></section>

<section class="wsmt__s wsmt__s--bg"><div class="wsmt__v">
	<div class="wsmt__kicker wsmt__c">Usporedba</div>
	<h2 class="wsmt__h2 wsmt__c">Zašto NORIKS kućica <em>traje dulje</em></h2>
	<div class="wsmt__cmp">
		<div class="wsmt__cmpimg"><img src="<?php echo esc_url( $mt_u . 'noriks-metulje-straznja-ploca.webp' ); ?>" alt="NORIKS kućica za leptire s otvorenom stražnjom pločom za čišćenje" decoding="async"></div>
		<div class="wsmt__tw"><table class="wsmt__t">
			<thead><tr><th></th><th class="wsmt__tn">NORIKS</th><th>Ostale kućice</th></tr></thead>
			<tbody>
				<?php
				foreach ( array(
					array( 'drvo', 'Materijal', 'Puno, neobrađeno tvrdo drvo', 'Obojeni MDF, tanki bor ili plastika' ),
					array( 'nos', 'Miris', 'Nikakav', 'Često miris boje ili kemikalija' ),
					array( 'sat', 'Trajnost', 'Napravljena da traje godinama', 'Iskrivi se ili raspadne za jednu sezonu' ),
					array( 'kisa', 'Otpornost na vrijeme', 'Oblik kapljice odbija vjetar i kišu', 'Ravne ploče hvataju vjetar, boja puca i ljušti se' ),
					array( 'poklon', 'Za poklon', 'Izgleda kao pravi poklon, ne kao sitnica', 'Obično samo u foliji' ),
				) as $t ) {
					echo '<tr><th scope="row"><span class="wsmt__ti">' . $mt_svg( $mt_ik[ $t[0] ], 18 ) . '</span>' . esc_html( $t[1] ) . '</th><td class="wsmt__tn"><span class="wsmt__da">' . $mt_svg( $mt_ik['da'], 14 ) . '</span>' . esc_html( $t[2] ) . '</td><td><span class="wsmt__ne">' . $mt_svg( $mt_ik['ne'], 14 ) . '</span>' . esc_html( $t[3] ) . '</td></tr>';
				}
				?>
			</tbody>
		</table></div>
	</div>
</div></section>

<section class="wsmt__s"><div class="wsmt__v">
	<div class="wsmt__kicker wsmt__c">Gdje je objesiti</div>
	<h2 class="wsmt__h2 wsmt__c">Gdje NORIKS kućica <em>izgleda najljepše</em></h2>
	<div class="wsmt__dvp">
		<p class="wsmt__p">Svaki vrt je malo drugačiji. Neki imaju veliko sjenovito stablo, neki ogradu trijema, a neki ugodan balkon. <strong>NORIKS kućica se uklopi u ono što već imate.</strong></p>
		<p class="wsmt__p">Objesite je gdje već volite boraviti vani – i postaje <strong>prirodan dio pogleda</strong>, na stupu s kukom, na ogradi, pod pergolom ili na grani.</p>
	</div>
	<div class="wsmt__wide"><img src="<?php echo esc_url( $mt_u . 'noriks-metulje-gdje-izgleda.webp' ); ?>" alt="NORIKS kućica za leptire na stupu, ogradi, grani i pod pergolom – šarm vrta" decoding="async"></div>
</div></section>

<section class="wsmt__s wsmt__s--bg"><div class="wsmt__v">
	<div class="wsmt__dva">
		<div class="wsmt__media"><img src="<?php echo esc_url( $mt_u . 'noriks-metulje-poklon.webp' ); ?>" alt="Žena se raduje poklonu – NORIKS kućici za leptire u ukrasnoj kutiji" decoding="async"></div>
		<div>
			<div class="wsmt__kicker">Poklon koji se pamti</div>
			<h2 class="wsmt__h2">Poklon koji je <em>zaista poseban</em></h2>
			<p class="wsmt__p"><strong>Za osobu koja već ima sve – osim ovoga.</strong> Odabrati poklon za nekoga tko voli svoj vrt nije uvijek lako. Već ima alat, tegle i biljke koje želi.</p>
			<p class="wsmt__p">NORIKS kućica za leptire je nešto drugo: mala, od pravog drva i savršeno pristaje u prostor koji ta osoba već voli.</p>
			<p class="wsmt__p">Bez baterija i bez kompliciranih uputa – samo poklon koji je <strong>spreman za vješanje i uživanje</strong>.</p>
		</div>
	</div>
	<div class="wsmt__grid wsmt__g3">
		<?php
		foreach ( array(
			array( '01', 'Za roditelja ili baku i djeda kojima je teško nešto kupiti', 'Uklopi se u nešto što već vole, pa nema nagađanja.' ),
			array( '02', 'Za useljenje ili novi vrt', 'Pokazuje da ste primijetili što grade vani – i lijep je način da se novi vrt dočeka.' ),
			array( '03', 'Za sebe, iskreno', 'Mnogi prvu kupe za svoj vrt, a onda uzmu i drugu za nekoga dragog.' ),
		) as $k ) {
			echo '<div class="wsmt__k wsmt__kn"><span class="wsmt__num">' . esc_html( $k[0] ) . '</span><h3>' . esc_html( $k[1] ) . '</h3><p>' . esc_html( $k[2] ) . '</p></div>';
		}
		?>
	</div>
</div></section>

<section class="wsmt__s"><div class="wsmt__v">
	<div class="wsmt__kicker wsmt__c">U brojkama</div>
	<h2 class="wsmt__h2 wsmt__c">Zašto ljudi vole <em>ovu malu kućicu</em></h2>
	<div class="wsmt__grid wsmt__g3">
		<?php
		foreach ( array(
			array( 92, '92 %', 'kaže da je to najljepši komad u njihovom vrtu' ),
			array( 81, '81 %', 'kupilo ju je kao poklon' ),
			array( 90, '9/10', 'kaže da uživo izgleda još ljepše nego na fotografijama' ),
		) as $s ) {
			echo '<div class="wsmt__k wsmt__stat"><div class="wsmt__ring" style="--p:' . (int) $s[0] . '"><span>' . esc_html( $s[1] ) . '</span></div><p>' . esc_html( $s[2] ) . '</p></div>';
		}
		?>
	</div>
	<p class="wsmt__z wsmt__zc">Pridružite se tisućama koji je već imaju.</p>
</div></section>

<section class="wsmt__s wsmt__s--bg"><div class="wsmt__v">
	<div class="wsmt__kicker wsmt__c">Nakon što je objesite</div>
	<h2 class="wsmt__h2 wsmt__c">Što vaš vrt <em>postaje</em></h2>
	<p class="wsmt__p wsmt__c">Vrt u kojem ćete htjeti zastati i uživati, a ne samo proći pokraj njega.</p>
	<div class="wsmt__kar wsmt__kar--v">
		<?php
		$mt_alt = array( 'Muškarac vješa NORIKS kućicu za leptire na stup u vrtu', 'NORIKS kućica za leptire među lončanicama', 'NORIKS kućica za leptire na drvenoj terasi', 'NORIKS kućica za leptire zapakirana u kutiji', 'NORIKS kućica za leptire na balkonu', 'Žena zalijeva cvijeće pokraj NORIKS kućice za leptire', 'Muškarac vješa NORIKS kućicu za leptire na drveni stup', 'Leptir lastin rep pije vodu iz posudice NORIKS kućice' );
		for ( $i = 1; $i <= 8; $i++ ) {
			echo '<figure class="wsmt__km"><img src="' . esc_url( $mt_u . 'noriks-metulje-postaje-' . $i . '.webp' ) . '" alt="' . esc_attr( $mt_alt[ $i - 1 ] ) . '" decoding="async"></figure>';
		}
		?>
	</div>
	<div class="wsmt__grid wsmt__g5">
		<?php
		foreach ( array(
			array( 'kava', 'Novi jutarnji ritual', 'Izađite van s kavom i pogledajte tko je svratio.' ),
			array( 'cvijet', 'Vrt u kojem svi žele sjediti', 'Cvijeće uokolo, šarmantna kućica u vidokrugu i mjesto na kojem se gosti rado zadrže.' ),
			array( 'kuka', 'Objesite je gotovo bilo gdje', 'Stup ograde, grana, kuka na terasi ili ograda balkona – svugdje pristaje.' ),
			array( 'poklon', 'Poklon za cijelu godinu', 'Za blagdane, useljenje ili rođendan nekoga tko voli vrt – stiže spremna za darivanje.' ),
			array( 'list', 'Ništa za održavati', 'Objesite je jednom. Vrt radi ostalo.' ),
		) as $k ) {
			echo '<div class="wsmt__k"><span class="wsmt__ki">' . $mt_svg( $mt_ik[ $k[0] ], 26 ) . '</span><h3>' . esc_html( $k[1] ) . '</h3><p>' . esc_html( $k[2] ) . '</p></div>';
		}
		?>
	</div>
</div></section>

<section class="wsmt__s npg-s"><?php $npg = array( 'izdelek' => 'NORIKS kućicu za leptire', 'barva' => '#8bbf72' ); include __DIR__ . '/noriks-pogoji.php'; ?></section>

</div>
<style>
.wsmt{color:#1f2a1a;font-family:inherit}
.wsmt__s{padding:72px 0;background:#fff}.wsmt__s.wsmt__s--bg{background:#f2f8ec}
.wsmt__v{width:100%;max-width:1240px;margin:0 auto;padding:0 24px;box-sizing:border-box}
.wsmt__c{text-align:center}
.wsmt__kicker{display:inline-flex;align-items:center;gap:10px;font-size:13px;letter-spacing:1.4px;text-transform:uppercase;color:#4f7d3a;margin:0 0 10px;font-weight:800}
.wsmt__kicker::before{content:"";width:26px;height:2px;background:#8bbf72;border-radius:2px}
.wsmt__kicker.wsmt__c{display:flex;justify-content:center}
.wsmt__h2{font-size:clamp(26px,3vw,36px);font-weight:800;line-height:1.2;margin:0 0 16px;color:#1c2b15}.wsmt__h2 em{font-style:italic;color:#4f7d3a}
.wsmt__p{font-size:16px;line-height:1.65;color:#435039;margin:0 0 14px}
.wsmt__z{font-weight:800;font-size:17px;color:#1c2b15;margin:16px 0 0;padding-left:14px;border-left:3px solid #8bbf72}
.wsmt__zc{text-align:center;border-left:0;padding-left:0;margin-top:26px}
.wsmt__dva{display:grid;grid-template-columns:1fr 1fr;gap:56px;align-items:center}.wsmt__dva>div{min-width:0}
.wsmt__dva--rev>.wsmt__media{order:2}
.wsmt__media{border-radius:18px;overflow:hidden;box-shadow:0 14px 36px rgba(60,90,40,.14);aspect-ratio:4/5;background:#e3efd9}
.wsmt__media img{width:100%;height:100%;object-fit:cover;display:block}
.wsmt__kar{display:grid;grid-auto-flow:column;grid-auto-columns:calc((100% - 54px)/4);gap:18px;overflow-x:auto;scroll-snap-type:x mandatory;scrollbar-width:thin;margin-top:26px;padding-bottom:8px}
.wsmt__km{margin:0;border-radius:16px;overflow:hidden;aspect-ratio:1/1;box-shadow:0 8px 22px rgba(60,90,40,.12);background:#e3efd9;scroll-snap-align:start}
.wsmt__kar--v .wsmt__km{aspect-ratio:3/4}
.wsmt__km img,.wsmt__km video{width:100%;height:100%;object-fit:cover;display:block}
.wsmt__rv{display:grid;grid-auto-flow:column;grid-auto-columns:calc((100% - 44px)/3);gap:22px;overflow-x:auto;scroll-snap-type:x mandatory;scrollbar-width:thin;margin-top:26px;padding-bottom:8px;align-items:stretch}
.wsmt__r{background:#fff;border-radius:16px;overflow:hidden;box-shadow:0 8px 24px rgba(60,90,40,.10);scroll-snap-align:start;min-width:0;display:flex;flex-direction:column;margin:2px 0 10px}
.wsmt__rf{aspect-ratio:4/3;background:#e3efd9}.wsmt__rf img{width:100%;height:100%;object-fit:cover;display:block}
.wsmt__rb{padding:20px 22px 24px}
.wsmt__rh{display:flex;align-items:center;gap:12px;margin:0 0 12px}.wsmt__rh>div{flex:1;min-width:0}
.wsmt__rh strong{display:block;font-size:16px;color:#1c2b15}
.wsmt__av{width:42px;height:42px;border-radius:50%;background:#e3efd9;color:#4f7d3a;font-weight:800;font-size:18px;display:flex;align-items:center;justify-content:center;flex:0 0 42px}
.wsmt__ver{display:inline-flex;align-items:center;gap:4px;font-size:13px;font-weight:700;color:#4f7d3a}
.wsmt__ver svg{background:#4f7d3a;color:#fff;border-radius:50%;padding:2px}
.wsmt__zv{color:#f5b301;letter-spacing:1px;font-size:15px}
.wsmt__r h3{font-size:17px;font-weight:800;margin:0 0 6px;color:#1c2b15}
.wsmt__r p{margin:0;font-size:15.5px;line-height:1.55;color:#435039}
.wsmt__nl{list-style:none;margin:18px 0 0;padding:0;display:flex;flex-direction:column;gap:14px}
.wsmt__nl li{display:flex;gap:14px;align-items:flex-start;background:#f2f8ec;border-radius:14px;padding:16px 18px;font-size:15.5px;line-height:1.55;color:#435039}
.wsmt__nl strong{color:#1c2b15}
.wsmt__nb{flex:0 0 34px;width:34px;height:34px;border-radius:50%;background:#4f7d3a;color:#fff;font-weight:800;font-size:15px;display:flex;align-items:center;justify-content:center}
.wsmt__cmp{display:grid;grid-template-columns:0.8fr 1.6fr;gap:40px;align-items:center;margin-top:26px}
.wsmt__cmpimg{border-radius:18px;overflow:hidden;box-shadow:0 14px 36px rgba(60,90,40,.14);background:#fff}
.wsmt__cmpimg img{width:100%;height:auto;display:block}
.wsmt__tw{overflow-x:auto;border-radius:16px;box-shadow:0 8px 24px rgba(60,90,40,.10);background:#fff}
.wsmt__t{width:100%;border-collapse:collapse;font-size:15.5px;line-height:1.45;min-width:560px}
.wsmt__t th,.wsmt__t td{padding:16px 18px;text-align:left;vertical-align:middle;border-bottom:1px solid #e6eee0}
.wsmt__t tbody tr:last-child th,.wsmt__t tbody tr:last-child td{border-bottom:0}
.wsmt__t thead th{font-size:15px;font-weight:800;color:#1c2b15;background:#fff}
.wsmt__t thead th.wsmt__tn{background:#4f7d3a;color:#fff;text-align:center;letter-spacing:1px}
.wsmt__t tbody th{font-weight:800;color:#1c2b15;white-space:nowrap}
.wsmt__t td.wsmt__tn{background:#f2f8ec;color:#1c2b15;font-weight:700}
.wsmt__t td{color:#5a6652}
.wsmt__ti{display:inline-flex;width:34px;height:34px;border-radius:50%;background:#e3efd9;color:#4f7d3a;align-items:center;justify-content:center;margin-right:10px;vertical-align:middle}
.wsmt__da,.wsmt__ne{display:inline-flex;width:20px;height:20px;border-radius:50%;align-items:center;justify-content:center;margin-right:8px;vertical-align:-4px}
.wsmt__da{background:#4f7d3a;color:#fff}.wsmt__ne{background:#f1e3e1;color:#b2473b}
.wsmt__dvp{display:grid;grid-template-columns:1fr 1fr;gap:40px;margin-top:10px}
.wsmt__wide{margin-top:22px;border-radius:18px;overflow:hidden;box-shadow:0 14px 36px rgba(60,90,40,.14)}
.wsmt__wide img{width:100%;height:auto;display:block}
.wsmt__grid{display:grid;gap:22px;margin-top:30px}.wsmt__g3{grid-template-columns:repeat(3,1fr)}.wsmt__g5{grid-template-columns:repeat(5,1fr);gap:18px}
.wsmt__k{background:#fff;border-radius:16px;padding:28px 24px;text-align:center;box-shadow:0 8px 24px rgba(60,90,40,.10);transition:transform .2s,box-shadow .2s;position:relative;min-width:0}
.wsmt__k:hover{transform:translateY(-3px);box-shadow:0 14px 30px rgba(60,90,40,.16)}
.wsmt__ki{width:56px;height:56px;border-radius:50%;background:#e3efd9;border:1.5px solid #8bbf72;color:#4f7d3a;display:inline-flex;align-items:center;justify-content:center;box-sizing:border-box;margin:0 0 12px}
.wsmt__k h3{font-size:17.5px;font-weight:800;margin:0 0 8px;color:#1c2b15;line-height:1.3}
.wsmt__k p{margin:0;font-size:15px;line-height:1.55;color:#435039}
.wsmt__g5 .wsmt__k{padding:24px 18px}
.wsmt__kn{text-align:left;padding-top:64px}
.wsmt__num{position:absolute;top:20px;left:24px;font-size:28px;font-weight:800;color:#8bbf72;line-height:1}
.wsmt__stat p{font-size:16px;font-weight:600;color:#1c2b15}
.wsmt__ring{--p:90;width:150px;height:150px;border-radius:50%;margin:0 auto 18px;background:conic-gradient(#8bbf72 calc(var(--p)*1%),#e3efd9 0);display:flex;align-items:center;justify-content:center}
.wsmt__ring span{width:118px;height:118px;border-radius:50%;background:#fff;display:flex;align-items:center;justify-content:center;font-size:32px;font-weight:800;color:#4f7d3a}
@media (max-width:1024px){.wsmt__g5{grid-template-columns:repeat(2,1fr)}.wsmt__g5>.wsmt__k:last-child{grid-column:1/-1}.wsmt__kar{grid-auto-columns:calc((100% - 36px)/3)}.wsmt__rv{grid-auto-columns:calc((100% - 22px)/2)}}
@media (max-width:860px){
.wsmt__s{padding:48px 0}
.wsmt__dva,.wsmt__cmp,.wsmt__dvp{grid-template-columns:minmax(0,1fr);gap:26px}.wsmt__dva--rev>.wsmt__media{order:0}
.wsmt__dvp{gap:0}
.wsmt__g3,.wsmt__g5{grid-template-columns:1fr}
.wsmt__kar{grid-auto-columns:72%}.wsmt__rv{grid-auto-columns:86%}
.wsmt__cmpimg{max-width:420px;margin:0 auto;width:100%}
}
@media (max-width:767px){.wsmt__v{padding:0 16px}}
@media (max-width:600px){.wsmt__h2{font-size:25px}.wsmt__t{font-size:13.5px;min-width:0;table-layout:fixed}.wsmt__t th,.wsmt__t td{padding:11px 8px}.wsmt__t tbody th{white-space:normal;width:28%}.wsmt__ti{display:none}.wsmt__da,.wsmt__ne{display:none}.wsmt__cmpimg{max-width:300px}}
</style>
