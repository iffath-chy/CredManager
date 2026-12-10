// ---------- helpers ----------
const CSRF = document.querySelector('meta[name="csrf"]').content;
const BASE = document.querySelector('link[href*="style.css"]').getAttribute('href').replace('/assets/css/style.css', '');

async function post(url, data) {
  const body = data instanceof FormData ? data : new URLSearchParams(data);
  try {
    const res = await fetch(url, { method: 'POST', body, headers: { 'X-CSRF-Token': CSRF } });
    return await res.json();
  } catch (e) {
    return { ok: false, message: 'Network problem, please try again.' };
  }
}
function toast(el, ok, msg) {
  el.innerHTML = `<div class="alert alert-${ok ? 'success' : 'danger'} py-2 mb-0">${msg.replace(/</g, '&lt;')}</div>`;
}
function setLoading(btn, on) {
  btn.disabled = on;
  btn.querySelector('.spinner-border')?.classList.toggle('d-none', !on);
}

// ---------- dark mode (saved per user) ----------
document.querySelectorAll('.js-theme').forEach(btn => btn.addEventListener('click', async () => {
  const next = document.documentElement.dataset.bsTheme === 'dark' ? 'light' : 'dark';
  document.documentElement.dataset.bsTheme = next;
  await post(BASE + '/api/theme.php', { theme: next });   // silently saves; ignored if logged out
}));

// ---------- delete a row without reloading ----------
document.querySelectorAll('.js-delete').forEach(btn => btn.addEventListener('click', async () => {
  if (!confirm('Delete this item? This cannot be undone.')) return;
  const original = btn.textContent;
  btn.disabled = true; btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';
  const r = await post(BASE + '/' + btn.dataset.url, { id: btn.dataset.id, action: 'delete' });
  if (r.ok) document.getElementById(btn.dataset.row)?.remove();
  else { alert(r.message); btn.disabled = false; btn.textContent = original; }
}));

// ---------- record a repayment ----------
const repayForm = document.getElementById('repayForm');
if (repayForm) repayForm.addEventListener('submit', async e => {
  e.preventDefault();
  const msg = document.getElementById('repayMsg'), btn = document.getElementById('repayBtn');
  const amount = parseFloat(repayForm.amount.value);
  if (!(amount > 0)) return toast(msg, false, 'Amount must be more than 0.');
  if (!repayForm.repayment_date.value) return toast(msg, false, 'Pick a date.');
  setLoading(btn, true);
  const r = await post(BASE + '/api/repayments.php', new FormData(repayForm));
  setLoading(btn, false);
  toast(msg, r.ok, r.message);
  if (r.ok) setTimeout(() => location.reload(), 700);
});

// ---------- reverse a repayment ----------
document.querySelectorAll('.js-reverse').forEach(btn => btn.addEventListener('click', async () => {
  if (!confirm('Reverse this repayment? It stays in the history but stops counting.')) return;
  btn.disabled = true;
  const r = await post(BASE + '/api/repayments.php', { action: 'reverse', repayment_id: btn.dataset.id });
  if (r.ok) location.reload(); else { alert(r.message); btn.disabled = false; }
}));

// ---------- share link ----------
const shareBtn = document.getElementById('shareBtn');
if (shareBtn) shareBtn.addEventListener('click', async () => {
  const on = shareBtn.dataset.on === '1';
  shareBtn.disabled = true;
  const r = await post(BASE + '/api/debts.php', { action: on ? 'unshare' : 'share', id: shareBtn.dataset.id });
  shareBtn.disabled = false;
  if (!r.ok) return alert(r.message);
  shareBtn.dataset.on = on ? '0' : '1';
  shareBtn.textContent = on ? 'Create share link' : 'Stop sharing';
  document.getElementById('shareBox').classList.toggle('d-none', on);
  document.getElementById('shareUrl').value = r.url || '';
});

// ---------- simple front-end form checks ----------
document.querySelectorAll('form[novalidate]:not(#repayForm)').forEach(f => f.addEventListener('submit', e => {
  const bad = [...f.querySelectorAll('[required]')].find(i => !i.value.trim());
  if (bad) { e.preventDefault(); bad.classList.add('is-invalid'); bad.focus(); alert((bad.closest('div')?.querySelector('label')?.textContent || 'This field') + " can't be empty."); }
}));