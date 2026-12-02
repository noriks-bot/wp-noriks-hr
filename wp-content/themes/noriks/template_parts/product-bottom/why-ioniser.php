<?php
/**
 * NORIKS ionizator zraka protiv mirisa ljubimaca (orto-ioniser) - tihi uredaj za uticnicu s negativnim ionima - why sekcije po natancni strukturi originala.
 *
 * STRUKTURA ORIGINALA:
   0. galerija (5 slik) + paketi 1/2/4/6, mnenje, harmonike (How It Works, Shipping, Returns, Power Usage, Size) - pri nas galerija + kartice ponud; vsebina harmonik v opisu in FAQ (FAQ_HR_ioniser.php)
   1. "Your Home Might Smell Like Pets, Even If You Can't Smell It!" - opis z videom (macka ob posipu, uredaj v uticnici) - pri nas video levo, besedilo desno
   2. "Because a Clean Home Isn't Really Clean Without Clean Air" - slika (priporocilo) + 4 kartice z ikonami (Litter Box / Dog Smell / Nose-Blindness / No More Masking) - pri nas slika desno (cik-cak), 4 kartice z ikonami levo
   3. "Fresher Homes. Happier Pet Owners." - karusel 3 mnenj s fotografijo - pri nas 3 kartice s fotografijo v vrsti
   4. "The Simple Way to Breathe Better" - primerjalna tabela (nasa / Others, 5 vrstic) - pri nas <table>
   5. "A Fresher Home Really Does Feel Different" - slika + 3 statistike (92 / 95 / 88 %) - pri nas slika levo, 3 statistike desno
   6. "The Air You Have vs The Air You Deserve" - drsnik pred/po (2 fotografiji dnevne sobe) - pri nas drsnik pred/po
   7. FAQ (8 vprasanj) - pri nas FAQ_HR_ioniser.php; 60-dnevno jamstvo -> NORIKS pogoji (30 dana)
   Izpusceno: trak 60-Day Money Back / Fast & Free Shipping, slika embalaze z logotipom tuje znamke, tuja znamka.
 * SLIKE: /img/ioniser/noriks-ioniser-preporuka.webp, /img/ioniser/noriks-ioniser-mnenje-1b.webp, /img/ioniser/noriks-ioniser-mnenje-2b.webp, /img/ioniser/noriks-ioniser-mnenje-3b.webp, /img/ioniser/noriks-ioniser-razlika-b.webp, /img/ioniser/noriks-ioniser-prije.webp, /img/ioniser/noriks-ioniser-poslije.webp
 * VIDEO: /img/ioniser/noriks-ioniser-ljubimci-b.mp4
 * BARVA ORIGINALA: #1f6fd6 (modra - ozadja slik galerije, gumbi in poudarki na originalu); svetel ton za --bg #edf4fd, akcent #1a5bb0
 * NORIKS NAPIS (David 2.12.2026): na vseh slikah in v videu enak - NORIKS krepko, pokoncno, modra #1F5FA8, brez loka (lok je bil ostanek tuje znamke).
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$io_u  = get_template_directory_uri() . '/img/ioniser/';
$io_ik = array(
	'macka' => '<path d="M5 20v-7l-1.5-6 4 2.5h9l4-2.5L19 13v7z"/><circle cx="9.5" cy="14" r=".8"/><circle cx="14.5" cy="14" r=".8"/><path d="M11 17h2"/>',
	'pas'   => '<path d="M5 9l-2 5 3 1 1-3"/><path d="M19 9l2 5-3 1-1-3"/><path d="M7 7.5c1.5-1.5 8.5-1.5 10 0L18 15a6 6 0 0 1-12 0z"/><circle cx="12" cy="15.5" r="1"/>',
	'nos'   => '<path d="M12 3c-1 3-3 6-3 10a3 3 0 0 0 6 0c0-4-2-7-3-10z"/><path d="M4 19h16"/>',
	'list'  => '<path d="M5 19c0-8 5-13 14-14-1 9-6 14-14 14z"/><path d="M5 19l7-7"/>',
	'grupa' => '<circle cx="9" cy="8" r="3"/><circle cx="17" cy="9" r="2.5"/><path d="M3 20c0-3.3 2.7-6 6-6s6 2.7 6 6M14.5 14.3A5 5 0 0 1 21 19"/>',
	'zrak'  => '<path d="M3 8h11a3 3 0 1 0-3-3"/><path d="M3 12h16a3 3 0 1 1-3 3"/><path d="M3 16h8"/>',
	'sat'   => '<circle cx="12" cy="12" r="8.5"/><path d="M12 7.5V12l3 2"/>',
	'da'    => '<path d="M5 12.5l4.5 4.5L19 7.5"/>',
	'ne'    => '<path d="M7 7l10 10M17 7L7 17"/>',
);
$io_svg = function ( $d, $s = 24 ) {
	return '<svg viewBox="0 0 24 24" width="' . (int) $s . '" height="' . (int) $s . '" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $d . '</svg>';
};
?>
<div class="wsio">

<!-- 1. Opis z videom -->
<section class="wsio__s wsio__s--bg">
	<div class="wsio__v wsio__dva">
		<div class="wsio__media wsio__media--kv">
			<video autoplay muted loop playsinline webkit-playsinline preload="metadata" poster="<?php echo esc_url( $io_u . 'noriks-ioniser-ljubimci-b.jpg' ); ?>" aria-label="NORIKS ionizator u utičnici iznad posipa za mačke"><source src="<?php echo esc_url( $io_u . 'noriks-ioniser-ljubimci-b.mp4' ); ?>" type="video/mp4"></video>
		</div>
		<div>
			<div class="wsio__kicker">NOSNA SLJEPOĆA</div>
			<h2 class="wsio__h2">Vaš dom možda miriše na ljubimce, <em>iako vi to više ne osjećate</em></h2>
			<p class="wsio__p">Kad živite sa psima ili mačkama, lako se naviknete na njihov miris. Mirisi posipa, ležaja ljubimca i namještaja s vremenom se nakupljaju. Vi ih možda više ne primjećujete – ali vaši gosti sigurno da.</p>
			<p class="wsio__p">Tu nastupa NORIKS ionizator. Uz <strong>tehnologiju negativnih iona</strong> pomaže smanjiti dlačice i čestice mirisa ljubimaca u zraku, a pritom tiho radi cijeli dan i noć.</p>
			<p class="wsio__p">Bez filtara, bez mirisa i bez održavanja. Samo ga uključite u utičnicu i pustite da radi u pozadini – čak i kad ste prestali primjećivati što je u vašem zraku.</p>
			<ul class="wsio__lst">
				<li><span class="wsio__ok"><?php echo $io_svg( $io_ik['da'], 12 ); ?></span><span><strong>Tihi rad</strong> – ne čuje se ni noću u spavaćoj sobi</span></li>
				<li><span class="wsio__ok"><?php echo $io_svg( $io_ik['da'], 12 ); ?></span><span><strong>Bez filtara</strong> – nema zamjenskih dijelova ni održavanja</span></li>
				<li><span class="wsio__ok"><?php echo $io_svg( $io_ik['da'], 12 ); ?></span><span><strong>Bez mirisa</strong> – ne prekriva mirise umjetnim parfemom</span></li>
			</ul>
			<p class="wsio__z">Uključite ga jednom – radi 0–24.</p>
		</div>
	</div>
</section>

<!-- 2. 4 tezave z ikonami + slika -->
<section class="wsio__s">
	<div class="wsio__v wsio__dva wsio__dva--rev">
		<div class="wsio__media wsio__media--kv"><img src="<?php echo esc_url( $io_u . 'noriks-ioniser-preporuka.webp' ); ?>" alt="Kupkinja preporučuje NORIKS ionizator zraka" loading="eager" decoding="async"></div>
		<div>
			<div class="wsio__kicker">ČIST ZRAK</div>
			<h2 class="wsio__h2">Jer čist dom nije stvarno čist <em>bez čistog zraka</em></h2>
			<p class="wsio__p">NORIKS ionizator cilja nevidljive probleme koje većina ljudi previdi – da vaš dom bude svježiji i ugodniji za sve koji u njemu žive.</p>
			<div class="wsio__k4">
				<div class="wsio__k"><span class="wsio__ki"><?php echo $io_svg( $io_ik['macka'], 24 ); ?></span><strong>Miris posipa za mačke</strong><p>Pomaže da zrak oko posipa bude svježiji, bez dodavanja jakih mirisa i parfema.</p></div>
				<div class="wsio__k"><span class="wsio__ki"><?php echo $io_svg( $io_ik['pas'], 24 ); ?></span><strong>Miris psa koji ostaje</strong><p>Pomaže smanjiti dlačice ljubimaca u zraku i tiho radi u pozadini za svježiji dom.</p></div>
				<div class="wsio__k"><span class="wsio__ki"><?php echo $io_svg( $io_ik['nos'], 24 ); ?></span><strong>Nosna sljepoća</strong><p>I kad vi prestanete osjećati mirise ljubimaca, gosti ih osjete. Ionizator radi 0–24 da dom bude spreman za goste.</p></div>
				<div class="wsio__k"><span class="wsio__ki"><?php echo $io_svg( $io_ik['list'], 24 ); ?></span><strong>Bez prikrivanja mirisa</strong><p>Tehnologija negativnih iona bez parfema djeluje na čestice u zraku umjesto da ih prekriva umjetnim mirisima.</p></div>
			</div>
		</div>
	</div>
</section>

<!-- 3. Misljenja s fotografijom -->
<section class="wsio__s wsio__s--bg">
	<div class="wsio__v">
		<div class="wsio__kicker wsio__c">ISKUSTVA KUPACA</div>
		<h2 class="wsio__h2 wsio__c">Svježiji domovi. <em>Sretniji vlasnici ljubimaca.</em></h2>
		<div class="wsio__g3">
			<?php
			foreach ( array(
				array( 'mnenje-1b', 'Kakva razlika!', 'Ovo je nevjerojatno – imam mačku u stanu i nema više smrada. Vrlo malo prašine i dlačica, oduševljena sam.', 'Elena T.', 'Kupkinja s mačkom drži NORIKS ionizator' ),
				array( 'mnenje-2b', 'Zrak je svježiji', 'Imam ih četiri i moram priznati da je miris u kući osjetno slabiji. Zrak je svježiji iako u kući imamo psa. Hvala!', 'Katarina S.', 'Kupkinja sa psom drži NORIKS ionizator' ),
				array( 'mnenje-3b', 'Nema više mirisa posipa', 'Posude s posipom za mačke su mi u praonici. Stalno sam ih čistila, a uvijek se nešto osjetilo – više ne.', 'Jelena H.', 'NORIKS ionizator u utičnici iznad posipa za mačke' ),
			) as $m ) :
				?>
				<div class="wsio__r">
					<div class="wsio__rm"><img src="<?php echo esc_url( $io_u . 'noriks-ioniser-' . $m[0] . '.webp' ); ?>" alt="<?php echo esc_attr( $m[4] ); ?>" loading="eager" decoding="async"></div>
					<div class="wsio__rt">
						<span class="wsio__zv">★★★★★</span>
						<strong><?php echo esc_html( $m[1] ); ?></strong>
						<p>„<?php echo esc_html( $m[2] ); ?>“</p>
						<span class="wsio__ime"><?php echo esc_html( $m[3] ); ?> · <em>provjereni kupac</em></span>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- 4. Primerjalna tabela -->
<section class="wsio__s">
	<div class="wsio__v">
		<div class="wsio__kicker wsio__c">USPOREDBA</div>
		<h2 class="wsio__h2 wsio__c">Jednostavan način <em>za svježiji zrak</em></h2>
		<p class="wsio__p wsio__c">Bez održavanja. Bez skrivenih troškova. Samo svježiji zrak s manje prašine, dlačica i mirisa.</p>
		<div class="wsio__tw">
			<table class="wsio__t">
				<thead><tr><th></th><th class="wsio__tn">NORIKS</th><th>Ostali</th></tr></thead>
				<tbody>
				<?php
				foreach ( array(
					array( 'Bez kemikalija', 1, 1 ),
					array( 'Tihi rad', 1, 0 ),
					array( 'Povoljan i štedi energiju', 1, 0 ),
					array( 'Kompaktan, samo u utičnicu', 1, 0 ),
					array( 'Stalni troškovi zamjene filtara', 0, 1 ),
				) as $red ) {
					$c = function ( $v ) use ( $io_svg, $io_ik ) { return $v ? '<span class="wsio__ok">' . $io_svg( $io_ik['da'], 13 ) . '</span>' : '<span class="wsio__x">' . $io_svg( $io_ik['ne'], 12 ) . '</span>'; };
					echo '<tr><th>' . esc_html( $red[0] ) . '</th><td class="wsio__tn">' . $c( $red[1] ) . '</td><td class="wsio__tc">' . $c( $red[2] ) . '</td></tr>';
				}
				?>
				</tbody>
			</table>
		</div>
	</div>
</section>

<!-- 5. Statistika + slika -->
<section class="wsio__s wsio__s--bg">
	<div class="wsio__v wsio__dva">
		<div class="wsio__media wsio__media--kv"><img src="<?php echo esc_url( $io_u . 'noriks-ioniser-razlika-b.webp' ); ?>" alt="Mišljenje kupkinje s psom i mačkom o NORIKS ionizatoru" loading="eager" decoding="async"></div>
		<div>
			<div class="wsio__kicker">REZULTATI KUPACA</div>
			<h2 class="wsio__h2">Svježiji dom <em>stvarno se osjeti</em></h2>
			<div class="wsio__st"><div class="wsio__ring" style="--p:92"><span>92 %</span></div><p>osjeća se sigurnije kad u dom pozivaju goste</p></div>
			<div class="wsio__st"><div class="wsio__ring" style="--p:95"><span>95 %</span></div><p>primijetilo je manje mirisa ljubimaca</p></div>
			<div class="wsio__st"><div class="wsio__ring" style="--p:88"><span>88 %</span></div><p>primijetilo je da dom miriše osjetno svježije u roku od 48 sati</p></div>
			<p class="wsio__nap">*Rezultati prema iskustvima i izjavama kupaca.</p>
		</div>
	</div>
</section>

<!-- 6. Prije / poslije -->
<section class="wsio__s">
	<div class="wsio__v">
		<div class="wsio__kicker wsio__c">PRIJE I POSLIJE</div>
		<h2 class="wsio__h2 wsio__c">Zrak koji imate <em>i zrak koji zaslužujete</em></h2>
		<p class="wsio__p wsio__c">Povucite klizač i usporedite: prašina, dlačice i čestice u zraku prije – i svjež, čist dom poslije.</p>
		<div class="wsio__pp" style="--x:50%">
			<img src="<?php echo esc_url( $io_u . 'noriks-ioniser-poslije.webp' ); ?>" alt="Dnevni boravak sa svježim, čistim zrakom" loading="eager" decoding="async">
			<div class="wsio__ppa"><img src="<?php echo esc_url( $io_u . 'noriks-ioniser-prije.webp' ); ?>" alt="Dnevni boravak s česticama i prašinom u zraku" loading="eager" decoding="async"></div>
			<span class="wsio__ppl wsio__ppl--a">Prije</span><span class="wsio__ppl wsio__ppl--b">Poslije</span>
			<span class="wsio__pph" aria-hidden="true"></span>
			<input class="wsio__ppr" type="range" min="0" max="100" value="50" aria-label="Usporedba prije i poslije">
		</div>
	</div>
</section>

<section class="wsio__s wsio__s--bg npg-s"><?php $npg = array( 'izdelek' => 'NORIKS ionizator zraka', 'barva' => '#1f6fd6' ); include __DIR__ . '/noriks-pogoji.php'; ?></section>

</div>
<style>
.wsio{color:#122033;font-family:inherit}
.wsio__s{padding:72px 0;background:#fff}.wsio__s.wsio__s--bg{background:#edf4fd}
.wsio__v{width:100%;max-width:1240px;margin:0 auto;padding:0 24px;box-sizing:border-box}
.wsio__c{text-align:center}
.wsio__kicker{display:inline-flex;align-items:center;gap:10px;font-size:13px;letter-spacing:1.4px;text-transform:uppercase;color:#1a5bb0;margin:0 0 10px;font-weight:800}
.wsio__kicker::before{content:"";width:26px;height:2px;background:#1f6fd6;border-radius:2px}
.wsio__kicker.wsio__c{display:flex;justify-content:center}
.wsio__h2{font-size:clamp(26px,3vw,36px);font-weight:800;line-height:1.2;margin:0 0 16px;color:#0f1c2e}.wsio__h2 em{font-style:italic;color:#1a5bb0}
.wsio__p{font-size:16px;line-height:1.65;color:#3d4b5e;margin:0 0 14px}
.wsio__z{font-weight:800;font-size:17px;color:#0f1c2e;margin:16px 0 0;padding-left:14px;border-left:3px solid #1f6fd6}
.wsio__nap{font-size:13px;color:#6a7789;margin:12px 0 0}
.wsio__dva{display:grid;grid-template-columns:1fr 1fr;gap:56px;align-items:center}.wsio__dva>div{min-width:0}
.wsio__dva--rev>.wsio__media{order:2}
.wsio__media{border-radius:18px;overflow:hidden;box-shadow:0 14px 36px rgba(20,60,120,.14);aspect-ratio:4/5;background:#dbe7f7}
.wsio__media--kv{aspect-ratio:1/1}
.wsio__media img,.wsio__media video{width:100%;height:100%;object-fit:cover;display:block}
.wsio__lst{list-style:none;margin:4px 0 0;padding:0;display:flex;flex-direction:column;gap:10px}
.wsio__lst li{display:flex;gap:10px;align-items:flex-start;font-size:15.5px;line-height:1.5;color:#3d4b5e}
.wsio__lst strong{color:#0f1c2e}
.wsio__ok,.wsio__x{flex:0 0 24px;width:24px;height:24px;border-radius:50%;display:inline-flex;align-items:center;justify-content:center}
.wsio__ok{background:#1f6fd6;color:#fff}.wsio__x{background:#fbe5e2;color:#c0392b}
.wsio__k4{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-top:20px}
.wsio__k{background:#fff;border-radius:16px;padding:22px;box-shadow:0 6px 20px rgba(20,60,120,.09);transition:transform .2s,box-shadow .2s}
.wsio__k:hover{transform:translateY(-3px);box-shadow:0 12px 28px rgba(20,60,120,.14)}
.wsio__k strong{display:block;font-size:16px;margin:12px 0 6px;color:#0f1c2e}
.wsio__k p{margin:0;font-size:14.5px;line-height:1.55;color:#4a5869}
.wsio__ki{width:52px;height:52px;border-radius:50%;background:#dbe7f7;border:1.5px solid #1f6fd6;color:#1a5bb0;display:inline-flex;align-items:center;justify-content:center;box-sizing:border-box}
.wsio__g3{display:grid;grid-template-columns:repeat(3,1fr);gap:24px;margin-top:26px;align-items:stretch}
.wsio__r{background:#fff;border-radius:18px;overflow:hidden;box-shadow:0 8px 24px rgba(20,60,120,.10);display:flex;flex-direction:column;transition:transform .2s}
.wsio__r:hover{transform:translateY(-3px)}
.wsio__rm{aspect-ratio:1/1}.wsio__rm img{width:100%;height:100%;object-fit:cover;display:block}
.wsio__rt{padding:22px 24px 24px;display:flex;flex-direction:column;flex:1}
.wsio__zv{color:#e0a33c;letter-spacing:2px;font-size:17px}
.wsio__rt strong{font-size:17px;margin:6px 0 8px;color:#0f1c2e}
.wsio__rt p{margin:0 0 14px;font-size:15.5px;line-height:1.55;color:#33404f;flex:1}
.wsio__ime{font-weight:700;font-size:14px;color:#1a5bb0}.wsio__ime em{font-style:normal;font-weight:600;color:#6a7789}
.wsio__tw{overflow-x:auto;margin-top:22px;border-radius:16px;box-shadow:0 10px 30px rgba(20,60,120,.10)}
.wsio__t{width:100%;border-collapse:collapse;background:#fff;font-size:15.5px}
.wsio__t th,.wsio__t td{padding:16px 20px;border-bottom:1px solid #edf1f6;text-align:left;vertical-align:middle}
.wsio__t thead th{background:#1f6fd6!important;color:#fff!important;font-weight:800;font-size:14px;letter-spacing:.6px}
.wsio__t tbody th{font-weight:700;color:#0f1c2e}
.wsio__t .wsio__tn,.wsio__t .wsio__tc{text-align:center;width:22%}
.wsio__t td.wsio__tn{background:#f2f7fe}
.wsio__t thead .wsio__tn{background:#1a5bb0!important}
.wsio__st{display:flex;gap:18px;align-items:center;background:#fff;border-radius:16px;padding:16px 20px;margin:0 0 14px;box-shadow:0 6px 18px rgba(20,60,120,.08)}
.wsio__st p{margin:0;font-size:15.5px;line-height:1.5;color:#3d4b5e}
.wsio__ring{--p:90;width:84px;height:84px;flex:0 0 84px;border-radius:50%;background:conic-gradient(#1f6fd6 calc(var(--p)*1%),#dbe7f7 0);display:flex;align-items:center;justify-content:center}
.wsio__ring span{width:66px;height:66px;border-radius:50%;background:#fff;display:flex;align-items:center;justify-content:center;font-size:19px;font-weight:800;color:#1a5bb0}
.wsio__pp{position:relative;margin-top:26px;border-radius:18px;overflow:hidden;box-shadow:0 14px 36px rgba(20,60,120,.14);aspect-ratio:16/9;background:#dbe7f7}
.wsio__pp>img,.wsio__ppa img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;display:block}
.wsio__ppa{position:absolute;inset:0;clip-path:inset(0 calc(100% - var(--x)) 0 0)}
.wsio__pph{position:absolute;top:0;bottom:0;left:var(--x);width:3px;background:#fff;transform:translateX(-50%);pointer-events:none}
.wsio__pph::after{content:"\2194";position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);width:48px;height:48px;border-radius:50%;background:#fff;color:#1a5bb0;font-size:22px;font-weight:800;display:flex;align-items:center;justify-content:center;box-shadow:0 4px 14px rgba(0,0,0,.2)}
.wsio__ppr{position:absolute;inset:0;width:100%;height:100%;opacity:0;cursor:ew-resize;margin:0}
.wsio__ppl{position:absolute;top:16px;background:rgba(15,28,46,.75);color:#fff;font-weight:800;font-size:13px;letter-spacing:1px;text-transform:uppercase;border-radius:20px;padding:6px 14px;pointer-events:none}
.wsio__ppl--a{left:16px}.wsio__ppl--b{right:16px;background:#1f6fd6}
@media (max-width:860px){
.wsio__s{padding:48px 0}
.wsio__dva{grid-template-columns:minmax(0,1fr);gap:26px}.wsio__dva--rev>.wsio__media{order:0}
.wsio__g3{grid-template-columns:1fr}
.wsio__pp{aspect-ratio:4/3}
}
@media (max-width:767px){.wsio__v{padding:0 16px}}
@media (max-width:600px){.wsio__h2{font-size:25px}.wsio__k4{grid-template-columns:1fr}.wsio__t{font-size:13.5px}.wsio__t th,.wsio__t td{padding:12px 10px}.wsio__ring{width:70px;height:70px;flex-basis:70px}.wsio__ring span{width:54px;height:54px;font-size:16px}}
</style>
<script>
(function(){document.querySelectorAll('.wsio__pp').forEach(function(p){var r=p.querySelector('.wsio__ppr');if(!r)return;r.addEventListener('input',function(){p.style.setProperty('--x',r.value+'%');});});})();
</script>
