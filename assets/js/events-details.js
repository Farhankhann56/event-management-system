/* GDC Events Portal — events-details.js */

  // ── Big countdown ──
  function renderCountdownBig(id, targetDate) {
    const el = document.getElementById(id);
    if (!el) return;
    function update() {
      const diff = new Date(targetDate) - new Date();
      if (diff <= 0) { el.innerHTML = '<div class="cd-unit-big"><div class="cd-num-big" style="color:var(--success);">Live</div><div class="cd-lbl-big">Event Started</div></div>'; return; }
      const d = Math.floor(diff / 86400000);
      const h = Math.floor((diff % 86400000) / 3600000);
      const m = Math.floor((diff % 3600000) / 60000);
      const s = Math.floor((diff % 60000) / 1000);
      el.innerHTML = `
        <div class="cd-unit-big"><div class="cd-num-big">${String(d).padStart(2,'0')}</div><div class="cd-lbl-big">Days</div></div>
        <div class="cd-unit-big"><div class="cd-num-big">${String(h).padStart(2,'0')}</div><div class="cd-lbl-big">Hours</div></div>
        <div class="cd-unit-big"><div class="cd-num-big">${String(m).padStart(2,'0')}</div><div class="cd-lbl-big">Mins</div></div>
        <div class="cd-unit-big"><div class="cd-num-big">${String(s).padStart(2,'0')}</div><div class="cd-lbl-big">Secs</div></div>`;
    }
    update(); setInterval(update, 1000);
  }
  renderCountdownBig('cdBig', '2026-06-20T10:00:00');
