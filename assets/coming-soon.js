  // La luna è un piccolo pendolo: si spinge col dito, col mouse o con Invio/Spazio.
  (() => {
    const luna = document.querySelector('.luna');
    if (!luna) return;
    const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
    const filo = luna.querySelector('.filo');
    let angolo = 0, velocita = 0, trascina = null, raf = null;

    function disegna() {
      luna.style.rotate = angolo.toFixed(3) + 'deg';
    }
    function passo() {
      if (trascina === null) {
        velocita += -angolo * 0.012;   // richiamo
        velocita *= 0.985;              // attrito
        angolo += velocita;
      }
      disegna();
      if (trascina !== null || Math.abs(angolo) > 0.02 || Math.abs(velocita) > 0.02) {
        raf = requestAnimationFrame(passo);
      } else { angolo = 0; velocita = 0; disegna(); raf = null; }
    }
    function avvia() { if (!raf) raf = requestAnimationFrame(passo); }
    function spinta(forza) { if (reduce) return; velocita += forza; avvia(); }

    luna.addEventListener('pointerdown', e => {
      if (reduce) return;
      luna.setPointerCapture(e.pointerId);
      luna.style.cursor = 'grabbing';
      trascina = { x: e.clientX, a: angolo };
      avvia();
    });
    luna.addEventListener('pointermove', e => {
      if (trascina === null) return;
      const nuovo = Math.max(-4, Math.min(4, trascina.a - (e.clientX - trascina.x) * 0.03));
      velocita = nuovo - angolo;
      angolo = nuovo;
    });
    const rilascia = () => {
      if (trascina === null) return;
      trascina = null; luna.style.cursor = '';
      if (Math.abs(velocita) < 0.05) velocita = (Math.random() > .5 ? 1 : -1) * 0.18;
    };
    luna.addEventListener('pointerup', rilascia);
    luna.addEventListener('pointercancel', rilascia);
    luna.addEventListener('keydown', e => {
      if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); spinta(angolo >= 0 ? 0.25 : -0.25); }
    });
    // un piccolo dondolio quando la luna ha finito di scendere
    setTimeout(() => spinta(0.12), reduce ? 0 : 2100);
  })();
