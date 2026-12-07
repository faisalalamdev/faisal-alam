/* Add / edit service */
(function () {
  const { $, $$, esc, setErr, clearErrs, confirmDelete, toast } = UI;
  const item = Store.item(); const f = UI.form($('#serviceForm'));
  const listUrl = Store.url('services.index');
  $('#pageTitle').textContent = item ? 'Edit service' : 'Add service'; document.title = (item ? 'Edit' : 'Add') + ' service — Admin';
  const feats = $('#features');
  const add = (v = '') => { const r = document.createElement('div'); r.className = 'rep-row'; r.innerHTML = `<input class="field" placeholder="Feature" value="${esc(v)}"><button type="button" class="btn btn-icon del" aria-label="Remove">✕</button>`; feats.appendChild(r); };
  (item ? item.features : ['']).forEach(add);
  $('#addFeat').addEventListener('click', () => { add(); feats.lastChild.querySelector('input').focus(); });
  feats.addEventListener('click', (e) => { const b = e.target.closest('button'); if (b) { b.parentElement.remove(); if (!feats.children.length) add(); } });
  if (item) { f.title.value = item.title; f.icon.value = item.icon; f.order.value = item.order; f.description.value = item.description; f.visible.checked = !!item.visible; }
  else { f.order.value = Store.all('services').reduce((m, s) => Math.max(m, +s.order || 0), 0) + 1; f.visible.checked = true; f.icon.value = '</>'; }
  const prev = () => { $('#iconPrev').textContent = f.icon.value || '?'; }; f.icon.addEventListener('input', prev); prev();
  f.addEventListener('submit', async (e) => {
    e.preventDefault(); clearErrs(f); let ok = true; const bad = (el, m) => { setErr(el, m); ok = false; };
    if (!f.title.value.trim()) bad(f.title, 'Title is required.'); if (!f.icon.value.trim()) bad(f.icon, 'Icon text is required.');
    if (!f.description.value.trim()) bad(f.description, 'Description is required.'); if (!(+f.order.value > 0)) bad(f.order, 'Enter an order number (1 or more).');
    if (!ok) return toast('error', 'Please fix the highlighted fields');
    const data = { title: f.title.value.trim(), icon: f.icon.value.trim(), order: +f.order.value, description: f.description.value.trim(), visible: f.visible.checked, features: $$('input', feats).map(i => i.value.trim()).filter(Boolean) };
    try {
      const r = await UI.busy($('button[type=submit]', f), 'Saving…', () => item ? Store.update('services', item.id, data) : Store.add('services', data));
      toast('success', r.message); setTimeout(() => location.href = listUrl, 800);
    } catch (err) { UI.serverErrors(f, err); }
  });
  const del = $('#deleteBtn');
  if (item) del.addEventListener('click', async () => {
    if (await confirmDelete(item.title)) {
      try { const r = await Store.remove('services', item.id); toast('success', r.message); setTimeout(() => location.href = listUrl, 700); } catch (err) { toast('error', err.message); }
    }
  }); else del.remove();
})();
