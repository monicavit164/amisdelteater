/**
 * Home, sezione "Cosa facciamo": linea tratteggiata "di volo" che passa dietro le tre foto,
 * con giri morbidi tra una riga e l'altra e un aeroplanino di carta alla fine.
 * Calcolata sulle posizioni vere delle foto (si ridisegna al ridimensionamento).
 * Solo da 782 px in su: sul telefono passerebbe sopra i testi.
 */
(function () {
  var sez = document.querySelector('.amis-cosa'); if (!sez) return;
  var righe = [].slice.call(sez.querySelectorAll('.amis-anima')).slice(0, 3); if (righe.length < 3) return;
  var foto = righe.map(function (r) { return r.querySelector('.wp-block-image'); });
  var testi = righe.map(function (r) { return [].filter.call(r.children, function (c) { return !c.querySelector('.wp-block-image'); })[0]; });
  if (foto.indexOf(null) > -1) return;
  sez.classList.add('amis-volo');
  var NS = 'http://www.w3.org/2000/svg';
  function el(n, a) { var e = document.createElementNS(NS, n); for (var k in a) e.setAttribute(k, a[k]); return e; }
  var dietro = el('svg', { 'class': 'volo-svg', 'aria-hidden': 'true' }), scia = el('path', { 'class': 'volo-scia' });
  dietro.appendChild(scia); sez.insertBefore(dietro, sez.firstChild);
  var sopra = el('svg', { 'class': 'volo-svg volo-sopra', 'aria-hidden': 'true' }), aereo = el('g', {});
  aereo.innerHTML = '<polygon points="0,0 -46,-17 -21,1" fill="#fbf3e4"/><polygon points="0,0 -21,1 -34,13" fill="#ead6c1"/><polygon points="-21,1 -27,4 -34,13" fill="#d2b79e"/><line x1="0" y1="0" x2="-27" y2="4"/>';
  aereo.setAttribute('class', 'volo-aereo'); sopra.appendChild(aereo); sez.appendChild(sopra);

  // Catmull-Rom campionata: curva morbida che passa per i punti
  function spline(P, passi) {
    var out = [];
    for (var i = 0; i < P.length - 1; i++) {
      var p0 = P[i - 1] || P[i], p1 = P[i], p2 = P[i + 1], p3 = P[i + 2] || p2;
      for (var j = 0; j < passi; j++) {
        var t = j / passi, t2 = t * t, t3 = t2 * t;
        out.push([0.5 * (2 * p1[0] + (-p0[0] + p2[0]) * t + (2 * p0[0] - 5 * p1[0] + 4 * p2[0] - p3[0]) * t2 + (-p0[0] + 3 * p1[0] - 3 * p2[0] + p3[0]) * t3),
                  0.5 * (2 * p1[1] + (-p0[1] + p2[1]) * t + (2 * p0[1] - 5 * p1[1] + 4 * p2[1] - p3[1]) * t2 + (-p0[1] + 3 * p1[1] - 3 * p2[1] + p3[1]) * t3)]);
      }
    }
    out.push(P[P.length - 1]); return out;
  }
  // ricampiona a passo costante (in px) lungo la curva
  function ricampiona(Q, passo) {
    var out = [Q[0]], resto = 0;
    for (var i = 1; i < Q.length; i++) {
      var a = Q[i - 1], b = Q[i], dx = b[0] - a[0], dy = b[1] - a[1], L = Math.hypot(dx, dy), pos = passo - resto;
      while (pos <= L) { out.push([a[0] + dx * pos / L, a[1] + dy * pos / L]); pos += passo; }
      resto = L - (pos - passo);
    }
    return out;
  }
  // aggiunge n giri tondi (trocoide): la curva resta morbida in ogni punto, senza punte
  function giri(Q, centro, n, raggio, passo, verso) {
    var rk = 1.9, lung = Math.round(n * 2 * Math.PI * raggio / rk / passo), i0 = Math.max(1, centro - Math.round(lung / 2));
    var out = Q.map(function (p) { return p.slice(); });
    for (var k = 0; k <= lung && i0 + k < Q.length - 1; k++) {
      var i = i0 + k, th = 2 * Math.PI * n * k / lung;
      var a = Q[i - 1], b = Q[i + 1], tx = b[0] - a[0], ty = b[1] - a[1], tl = Math.hypot(tx, ty) || 1; tx /= tl; ty /= tl;
      var nx = ty * verso, ny = -tx * verso;
      out[i][0] += raggio * Math.sin(th) * tx + raggio * (1 - Math.cos(th)) * nx;
      out[i][1] += raggio * Math.sin(th) * ty + raggio * (1 - Math.cos(th)) * ny;
    }
    return out;
  }
  function vicino(Q, p) { var m = 0, d = 1e9; Q.forEach(function (q, i) { var e = Math.hypot(q[0] - p[0], q[1] - p[1]); if (e < d) { d = e; m = i; } }); return m; }

  function disegna() {
    var s = sez.getBoundingClientRect(), riga = righe[0].getBoundingClientRect();
    var on = window.innerWidth >= 782; dietro.style.display = sopra.style.display = on ? '' : 'none'; if (!on) return;
    var X0 = riga.left - s.left, W = riga.right - s.left;
    var f = foto.map(function (e) { var r = e.getBoundingClientRect(); return { x: r.left - s.left + r.width / 2, y: r.top - s.top + r.height / 2, w: r.width, h: r.height, l: r.left - s.left, r: r.right - s.left, t: r.top - s.top, b: r.bottom - s.top }; });
    var t3 = testi[2], tb = t3 ? t3.getBoundingClientRect().bottom - s.top : f[2].b, tl = t3 ? t3.getBoundingClientRect().left - s.left : f[2].r;
    var c = (X0 + W) / 2, g1 = (f[0].b + f[1].t) / 2, g2 = (f[1].b + f[2].t) / 2;
    var P = [[f[0].l - 30, f[0].t - 90], [f[0].x - f[0].w * 0.12, f[0].y - f[0].h * 0.1],
             [f[0].x + f[0].w * 0.3, g1], [f[1].x - f[1].w * 0.3, g1],
             [f[1].x + f[1].w * 0.08, f[1].y],
             [f[1].x - f[1].w * 0.3, g2], [f[2].x + f[2].w * 0.3, g2],
             [f[2].x + f[2].w * 0.05, f[2].y + f[2].h * 0.05], [f[2].r + 40, f[2].b - 6], [tl + (W - tl) * 0.5, tb + 34], [W - 70, tb - 8]];
    var passo = 2, Q = ricampiona(spline(P, 60), passo);
    Q = giri(Q, vicino(Q, [c, g1]), 3, 20, passo, 1);
    Q = giri(Q, vicino(Q, [c, g2]), 2, 20, passo, 1);
    var d = 'M' + Q.map(function (p) { return p[0].toFixed(1) + ',' + p[1].toFixed(1); }).join('L');
    scia.setAttribute('d', d);
    var a = Q[Q.length - 1], b = Q[Q.length - 6], ang = Math.atan2(a[1] - b[1], a[0] - b[0]), sc = 1.5;
    aereo.setAttribute('transform', 'translate(' + (a[0] + 46 * sc * Math.cos(ang)) + ',' + (a[1] + 46 * sc * Math.sin(ang)) + ') rotate(' + ang * 180 / Math.PI + ') scale(' + sc + ')');
  }
  var t; function poi() { clearTimeout(t); t = setTimeout(disegna, 60); }
  disegna(); window.addEventListener('resize', poi);
  [].forEach.call(sez.querySelectorAll('img'), function (i) { if (!i.complete) i.addEventListener('load', poi); });
})();
