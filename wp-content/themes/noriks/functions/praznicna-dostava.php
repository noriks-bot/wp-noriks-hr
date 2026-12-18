<?php
/**
 * Praznicna dostava: rdece obvestilo v okvircku "Dostava od ... do ..." pod gumbom za kosarico.
 * [praznicna-dostava 2026-12-18]
 *
 * Besedilo menja JS po datumu trga (stran je v LiteSpeed cache do 7 dni, zato PHP sam ne zadosca).
 * ZACASNO: prikaz samo na dev* domenah, dokler Dejan ne potrdi -> noriks_pd_vklopljeno().
 * Predogled na devu: ?pd_datum=2026-12-23 (drug dan), ?pd=2 (obvestilo NAMESTO datumov dostave).
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function noriks_pd_vklopljeno() {
    return strpos( (string) wp_parse_url( home_url(), PHP_URL_HOST ), 'dev' ) === 0;
}

function noriks_pd_nastavitve() {
    return array(
        'pas'     => 'Europe/Zagreb',
        'konec'   => '2027-01-08', // od tega dne obvestila ni vec
        'razpored' => array(       // od (vkljucno, 00:00) => besedilo
            array( '2026-12-17', '🎄 Narudžbe zaprimljene sada bit će dostavljene nakon Božića, od 28. 12.' ),
            array( '2026-12-22', 'Narudžbe zaprimljene sada bit će dostavljene do Nove godine ili od 4. 1.' ),
            array( '2026-12-30', 'Narudžbe zaprimljene sada bit će dostavljene nakon Nove godine, od 4. 1.' ),
        ),
    );
}

function noriks_praznicna_dostava() {
    if ( ! noriks_pd_vklopljeno() ) { return; }
    $n   = noriks_pd_nastavitve();
    $dev = strpos( (string) wp_parse_url( home_url(), PHP_URL_HOST ), 'dev' ) === 0;
    ?>
    <p class="nor-pd" hidden style="color:#d0021b;font-size:14px;font-weight:700;line-height:1.4;margin:0 0 6px;"></p>
    <script data-no-optimize="1" data-no-defer="1">
    (function(){
      var n=<?php echo wp_json_encode( $n, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG ); ?>, p=document.currentScript.previousElementSibling, box=p.parentNode, dan='';
      try{ new Intl.DateTimeFormat('en-US',{timeZone:n.pas,year:'numeric',month:'2-digit',day:'2-digit'}).formatToParts(new Date()).forEach(function(x){ if(x.type!=='literal') dan+=x.type+':'+x.value+';'; });
        dan=/year:(\d+)/.exec(dan)[1]+'-'+/month:(\d+)/.exec(dan)[1]+'-'+/day:(\d+)/.exec(dan)[1];
      }catch(e){ return; }
      <?php if ( $dev ) : ?>
      var q=new URLSearchParams(location.search); dan=q.get('pd_datum')||dan;
      if(q.get('pd')==='2'&&dan<n.konec){ var s=document.createElement('style'); s.textContent='.shipping-box .shipping-title,.shipping-box .shipping-sub{display:none!important}.shipping-box .nor-pd{margin:0!important}'; document.head.appendChild(s); }
      <?php endif; ?>
      var t=''; if(dan<n.konec){ n.razpored.forEach(function(r){ if(dan>=r[0]) t=r[1]; }); }
      if(t){ p.textContent=t; p.hidden=false; }
    })();
    </script>
    <?php
}
