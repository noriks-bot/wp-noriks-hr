<?php
/**
 * NORIKS DryStep — upijajuci otirac za blato i sape. Why sekcije po natancni strukturi originala (https://buy.muddymats.com/product/muddy-mat-csb).
 *
 * BARVA ORIGINALA: #f5c518 (rumeno ozadje galerije in pasic originala, akcent temno modra #1d2b5b) -> svetel ton #fdf6d8 za --bg
 *
 * STRUKTURA ORIGINALA:
   1. pod gumbom 6 prednosti s kljukicami (Traps Mud & Water, Super Absorbent, Indoor & Outdoor, Machine Washable, Non-Slip, Dryer Safe) -> sekcija 1 (trak 6 prednosti z ikonami)
   2. 60-dnevno jamstvo + trak "Advertised On" (VH1, CNN, Animal Planet ...) - IZPUSCENO (tuje jamstvo, tuje znamke medijev)
   3. The Science Behind: 6 lastnosti v dveh stolpcih okoli slike zvitega otiraca -> sekcija 2 (3 lastnosti | slika | 3 lastnosti)
   4. Introducing - video: obicni otirac vs otirac (sape psa) -> sekcija 3 (video levo, tekst desno)
   5. Protect Your Floors: 5x vec upije, Regular Carpet / Regular Mat 1000 GSM / 3000 GSM s slikama psa -> sekcija 4 (dve sliki prije/poslije + GSM primerjava)
   6. Watch How ... Old Raggedy Mat: video primerjave -> sekcija 5 (video levo, tekst desno)
   7. Trap All Types of Debris: video zemlja/blato/trava/pijesak/voda/snijeg -> sekcija 6 (video desno, tekst levo)
   8. Machine Wash: 3 koraki pranja (slika) -> sekcija 7 (slika cez celo sirino + 3 koraki)
   9. Guaranteed to Last Years: 3 lastnosti (protuklizna podloga, dvostruki sav, duza mikrovlakna) + slika psa -> sekcija 8 (slika levo, 3 tocke s slicicami)
   10. Perfect for All Surfaces: slika podlog -> sekcija 9 (slika cez celo sirino + 4 podloge)
   11. Perfect Size / Place Anywhere: slika mer + prostori -> sekcija 10 (slika desno, tekst levo)
   12. Stop Spending Hours ... Messy Eater: slika psa pri zdjeli -> sekcija 11 (slika levo, tekst desno)
   13. 96% kupcev ... See why: 2 citata kupcev + fotografije kupcev -> sekcija 12 (2 citata + karusel fotografij kupcev; tuja stevilka 96 % IZPUSCENA)
   14. Ships from Your Local Country + Call Us + 60 Day Trial - tuje jamstvo in telefon IZPUSCENI -> NORIKS pogoji (sekcija 13)
   15. sponzorstvo tuje organizacije za zivali - IZPUSCENO (tuja organizacija)
   16. Customer Reviews 4.98 / 482 - tuje stevilke IZPUSCENE, mnenja -> HR_blato.php (16 mnenj)
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$wb = get_template_directory_uri() . '/img/blato/';
$wbsvg = '<svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">';
?>
<div class="wsblato">

<section class="wsblato__s wsblato__s--bg wsblato__traka"><div class="wsblato__v">
  <div class="wsblato__c"><div class="wsblato__kicker">Zašto NORIKS DryStep</div><h2 class="wsblato__h2">Blato ostaje na otiraču – <em>a ne na vašem podu</em></h2></div>
  <div class="wsblato__tmreza">
    <div class="wsblato__tk"><div class="wsblato__ti"><?php echo $wbsvg; ?><path d="M12 3c3 4 6 7 6 10a6 6 0 0 1-12 0c0-3 3-6 6-10z"/></svg></div><div class="wsblato__tt"><strong>Zadržava blato i vodu</strong><span>sa šapa i cipela u jednom koraku</span></div></div>
    <div class="wsblato__tk"><div class="wsblato__ti"><?php echo $wbsvg; ?><path d="M4 18h16"/><path d="M6 18V9m4 9V7m4 11V7m4 11V9"/></svg></div><div class="wsblato__tt"><strong>Super upijajući</strong><span>tisuće mekanih mikrovlakana</span></div></div>
    <div class="wsblato__tk"><div class="wsblato__ti"><?php echo $wbsvg; ?><path d="M3 11l9-7 9 7"/><path d="M5 10v10h14V10"/><path d="M10 20v-6h4v6"/></svg></div><div class="wsblato__tt"><strong>Unutra i vani</strong><span>ulaz, kuhinja, kupaonica, terasa</span></div></div>
    <div class="wsblato__tk"><div class="wsblato__ti"><?php echo $wbsvg; ?><rect x="4" y="3" width="16" height="18" rx="2"/><circle cx="12" cy="13" r="4.5"/><path d="M8 6.5h1"/></svg></div><div class="wsblato__tt"><strong>Pere se u perilici</strong><span>izvadi, operi, vrati na mjesto</span></div></div>
    <div class="wsblato__tk"><div class="wsblato__ti"><?php echo $wbsvg; ?><path d="M4 17h16"/><path d="M6 17l2-6h8l2 6"/><path d="M8 20h.01M12 20h.01M16 20h.01"/></svg></div><div class="wsblato__tt"><strong>Protuklizna podloga</strong><span>gumena strana drži otirač na mjestu</span></div></div>
    <div class="wsblato__tk"><div class="wsblato__ti"><?php echo $wbsvg; ?><path d="M12 3v3M12 18v3M3 12h3M18 12h3M5.6 5.6l2.1 2.1M16.3 16.3l2.1 2.1M5.6 18.4l2.1-2.1M16.3 7.7l2.1-2.1"/><circle cx="12" cy="12" r="3.5"/></svg></div><div class="wsblato__tt"><strong>Smije u sušilicu</strong><span>na niskoj temperaturi</span></div></div>
  </div>
</div></section>

<section class="wsblato__s"><div class="wsblato__v">
  <div class="wsblato__c"><div class="wsblato__kicker">Što je unutra</div><h2 class="wsblato__h2">Kako NORIKS DryStep <em>zadržava prljavštinu</em></h2><p class="wsblato__p wsblato__uvod">Šest stvari po kojima se razlikuje od običnog otirača – od gustoće vlakana do gumene podloge koja se ne miče.</p></div>
  <div class="wsblato__sred">
    <div class="wsblato__sc">
      <div class="wsblato__sf"><img src="<?php echo esc_url( $wb . 'noriks-blato-ikona-upija.webp' ); ?>" alt="Ikona upijanja vode" width="80" height="80"><div><strong>Upija 5 puta više</strong><p>Nego običan otirač – gusta mikrovlakna povuku vodu i blato sa šapa i potplata.</p></div></div>
      <div class="wsblato__sf"><img src="<?php echo esc_url( $wb . 'noriks-blato-ikona-nizak.webp' ); ?>" alt="Ikona niskog otirača ispod vrata" width="80" height="80"><div><strong>Nizak profil</strong><p>Stane ispod većine vrata, pa se vrata otvaraju bez zapinjanja.</p></div></div>
      <div class="wsblato__sf"><img src="<?php echo esc_url( $wb . 'noriks-blato-ikona-zadrzava.webp' ); ?>" alt="Ikona čistog poda" width="80" height="80"><div><strong>Zadržava vodu i prljavštinu</strong><p>Prljavština ostaje u vlaknima, a vaši podovi ostaju čisti.</p></div></div>
    </div>
    <div class="wsblato__sm"><img src="<?php echo esc_url( $wb . 'noriks-blato-rola.webp' ); ?>" alt="NORIKS DryStep otirač smotan u rolu" width="1536" height="864"></div>
    <div class="wsblato__sc">
      <div class="wsblato__sf"><img src="<?php echo esc_url( $wb . 'noriks-blato-ikona-perilica.webp' ); ?>" alt="Ikona perilice rublja" width="80" height="80"><div><strong>Siguran za perilicu</strong><p>Pere se u perilici i suši u sušilici na niskoj temperaturi.</p></div></div>
      <div class="wsblato__sf"><img src="<?php echo esc_url( $wb . 'noriks-blato-ikona-sav.webp' ); ?>" alt="Ikona izdržljivog šava" width="80" height="80"><div><strong>Izdržljiv šav</strong><p>Rubovi su prošiveni da otirač traje godinama svakodnevnog gaženja.</p></div></div>
      <div class="wsblato__sf"><img src="<?php echo esc_url( $wb . 'noriks-blato-ikona-protuklizno.webp' ); ?>" alt="Ikona protuklizne podloge" width="80" height="80"><div><strong>Protuklizna podloga</strong><p>Otirač se ne pomiče – ni kad pas uleti u kuću u punoj brzini.</p></div></div>
    </div>
  </div>
  <p class="wsblato__zak wsblato__c">Jedan otirač – šest razloga za čišći pod.</p>
</div></section>

<section class="wsblato__s wsblato__s--bg"><div class="wsblato__v wsblato__dva">
  <div class="wsblato__media"><video src="<?php echo esc_url( get_template_directory_uri() . '/img/blato/noriks-blato-sape-prije-poslije.mp4' ); ?>" poster="<?php echo esc_url( get_template_directory_uri() . '/img/blato/noriks-blato-sape-prije-poslije.jpg' ); ?>" autoplay muted loop playsinline preload="metadata"></video><span class="wsblato__znacka">PRIJE / POSLIJE</span></div>
  <div><div class="wsblato__kicker">Predstavljamo</div><h2 class="wsblato__h2">Brz i jednostavan način <em>za čiste šape i cipele</em></h2>
    <p class="wsblato__p">Lijevo je običan otirač: pas preko njega prođe, a tragovi blatnih šapa nastave dalje po hodniku. Desno je NORIKS DryStep – isti pas, isti korak, ali šape s otirača silaze čiste.</p>
    <p class="wsblato__p">Razlika je u vlaknima. Umjesto tankog, tvrdog tepiha DryStep ima tisuće mekanih, gustih mikrovlakana koja u trenutku pokupe vodu, blato i sitnu prljavštinu – bez brisanja i bez ručnika na vratima.</p>
    <p class="wsblato__p">Pas prijeđe preko njega kao i inače. Vi ne morate ništa raditi.</p>
    <p class="wsblato__zak">Jedan korak preko otirača – i blato ostaje vani.</p></div>
</div></section>

<section class="wsblato__s"><div class="wsblato__v wsblato__dva wsblato__dva--rev">
  <div class="wsblato__par"><figure><img src="<?php echo esc_url( $wb . 'noriks-blato-obicni-tepih.webp' ); ?>" alt="Pas na običnom tepihu s mrljom vode" width="1024" height="1024"><figcaption class="wsblato__ne">✕ Običan tepih</figcaption></figure><figure><img src="<?php echo esc_url( $wb . 'noriks-blato-otirac-pas.webp' ); ?>" alt="Pas na NORIKS DryStep otiraču, pod je suh" width="1024" height="1024"><figcaption class="wsblato__da">✓ NORIKS DryStep</figcaption></figure></div>
  <div><div class="wsblato__kicker">Zaštitite podove</div><h2 class="wsblato__h2">Upija <em>5 puta više</em> prljavštine i vode sa šapa</h2>
    <p class="wsblato__p">Zaštitite podove i namještaj i od najživahnijih pasa. U usporedbi s običnim otiračima NORIKS DryStep upije pet puta više prljavštine i vode sa šapa.</p>
    <p class="wsblato__p">Tajna je u gustoći vlakana. Običan otirač ima oko 1000 g vlakana po kvadratnom metru, a DryStep čak 3000 g – zato voda ne ostaje na površini, nego nestaje u vlaknima.</p>
    <div class="wsblato__tw"><table class="wsblato__tab">
      <tr><th>Usporedba</th><th>Gustoća vlakana</th><th>Što se dogodi s vodom</th></tr>
      <tr><td>Običan tepih</td><td>–</td><td class="wsblato__ne">ostaje na površini</td></tr>
      <tr><td>Običan otirač</td><td>1000 GSM</td><td class="wsblato__ne">djelomično upije</td></tr>
      <tr class="wsblato__tab--mi"><td>NORIKS DryStep</td><td>3000 GSM</td><td class="wsblato__da">upije u vlakna</td></tr>
    </table></div>
    <p class="wsblato__zak">Tri puta gušća vlakna – suhe šape i suh pod.</p></div>
</div></section>

<section class="wsblato__s wsblato__s--bg"><div class="wsblato__v wsblato__dva">
  <div class="wsblato__media wsblato__media--kv"><video src="<?php echo esc_url( get_template_directory_uri() . '/img/blato/noriks-blato-usporedba-video.mp4' ); ?>" poster="<?php echo esc_url( get_template_directory_uri() . '/img/blato/noriks-blato-usporedba-video.jpg' ); ?>" autoplay muted loop playsinline preload="metadata"></video></div>
  <div><div class="wsblato__kicker">Pogledajte razliku</div><h2 class="wsblato__h2">Vaš stari otirač <em>ostaje u prašini</em></h2>
    <p class="wsblato__p">Isti pas, dva otirača jedan do drugog i bijeli papir iza njih. Nakon običnog otirača papir je pun blatnih tragova šapa. Nakon NORIKS DryStepa – čist.</p>
    <p class="wsblato__p">Običan otirač prljavštinu samo razmaže. DryStep je povuče u vlakna i zadrži dok ga ne operete, pa tragovi ne putuju dalje po kući, na tepih ili na kauč.</p>
    <p class="wsblato__p">Bez brisanja šapa ručnikom, bez lova na psa po hodniku.</p>
    <p class="wsblato__zak">Manje brisanja poda, više vremena za šetnje.</p></div>
</div></section>

<section class="wsblato__s"><div class="wsblato__v wsblato__dva wsblato__dva--rev">
  <div class="wsblato__media"><video src="<?php echo esc_url( get_template_directory_uri() . '/img/blato/noriks-blato-vrste-necistoce.mp4' ); ?>" poster="<?php echo esc_url( get_template_directory_uri() . '/img/blato/noriks-blato-vrste-necistoce.jpg' ); ?>" autoplay muted loop playsinline preload="metadata"></video></div>
  <div><div class="wsblato__kicker">Svaka vrsta nečistoće</div><h2 class="wsblato__h2">Zadržava sve što donesu <em>šape i cipele</em></h2>
    <p class="wsblato__p">Blato, zemlja, trava, pijesak, voda i snijeg – pogledajte što sve upijajuća mikrovlakna NORIKS DryStepa zadrže prije nego što stigne na vaš pod.</p>
    <ul class="wsblato__kv"><li><strong>Zemlja i blato</strong> nakon kišne šetnje</li><li><strong>Trava i lišće</strong> iz dvorišta</li><li><strong>Pijesak</strong> s plaže ili igrališta</li><li><strong>Voda i snijeg</strong> zimi, s čizama i šapa</li></ul>
    <p class="wsblato__zak">Vrijeme vani više ne određuje koliko je čist vaš pod.</p></div>
</div></section>

<section class="wsblato__s wsblato__s--bg"><div class="wsblato__v">
  <div class="wsblato__c"><div class="wsblato__kicker">Jednostavno održavanje</div><h2 class="wsblato__h2">Napokon otirač koji <em>smijete oprati u perilici</em></h2><p class="wsblato__p wsblato__uvod">Izdržljivi NORIKS DryStep očistite u tri jednostavna i brza koraka.</p></div>
  <div class="wsblato__polna"><img src="<?php echo esc_url( $wb . 'noriks-blato-pranje-3-koraka.webp' ); ?>" alt="Tri koraka pranja otirača u perilici" width="1536" height="864"></div>
  <div class="wsblato__grid wsblato__g3">
    <div class="wsblato__k wsblato__korak"><span class="wsblato__st">1</span><strong>Presavijte na pola</strong><p>Prljavu stranu okrenite prema unutra, a otirač prije pranja otresite vani.</p></div>
    <div class="wsblato__k wsblato__korak"><span class="wsblato__st">2</span><strong>Operite hladnom vodom</strong><p>Na programu za osjetljivo rublje, s običnim deterdžentom.</p></div>
    <div class="wsblato__k wsblato__korak"><span class="wsblato__st">3</span><strong>Osušite</strong><p>U sušilici na niskoj temperaturi ili objesite vani – na suncu se brzo osuši.</p></div>
  </div>
  <p class="wsblato__zak wsblato__c">Iz perilice izlazi kao nov – i spreman za sljedeću kišu.</p>
</div></section>

<section class="wsblato__s"><div class="wsblato__v wsblato__dva">
  <div class="wsblato__media"><img src="<?php echo esc_url( $wb . 'noriks-blato-kupac-02.webp' ); ?>" alt="Pas sjedi na sivom NORIKS DryStep otiraču u predsoblju" width="525" height="700"></div>
  <div><div class="wsblato__kicker">Izdržljivost</div><h2 class="wsblato__h2">Napravljen da <em>godinama štiti vaše podove</em></h2>
    <p class="wsblato__p">Grizenje, potezanje, igra natezanja – DryStep je napravljen za kuće s psima. Rubovi ne pucaju, vlakna ne ispadaju, a podloga se ne odvaja ni nakon mnogo pranja.</p>
    <ul class="wsblato__tocke">
      <li><img src="<?php echo esc_url( $wb . 'noriks-blato-protuklizna-podloga.webp' ); ?>" alt="Gumena protuklizna podloga otirača" width="107" height="80"><div><strong>Protuklizna podloga</strong><p>Gumena strana za bolji oslonac na podu.</p></div></li>
      <li><img src="<?php echo esc_url( $wb . 'noriks-blato-dvostruki-sav.webp' ); ?>" alt="Dvostruki šav na rubu otirača" width="107" height="80"><div><strong>Dvostruki šav</strong><p>Za veću izdržljivost rubova.</p></div></li>
      <li><img src="<?php echo esc_url( $wb . 'noriks-blato-duza-mikrovlakna.webp' ); ?>" alt="Duža mikrovlakna otirača izbliza" width="107" height="80"><div><strong>Duža mikrovlakna</strong><p>Lakše zadrže prljavštinu i vodu.</p></div></li>
    </ul>
    <p class="wsblato__zak">Otirač koji ne odustaje ni pred najživahnijim psom.</p></div>
</div></section>

<section class="wsblato__s wsblato__s--bg"><div class="wsblato__v">
  <div class="wsblato__c"><div class="wsblato__kicker">Svaka podloga</div><h2 class="wsblato__h2">Savršen za <em>sve vrste podova</em></h2><p class="wsblato__p wsblato__uvod">Pločice, beton, mramor ili drvo – gumena protuklizna podloga čvrsto drži otirač na mjestu.</p></div>
  <div class="wsblato__polna"><img src="<?php echo esc_url( $wb . 'noriks-blato-sve-podloge.webp' ); ?>" alt="Djeca i pas na NORIKS DryStep otiraču, oznake podova" width="1536" height="864"></div>
  <div class="wsblato__grid wsblato__g4">
    <div class="wsblato__k wsblato__ik"><div class="wsblato__ti"><?php echo $wbsvg; ?><rect x="4" y="4" width="16" height="16" rx="1"/><path d="M12 4v16M4 12h16"/></svg></div><strong>Pločice</strong><p>Ne klizi ni na mokrim pločicama u kupaonici.</p></div>
    <div class="wsblato__k wsblato__ik"><div class="wsblato__ti"><?php echo $wbsvg; ?><path d="M4 6h16M4 12h16M4 18h16M9 6v6M15 12v6"/></svg></div><strong>Drveni pod</strong><p>Štiti parket i laminat od vode i ogrebotina.</p></div>
    <div class="wsblato__k wsblato__ik"><div class="wsblato__ti"><?php echo $wbsvg; ?><path d="M4 20l6-14 4 8 2-4 4 10z"/></svg></div><strong>Mramor</strong><p>Drži se i na glatkom, sjajnom kamenu.</p></div>
    <div class="wsblato__k wsblato__ik"><div class="wsblato__ti"><?php echo $wbsvg; ?><rect x="3" y="8" width="18" height="10" rx="1"/><path d="M7 8V6h10v2"/></svg></div><strong>Beton</strong><p>Za garažu, terasu i ulaz iz dvorišta.</p></div>
  </div>
  <p class="wsblato__zak wsblato__c">Postavite ga i zaboravite – ostaje tamo gdje ste ga stavili.</p>
</div></section>

<section class="wsblato__s"><div class="wsblato__v wsblato__dva wsblato__dva--rev">
  <div class="wsblato__media wsblato__media--siroka"><img src="<?php echo esc_url( $wb . 'noriks-blato-bilo-gdje.webp' ); ?>" alt="Dva šteneta na otiraču i primjeri prostora: kupaonica, kuhinja, terasa, auto" width="1536" height="864"></div>
  <div><div class="wsblato__kicker">Prava veličina</div><h2 class="wsblato__h2">Stane <em>bilo gdje u kući</em></h2>
    <p class="wsblato__p">U kupaonicu, ispod vrata za psa ili kao mekana podloga u boksu – NORIKS DryStep stavite gdje god vam treba.</p>
    <p class="wsblato__p">Dostupan je u pet veličina i 20 boja, od manjeg otirača za ulazna vrata do duge staze za hodnik i velikog otirača za garderobu, prtljažnik ili kamp kućicu.</p>
    <ul class="wsblato__kv"><li><strong>S</strong> – 46 × 71 cm</li><li><strong>M</strong> – 48 × 76 cm</li><li><strong>L</strong> – 61 × 91 cm</li><li><strong>Staza</strong> – 61 × 152 cm</li><li><strong>XL</strong> – 91 × 152 cm</li></ul>
    <p class="wsblato__zak">Ulaz, kuhinja, kupaonica, terasa – jedan otirač za svako mjesto.</p></div>
</div></section>

<section class="wsblato__s wsblato__s--bg"><div class="wsblato__v wsblato__dva">
  <div class="wsblato__media wsblato__media--siroka"><img src="<?php echo esc_url( $wb . 'noriks-blato-neuredni-jedaci.webp' ); ?>" alt="Pas jede iz zdjelice na NORIKS DryStep otiraču" width="1536" height="864"></div>
  <div><div class="wsblato__kicker">Ispod zdjelica</div><h2 class="wsblato__h2">Prestanite čistiti <em>za neurednim jedačem</em></h2>
    <p class="wsblato__p">Granule koje ispadnu iz zdjelice ostaju u vlaknima, a voda koju pas prolije nestane u otiraču umjesto da se razlije po kuhinji.</p>
    <p class="wsblato__p">Isto vrijedi i ispod mačjeg pijeska: pijesak koji mačka izbaci ostaje na otiraču, a ne u cijeloj kući. Jednom tjedno ga otresite vani, a kad zatreba – u perilicu.</p>
    <p class="wsblato__p">Sate tjedno koje ste trošili na brisanje oko zdjelica možete potrošiti na nešto ljepše.</p>
    <p class="wsblato__zak">Zadržava hranu, brzo upija vodu.</p></div>
</div></section>

<section class="wsblato__s"><div class="wsblato__v">
  <div class="wsblato__c"><div class="wsblato__kicker">Iskustva kupaca</div><h2 class="wsblato__h2">Kupci primjećuju <em>čišći dom i sretnije ljubimce</em></h2><p class="wsblato__p wsblato__uvod">Pogledajte zašto – riječi i fotografije onih koji DryStep već imaju kod kuće.</p></div>
  <div class="wsblato__grid wsblato__g2">
    <div class="wsblato__k wsblato__citat"><span class="wsblato__zv">★★★★★</span><p>Ne mogu dovoljno reći koliko je ovaj otirač praktičan i koliko psu ne smeta. Bez oklijevanja prođe preko njega, a šape su mu potpuno čiste kad uđe nakon igre vani.</p><span class="wsblato__ime">Danijela N., Zadar</span></div>
    <div class="wsblato__k wsblato__citat"><span class="wsblato__zv">★★★★★</span><p>Otkad koristim ovaj otirač, kuhinja mi je tako čista. Vrata iz dvorišta vode ravno u kuhinju i satima sam brisala blatne tragove koje je pas donio unutra. Štedim vrijeme i novac zahvaljujući ovom otiraču!</p><span class="wsblato__ime">Danijel S., Osijek</span></div>
  </div>
  <div class="wsblato__grid wsblato__kar">
    <?php foreach ( array( '01' => 'Mali pas na otiraču uz ulazna vrata', '03' => 'Dva psa na otiraču na ulazu u kuću', '04' => 'Otirač ispred vrata u garaži', '05' => 'Otirač uz perilicu u praonici', '06' => 'Otirač u kupaonici pokraj WC-a', '07' => 'Otirač ispred bijelih vrata na parketu', '08' => 'Otirač na pločicama uz ormarić', '09' => 'Otirač ispred stražnjih vrata', '10' => 'Otirač u kupaonici uz kadu', '11' => 'Otirač ispred tuša u kupaonici', '13' => 'Otirač na drvenom podu' ) as $wbn => $wbalt ) : ?>
    <div class="wsblato__k wsblato__foto"><img src="<?php echo esc_url( $wb . 'noriks-blato-kupac-' . $wbn . '.webp' ); ?>" alt="<?php echo esc_attr( $wbalt ); ?>" width="525" height="700"></div>
    <?php endforeach; ?>
  </div>
  <p class="wsblato__zak wsblato__c">Prosječna ocjena 4,8 – više od 120.000 kupaca vjeruje NORIKS-u.</p>
</div></section>

<section class="wsblato__s wsblato__s--bg npg-s"><?php $npg = array( 'izdelek' => 'NORIKS DryStep', 'barva' => '#f5c518' ); include __DIR__ . '/noriks-pogoji.php'; ?></section>

</div>
<style>
.wsblato{color:#1c1c1c;font-family:inherit}
.wsblato__s{padding:64px 0;background:#fff}.wsblato__s--bg{background:#fdf6d8}
.wsblato__v{width:100%;max-width:1240px;margin:0 auto;padding:0 24px;box-sizing:border-box}
.wsblato__c{text-align:center}
.wsblato__kicker{font-size:13px;letter-spacing:1.4px;text-transform:uppercase;color:#1d2b5b;margin:0 0 10px;font-weight:800;display:inline-flex;align-items:center;gap:10px}
.wsblato__kicker::before{content:"";width:26px;height:2px;background:#e0b100;display:inline-block}
.wsblato__h2{font-size:clamp(24px,3vw,34px);font-weight:800;line-height:1.2;margin:0 0 18px;color:#1c1c1c}.wsblato__h2 em{font-style:italic;color:#1d2b5b;background:linear-gradient(transparent 62%,#f9e27a 62%)}
.wsblato__p{font-size:15.5px;line-height:1.65;color:#333;margin:0 0 14px}
.wsblato__uvod{margin:0 auto 26px}
.wsblato__zak{font-size:16.5px;font-weight:800;line-height:1.5;margin:20px 0 0;color:#1d2b5b}
.wsblato__tmreza{display:grid;grid-template-columns:repeat(3,1fr);gap:18px;margin-top:8px}
.wsblato__tk{display:flex;align-items:center;gap:14px;background:#fff;border-radius:16px;padding:22px 20px;box-shadow:0 8px 24px rgba(29,43,91,.08);transition:transform .2s,box-shadow .2s}
.wsblato__tk:hover,.wsblato__k:hover{transform:translateY(-3px);box-shadow:0 14px 30px rgba(29,43,91,.13)}
.wsblato__ti{flex:0 0 52px;width:52px;height:52px;border-radius:50%;background:#fbe9a0;color:#1d2b5b;display:flex;align-items:center;justify-content:center;border:1.5px solid #e0b100}
.wsblato__tt strong{display:block;font-size:16.5px;font-weight:800;line-height:1.25}.wsblato__tt span{display:block;font-size:13.5px;line-height:1.4;color:#5a5f6b;margin-top:3px}
.wsblato__sred{display:grid;grid-template-columns:1fr minmax(260px,420px) 1fr;gap:36px;align-items:center}
.wsblato__sc{display:flex;flex-direction:column;gap:26px}
.wsblato__sf{display:flex;gap:14px;align-items:flex-start}.wsblato__sf img{width:56px;height:56px;flex:0 0 56px;border-radius:50%}
.wsblato__sf strong{display:block;font-size:17px;font-weight:800;margin:2px 0 4px}.wsblato__sf p{margin:0;font-size:14.5px;line-height:1.55;color:#444}
.wsblato__sm img{width:100%;height:auto;display:block;border-radius:16px}
.wsblato__dva{display:grid;grid-template-columns:1fr 1fr;gap:52px;align-items:center}
.wsblato__dva--rev>:first-child{order:2}
.wsblato__media{position:relative;border-radius:16px;overflow:hidden;box-shadow:0 10px 30px rgba(0,0,0,.10);aspect-ratio:4/5;background:#fff}
.wsblato__media img,.wsblato__media video{width:100%;height:100%;object-fit:cover;display:block}
.wsblato__media--siroka{aspect-ratio:16/9}
.wsblato__media--kv{aspect-ratio:1/1;align-self:center}
.wsblato__znacka{position:absolute;top:14px;left:14px;background:#1d2b5b;color:#fff;font-size:13px;font-weight:800;letter-spacing:1px;padding:6px 12px;border-radius:30px}
.wsblato__par{display:grid;grid-template-columns:1fr 1fr;gap:16px}
.wsblato__par figure{margin:0;border-radius:16px;overflow:hidden;box-shadow:0 10px 30px rgba(0,0,0,.10);background:#fff}
.wsblato__par img{width:100%;aspect-ratio:4/5;object-fit:cover;display:block}
.wsblato__par figcaption{padding:12px 14px;font-weight:800;font-size:15px;text-align:center}
.wsblato__ne{color:#c0392b}.wsblato__da{color:#1f8a4c}
.wsblato__tw{overflow-x:auto;margin:6px 0 4px}.wsblato__tab{width:100%;border-collapse:collapse;background:#fff;border-radius:14px;overflow:hidden;font-size:15px;box-shadow:0 6px 18px rgba(29,43,91,.08)}
.wsblato__tab th,.wsblato__tab td{padding:12px 14px;border-bottom:1px solid #eee;text-align:center}.wsblato__tab th{background:#1d2b5b!important;color:#fff!important;font-weight:700}
.wsblato__tab td:first-child,.wsblato__tab th:first-child{text-align:left;font-weight:700}.wsblato__tab--mi td{background:#fdf6d8}
@media (max-width:560px){.wsblato__tab{font-size:13px}.wsblato__tab th,.wsblato__tab td{padding:10px 6px}}
.wsblato__kv{list-style:none;margin:0 0 6px;padding:0}.wsblato__kv li{position:relative;padding-left:32px;margin:0 0 12px;font-size:15.5px;line-height:1.55;list-style:none}
.wsblato__kv li::before{content:"\2713";position:absolute;left:0;top:1px;width:22px;height:22px;border-radius:50%;background:#f5c518;color:#1d2b5b;font-weight:800;font-size:12px;display:flex;align-items:center;justify-content:center}
.wsblato__polna{border-radius:16px;overflow:hidden;box-shadow:0 10px 30px rgba(0,0,0,.10)}.wsblato__polna img{width:100%;height:auto;display:block}
.wsblato__grid{display:grid;gap:22px;margin-top:26px}.wsblato__g2{grid-template-columns:repeat(2,1fr)}.wsblato__g3{grid-template-columns:repeat(3,1fr)}.wsblato__g4{grid-template-columns:repeat(4,1fr)}
.wsblato__k{background:#fff;border-radius:16px;box-shadow:0 8px 24px rgba(29,43,91,.08);overflow:hidden;transition:transform .2s,box-shadow .2s}
.wsblato__korak,.wsblato__ik,.wsblato__citat{padding:26px 24px}
.wsblato__korak strong,.wsblato__ik strong{display:block;font-size:17px;font-weight:800;margin:12px 0 6px}.wsblato__korak p,.wsblato__ik p{margin:0;font-size:15px;line-height:1.55;color:#444}
.wsblato__ik{text-align:center}.wsblato__ik .wsblato__ti{margin:0 auto}
.wsblato__st{width:40px;height:40px;border-radius:50%;background:#1d2b5b;color:#fff;font-weight:800;display:flex;align-items:center;justify-content:center;font-size:16px}
.wsblato__tocke{list-style:none;margin:0 0 6px;padding:0;display:flex;flex-direction:column;gap:14px}
.wsblato__tocke li{display:flex;gap:16px;align-items:center;list-style:none;background:#fdf6d8;border-radius:14px;padding:10px 14px}
.wsblato__tocke img{width:64px;height:auto;flex:0 0 64px}
.wsblato__tocke strong{display:block;font-size:16px;font-weight:800}.wsblato__tocke p{margin:2px 0 0;font-size:14.5px;line-height:1.5;color:#444}
.wsblato__citat p{font-size:16px;line-height:1.6;color:#333;margin:8px 0 12px;font-style:italic}
.wsblato__zv{color:#e0a33c;letter-spacing:2px;font-size:17px}.wsblato__ime{display:block;font-weight:800;font-size:14.5px;color:#1d2b5b}
.wsblato__kar{grid-auto-flow:column;grid-auto-columns:calc((100% - 66px)/4);overflow-x:auto;scroll-snap-type:x mandatory;scrollbar-width:none;padding-bottom:6px}
.wsblato__kar::-webkit-scrollbar{display:none}.wsblato__kar>*{scroll-snap-align:start}
.wsblato__foto img{width:100%;aspect-ratio:3/4;object-fit:cover;display:block}
.wsblato__karw{position:relative}
.wsblato__pus{position:absolute;top:50%;transform:translateY(-50%);width:42px;height:42px;border-radius:50%;border:0;background:#fff;box-shadow:0 4px 14px rgba(0,0,0,.18);font-size:24px;line-height:42px;cursor:pointer;z-index:2;color:#1d2b5b;padding:0}
.wsblato__pus--l{left:-14px}.wsblato__pus--d{right:-14px}
@media (max-width:960px){.wsblato__tmreza{grid-template-columns:1fr 1fr}.wsblato__g4{grid-template-columns:1fr 1fr}}
@media (max-width:860px){.wsblato__s{padding:44px 0}.wsblato__dva{grid-template-columns:1fr;gap:24px}.wsblato__dva--rev>:first-child{order:0}
.wsblato__sred{grid-template-columns:1fr;gap:22px}.wsblato__sm{order:-1}.wsblato__g3,.wsblato__g2{grid-template-columns:1fr}
.wsblato__kar{grid-auto-columns:72%}.wsblato__pus--l{left:4px}.wsblato__pus--d{right:4px}}
@media (max-width:767px){.wsblato__v{padding:0 16px}.wsblato__tk{flex-direction:column;text-align:center;padding:18px 12px;gap:10px}.wsblato__tt strong{font-size:15px}}
@media (max-width:420px){.wsblato__g4{grid-template-columns:1fr 1fr;gap:12px}.wsblato__ik{padding:18px 12px}}
</style>
<script>
(function(){document.querySelectorAll('.wsblato__kar').forEach(function(k){
  var w=document.createElement('div');w.className='wsblato__karw';k.parentNode.insertBefore(w,k);w.appendChild(k);
  ['l','d'].forEach(function(s){var b=document.createElement('button');b.type='button';b.className='wsblato__pus wsblato__pus--'+s;b.setAttribute('aria-label',s==='l'?'Prethodno':'Sljedeće');b.innerHTML=s==='l'?'&#8249;':'&#8250;';
    b.addEventListener('click',function(){var x=k.firstElementChild;var d=x?x.getBoundingClientRect().width+22:300;k.scrollBy({left:s==='l'?-d:d,behavior:'smooth'});});w.appendChild(b);});
});})();
</script>
