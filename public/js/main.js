/* ── Navbar scroll effect ──────────────────────────────────────── */
const nav = document.querySelector('.site-nav');
if (nav) {
  const onScroll = () => nav.classList.toggle('scrolled', window.scrollY > 60);
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();
}

/* ── Room picker logic (reservation page) ─────────────────────── */
document.querySelectorAll('.room-pick-card').forEach(card => {
  card.addEventListener('click', () => {
    const radio = card.querySelector('input[type="radio"]');
    if (!radio) return;
    radio.checked = true;
    document.querySelectorAll('.room-pick-card').forEach(c => c.classList.remove('selected'));
    card.classList.add('selected');
    updateSummary();
  });
});

function updateSummary() {
  const selected = document.querySelector('.room-pick-card.selected');
  const checkIn  = document.getElementById('check_in')?.value;
  const checkOut = document.getElementById('check_out')?.value;
  const guests   = document.getElementById('guests')?.value;

  const elRoom    = document.getElementById('sum-room');
  const elNights  = document.getElementById('sum-nights');
  const elGuests  = document.getElementById('sum-guests');
  const elTotal   = document.getElementById('sum-total');

  if (elRoom && selected) {
    const name  = selected.querySelector('h6')?.textContent || '-';
    const price = parseFloat(selected.dataset.price || 0);
    elRoom.textContent = name;

    let nights = 0;
    if (checkIn && checkOut) {
      const d1 = new Date(checkIn), d2 = new Date(checkOut);
      nights = Math.max(0, Math.round((d2 - d1) / 86400000));
    }
    if (elNights)  elNights.textContent  = nights + (nights === 1 ? ' night' : ' nights');
    if (elGuests)  elGuests.textContent  = (guests || 1) + ' guest(s)';
    if (elTotal)   elTotal.textContent   = nights > 0
      ? '$' + (price * nights).toFixed(2)
      : '—';
  }
}

['check_in','check_out','guests'].forEach(id => {
  const el = document.getElementById(id);
  if (el) el.addEventListener('change', updateSummary);
});

/* ── Set today as min date for check-in ───────────────────────── */
const ciInput = document.getElementById('check_in');
const coInput = document.getElementById('check_out');
if (ciInput) {
  const today = new Date().toISOString().split('T')[0];
  ciInput.min = today;
  if (!ciInput.value) ciInput.value = today;

  ciInput.addEventListener('change', () => {
    if (coInput) {
      coInput.min = ciInput.value;
      if (coInput.value && coInput.value <= ciInput.value) {
        const next = new Date(ciInput.value);
        next.setDate(next.getDate() + 1);
        coInput.value = next.toISOString().split('T')[0];
      }
      updateSummary();
    }
  });
}

/* ── Admin sidebar toggle (mobile) ───────────────────────────── */
const sidebarToggle = document.getElementById('sidebarToggle');
const sidebar       = document.querySelector('.admin-sidebar');
if (sidebarToggle && sidebar) {
  sidebarToggle.addEventListener('click', () => sidebar.classList.toggle('open'));
}

/* ── Auto-dismiss alerts ─────────────────────────────────────── */
document.querySelectorAll('.alert-auto').forEach(el => {
  setTimeout(() => {
    el.style.transition = 'opacity .5s ease';
    el.style.opacity = '0';
    setTimeout(() => el.remove(), 500);
  }, 4000);
});

/* ── Confirm delete ──────────────────────────────────────────── */
document.querySelectorAll('[data-confirm]').forEach(el => {
  el.addEventListener('click', e => {
    if (!confirm(el.dataset.confirm || 'Are you sure?')) e.preventDefault();
  });
});

/* ── Initialize summary on page load ─────────────────────────── */
document.addEventListener('DOMContentLoaded', () => {
  const preSelected = document.querySelector('.room-pick-card.selected');
  if (preSelected) updateSummary();
});
