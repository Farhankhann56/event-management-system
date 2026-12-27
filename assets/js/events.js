/* GDC Events Portal — events.js */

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
  renderCountdown('cd4', '2026-07-10T08:00:00');
  renderCountdown('cd5', '2026-06-22T14:00:00');
  renderCountdown('cd6', '2026-06-28T11:00:00');

  // ── Filter pills ──
  const pills = document.querySelectorAll('.pill');
  pills.forEach(pill => {
    pill.addEventListener('click', () => {
      pills.forEach(p => p.classList.remove('active'));
      pill.classList.add('active');
      filterEvents();
    });
  });

  // ── Filter + Search + Sort ──
  function filterEvents() {
    const activeCat = document.querySelector('.pill.active').dataset.cat;
    const searchVal = document.getElementById('searchInput').value.toLowerCase().trim();
    const sortVal = document.getElementById('sortSelect').value;
    const grid = document.getElementById('eventsGrid');
    const cards = Array.from(grid.querySelectorAll('.event-card'));
    let visibleCount = 0;

    cards.forEach(card => {
      const matchesCat = activeCat === 'all' || card.dataset.cat === activeCat;
      const matchesSearch = card.dataset.title.includes(searchVal);
      const show = matchesCat && matchesSearch;
      card.style.display = show ? '' : 'none';
      if (show) visibleCount++;
    });

    // Sort
    const visibleCards = cards.filter(c => c.style.display !== 'none');
    visibleCards.sort((a, b) => {
      if (sortVal === 'date-asc') return new Date(a.dataset.date) - new Date(b.dataset.date);
      if (sortVal === 'date-desc') return new Date(b.dataset.date) - new Date(a.dataset.date);
      if (sortVal === 'seats') {
        const seatsA = parseInt(a.querySelector('.event-seats span').textContent) || 0;
        const seatsB = parseInt(b.querySelector('.event-seats span').textContent) || 0;
        return seatsB - seatsA;
      }
      return 0;
    });
    visibleCards.forEach(c => grid.appendChild(c));

    // results count
    document.getElementById('resultsCount').innerHTML =
      `Showing <span>${visibleCount}</span> of <span>${cards.length}</span> events`;

    // no results state
    document.getElementById('noResults').classList.toggle('show', visibleCount === 0);
    grid.style.display = visibleCount === 0 ? 'none' : 'grid';
  }

  document.getElementById('searchInput').addEventListener('input', filterEvents);

  // ── Scroll reveal ──
  const obs = new IntersectionObserver((entries) => {
    entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('visible'); obs.unobserve(e.target); } });
  }, { threshold: 0.1 });
  document.querySelectorAll('.reveal').forEach(el => obs.observe(el));
