 // ── Countdown timers ──
  function renderCountdown(id, targetDate) {
    const el = document.getElementById(id);
    if (!el) return;
    function update() {
      const diff = new Date(targetDate) - new Date();
      if (diff <= 0) { el.innerHTML = '<span style="color:var(--cyan);font-size:.85rem;font-weight:600;">Event Started!</span>'; return; }
      const d = Math.floor(diff / 86400000);
      const h = Math.floor((diff % 86400000) / 3600000);
      const m = Math.floor((diff % 3600000) / 60000);
      const s = Math.floor((diff % 60000) / 1000);
      el.innerHTML = `
        <div class="cd-unit"><div class="cd-num">${String(d).padStart(2,'0')}</div><div class="cd-lbl">Days</div></div>
        <div class="cd-unit"><div class="cd-num">${String(h).padStart(2,'0')}</div><div class="cd-lbl">Hrs</div></div>
        <div class="cd-unit"><div class="cd-num">${String(m).padStart(2,'0')}</div><div class="cd-lbl">Min</div></div>
        <div class="cd-unit"><div class="cd-num">${String(s).padStart(2,'0')}</div><div class="cd-lbl">Sec</div></div>`;
    }
    update(); setInterval(update, 1000);
  }
  renderCountdown('cd1', '2026-06-20T10:00:00');
  renderCountdown('cd2', '2026-06-25T09:00:00');
  renderCountdown('cd3', '2026-07-01T08:00:00');

  // ── Scroll reveal ──
  const obs = new IntersectionObserver((entries) => {
    entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('visible'); obs.unobserve(e.target); } });
  }, { threshold: 0.12 });
  document.querySelectorAll('.reveal').forEach(el => obs.observe(el));