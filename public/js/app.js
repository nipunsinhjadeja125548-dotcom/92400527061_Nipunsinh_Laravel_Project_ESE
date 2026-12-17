(function () {
  const root = document.documentElement;

  // Dark / light theme
  document.querySelectorAll('[data-theme-toggle]').forEach(b => b.addEventListener('click', () => {
    const t = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
    root.setAttribute('data-theme', t); root.setAttribute('data-bs-theme', t);
    try { localStorage.setItem('theme', t); } catch (e) {}
  }));

  // Mobile sidebar
  const sb = document.getElementById('sidebar');
  document.getElementById('sidebarToggle')?.addEventListener('click', e => { e.stopPropagation(); sb.classList.toggle('open'); });
  document.addEventListener('click', e => { if (sb && !sb.contains(e.target)) sb.classList.remove('open'); });

  // Animated counters
  document.querySelectorAll('[data-count]').forEach(el => {
    const end = +el.dataset.count, t0 = performance.now(), dur = 900;
    const tick = n => { const p = Math.min((n - t0) / dur, 1); el.textContent = Math.round(end * (1 - Math.pow(1 - p, 3))); if (p < 1) requestAnimationFrame(tick); };
    requestAnimationFrame(tick);
  });

  // Copy coupon code
  document.querySelectorAll('[data-copy]').forEach(btn => btn.addEventListener('click', async () => {
    try { await navigator.clipboard.writeText(btn.dataset.copy); } catch (e) {}
    const i = btn.querySelector('i'); btn.classList.add('copied'); i.className = 'bi bi-check2';
    setTimeout(() => { btn.classList.remove('copied'); i.className = 'bi bi-clipboard'; }, 1500);
  }));

  // Delete confirmation modal
  const modalEl = document.getElementById('deleteModal');
  if (modalEl && window.bootstrap) {
    const modal = new bootstrap.Modal(modalEl);
    document.querySelectorAll('[data-delete]').forEach(b => b.addEventListener('click', () => {
      document.getElementById('deleteForm').action = b.dataset.delete;
      document.getElementById('deleteCode').textContent = b.dataset.code;
      modal.show();
    }));
  }

  // Generate random code + live ticket preview
  const form = document.querySelector('[data-coupon-form]');
  if (form) {
    const f = n => form.elements[n];
    const $ = id => document.getElementById(id);
    const update = () => {
      const type = f('discountType').value, v = parseFloat(f('discountValue').value);
      $('pvCode').textContent = f('couponCode').value.toUpperCase() || 'YOURCODE';
      $('pvVal').textContent = isNaN(v) ? '0' : (type === 'Fixed' ? '₹' + v : v + '%');
      $('pvType').textContent = type || 'Discount';
      $('pvDates').textContent = (f('validFrom').value || '--') + '  →  ' + (f('validUntil').value || '--');
      $('pvStatus').textContent = f('status').value;
      $('pvTicket').classList.toggle('is-off', f('status').value === 'Inactive');
    };
    form.addEventListener('input', update); form.addEventListener('change', update); update();
    $('genCode')?.addEventListener('click', () => {
      const c = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789'; let s = 'SAVE';
      for (let i = 0; i < 6; i++) s += c[Math.floor(Math.random() * c.length)];
      f('couponCode').value = s; update();
    });
  }
})();
