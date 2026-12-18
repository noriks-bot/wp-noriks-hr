/* NORIKS TOP7: galerija, kolicina in cene, kupon, odstevalnik, drsnik, sneg */
(function () {
  var $ = function (s, r) { return (r || document).querySelector(s); }, $$ = function (s, r) { return [].slice.call((r || document).querySelectorAll(s)); };
  var REDNA = 22.5, CENE = [[10, 10.4], [7, 11.1], [5, 11.5], [3, 12.5], [1, 13.9]], PRAG = 70;
  var cena = function (k) { for (var i = 0; i < CENE.length; i++) if (k >= CENE[i][0]) return CENE[i][1]; return 13.9; };
  var eur = function (v) { return '€' + (Math.round(v * 100 + 1e-6) / 100).toFixed(2).replace('.', ','); };
  var daj = function (r, s, t) { $$('[data-' + s + ']', r).forEach(function (e) { e.textContent = t; }); };
  var stekl = function (n) { return n === 1 ? 'steklenico' : n === 2 ? 'steklenici' : n < 5 ? 'steklenice' : 'steklenic'; };

  function osvezi(f, k) {
    var c = cena(k), s = c * k;
    [f, $('.t7-lepi')].forEach(function (r) { if (!r) return; daj(r, 'cena', eur(c)); daj(r, 'skupaj', eur(s)); });
    daj(f, 'cena15', eur(c * 0.85)); daj(f, 'proc', Math.round((1 - c / REDNA) * 100)); daj(f, 'redna', eur(REDNA * k));
    daj(f, 'prihranek', eur((REDNA - c) * k)); daj(f, 'pijac', 17 * k);
    daj(f, 'dostava', s >= PRAG ? 'Brezplačna dostava je vključena' : 'Brezplačna dostava pri naročilu nad 70 €');
    var n = CENE.slice().reverse().filter(function (x) { return x[0] > k; })[0], p = $('[data-nasvet]', f), b = $('[data-crta]', f);
    if (p) p.innerHTML = n ? 'Dodajte še ' + (n[0] - k) + ' ' + stekl(n[0] - k) + ' → <b>' + eur(n[1]) + '/steklenico</b> <i class="t7-zn">−' + Math.round((1 - n[1] / REDNA) * 100) + ' %</i>' : '<b>Izbrali ste najugodnejšo ceno na steklenico.</b>';
    if (b) b.style.width = Math.min(100, k * 10) + '%';
  }
  var kosara = function () { var b = $('.xoo-wsc-basket'); if (b && !$('.xoo-wsc-cart-active')) b.click(); };
  $$('[href="#kosarica"]').forEach(function (a) { a.addEventListener('click', function (e) { e.preventDefault(); kosara(); }); });
  if (location.hash === '#kosarica') { history.replaceState(null, '', location.pathname); var cakaj = 40, cas = setInterval(function () { if ($('.xoo-wsc-basket')) { clearInterval(cas); setTimeout(kosara, 300); } else if (!--cakaj) clearInterval(cas); }, 250); }
  var info = $('.t7-info'), kol = function () { return 1; };
  if (info) {
    var q = $('[name=quantity]', info);
    kol = function () { return Math.max(1, Math.min(30, parseInt(q.value, 10) || 1)); };
    $$('[data-kol]', info).forEach(function (b) { b.onclick = function () { q.value = Math.max(1, Math.min(30, kol() + +b.dataset.kol)); osvezi(info, kol()); }; });
    q.oninput = function () { osvezi(info, kol()); };
    $$('[data-paket]', info).forEach(function (b) { b.addEventListener('click', function () { q.value = b.dataset.paket; osvezi(info, kol()); }); });
    osvezi(info, 1);
    var lepi = $('.t7-lepi'), gumb = $('.t7-btn-v', info);
    $('[data-oddaj]').onclick = function (e) { e.preventDefault(); gumb.click(); };
    if ('IntersectionObserver' in window) new IntersectionObserver(function (e) { lepi.hidden = e[0].isIntersecting || e[0].boundingClientRect.top > 0; }).observe(gumb);
  }
  var pon = $('.t7-ponudba');
  if (pon) {
    var izb = function () { var r = $('[name=quantity]:checked', pon); osvezi(pon, +r.value); $('[data-pon-slika]', pon).innerHTML = $('template', r.parentNode).innerHTML; };
    pon.addEventListener('change', izb); izb();
  }
  $$('[data-kupon]').forEach(function (b) {
    b.onclick = function () {
      var f = b.closest('form'), h = $('[name=t7_kupon]', f); h.value = h.value ? '' : '1';
      b.classList.toggle('on', !!h.value); $('span', b).textContent = h.value ? '✓ −15 % bo v košarici' : 'Aktiviraj božično ponudbo';
      if (f === info) osvezi(info, kol());
    };
  });
  $$('[data-kopiraj]').forEach(function (b) {
    b.addEventListener('click', function () {
      if (navigator.clipboard) navigator.clipboard.writeText(b.dataset.kopiraj).catch(function () {});
      b.classList.add('kopirano'); setTimeout(function () { b.classList.remove('kopirano'); }, 1600);
    });
  });
  var sl = $$('.t7-gal-v img'), ma = $$('[data-slika]'), z = 0;
  var pok = function (i) { z = (i + sl.length) % sl.length; sl.forEach(function (e, n) { e.classList.toggle('on', n === z); }); ma.forEach(function (e, n) { e.classList.toggle('on', n === z); }); };
  ma.forEach(function (b) { b.onclick = function () { pok(+b.dataset.slika); }; });
  $$('[data-gal]').forEach(function (b) { b.onclick = function () { pok(z + +b.dataset.gal); }; });
  $$('.t7-dr input').forEach(function (r) { r.oninput = function () { r.parentNode.style.setProperty('--x', r.value + '%'); }; });
  var ura = $('.t7-ura');
  if (ura) {
    var t = function () {
      var s = Math.floor((new Date(ura.dataset.do) - Date.now()) / 1000);
      if (s <= 0) { $('.t7-promo').hidden = true; return; }
      $('[data-d]', ura).textContent = Math.floor(s / 86400); $('[data-h]', ura).textContent = Math.floor(s / 3600) % 24; $('[data-m]', ura).textContent = Math.floor(s / 60) % 60; $('[data-s]', ura).textContent = s % 60;
    }; t(); setInterval(t, 1000);
  }
  $$('[data-novice]').forEach(function (f) { f.onsubmit = function (e) { e.preventDefault(); $('[role=status]', f).textContent = 'Prijava na novice še ni povezana (demo).'; }; });
  if (!matchMedia('(prefers-reduced-motion: reduce)').matches) {
    var d = document.createElement('div'); d.className = 't7-sneg'; d.setAttribute('aria-hidden', 'true');
    for (var i = 0; i < 22; i++) d.innerHTML += '<i style="left:' + (i * 4.6) + '%;animation-duration:' + (9 + i * 7 % 9) + 's;animation-delay:-' + (i * 3 % 14) + 's"></i>';
    document.body.appendChild(d);
  }
})();
