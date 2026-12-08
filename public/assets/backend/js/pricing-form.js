/* Add / edit pricing package */
(function () {
  const { $, $$, esc, setErr, clearErrs, slugify, confirmDelete, toast, taka } = UI;
  const item = Store.item(); const f = UI.form($('#planForm'));
  const opts = (window.ADMIN_DATA || {}).planOptions || { categories: [], types: {} };
  const listUrl = Store.url('pricing.index');
  $('#pageTitle').textContent = item ? 'Edit package' : 'Add package'; document.title = (item ? 'Edit' : 'Add') + ' package — Admin';

  f.category.innerHTML = opts.categories.map(c => `<option value="${esc(c)}">${esc(c)}</option>`).join('');
  f.type.innerHTML = Object.keys(opts.types).map(k => `<option value="${esc(k)}">${esc(opts.types[k])}</option>`).join('');

  /* repeatable rows: features + deliverables */
  const rows = (name) => $(`[data-rows="${name}"]`);
  const addRow = (name, v = '') => { const r = document.createElement('div'); r.className = 'rep-row'; r.innerHTML = `<input class="field" placeholder="${name === 'features' ? 'Feature' : 'Deliverable'}" value="${esc(v)}"><button type="button" class="btn btn-icon del" aria-label="Remove">✕</button>`; rows(name).appendChild(r); };
  ['features', 'deliverables'].forEach(name => {
    ((item && item[name] && item[name].length) ? item[name] : ['']).forEach(v => addRow(name, v));
    rows(name).addEventListener('click', (e) => { const b = e.target.closest('button'); if (b) { b.parentElement.remove(); if (!rows(name).children.length) addRow(name); } });
  });
  $$('[data-add-row]').forEach(b => b.addEventListener('click', () => { const n = b.dataset.addRow; addRow(n); rows(n).lastChild.querySelector('input').focus(); }));
  const values = (name) => $$('input', rows(name)).map(i => i.value.trim()).filter(Boolean);

  let slugTouched = !!item;
  if (item) {
    ['category', 'type', 'name', 'slug', 'tagline', 'description', 'price', 'priceNote', 'delivery', 'support', 'order'].forEach(k => { if (f[k]) f[k].value = item[k] == null ? '' : item[k]; });
    f.visible.checked = !!item.visible; f.featured.checked = !!item.featured;
  } else {
    f.order.value = Store.all('plans').reduce((m, p) => Math.max(m, +p.order || 0), 0) + 1; f.visible.checked = true; f.priceNote.value = 'One-time · starting price';
  }
  f.name.addEventListener('input', () => { if (!slugTouched) f.slug.value = slugify(f.name.value); }); f.slug.addEventListener('input', () => slugTouched = true);

  const prev = () => {
    $('#prevName').textContent = f.name.value.trim() || 'Package name';
    $('#prevType').textContent = [f.category.value, opts.types[f.type.value]].filter(Boolean).join(' · ');
    $('#prevPrice').textContent = taka(f.price.value);
    $('#prevNote').textContent = f.priceNote.value.trim();
  };
  ['name', 'category', 'type', 'price', 'priceNote'].forEach(k => f[k].addEventListener('input', prev)); prev();

  f.addEventListener('submit', async (e) => {
    e.preventDefault(); clearErrs(f); let ok = true; const bad = (el, m) => { setErr(el, m); ok = false; }; const v = (k) => f[k].value.trim();
    f.slug.value = slugify(v('slug') || v('name'));
    if (!v('name')) bad(f.name, 'Package name is required.');
    if (!f.slug.value) bad(f.slug, 'Slug is required.'); else if (Store.all('plans').some(p => p.slug === f.slug.value && String(p.id) !== String(item && item.id))) bad(f.slug, 'This slug is already used.');
    if (!v('description')) bad(f.description, 'Description is required.');
    if (v('price') === '' || !/^\d+$/.test(v('price'))) bad(f.price, 'Enter the price in whole taka (numbers only).');
    if (!(+f.order.value > 0)) bad(f.order, 'Enter an order number (1 or more).');
    if (!ok) { const first = $('.invalid', f); if (first) first.scrollIntoView({ behavior: 'smooth', block: 'center' }); return toast('error', 'Please fix the highlighted fields'); }
    const data = {
      category: f.category.value, type: f.type.value, name: v('name'), slug: f.slug.value, tagline: v('tagline'), description: v('description'),
      price: +v('price'), priceNote: v('priceNote'), delivery: v('delivery'), support: v('support'), order: +f.order.value,
      visible: f.visible.checked, featured: f.featured.checked, features: values('features'), deliverables: values('deliverables')
    };
    try {
      const r = await UI.busy($('button[type=submit]', f), 'Saving…', () => item ? Store.update('plans', item.id, data) : Store.add('plans', data));
      toast('success', r.message); setTimeout(() => location.href = listUrl, 800);
    } catch (err) { UI.serverErrors(f, err); }
  });

  const del = $('#deleteBtn');
  if (item) del.addEventListener('click', async () => {
    if (await confirmDelete(item.name)) {
      try { const r = await Store.remove('plans', item.id); toast('success', r.message); setTimeout(() => location.href = listUrl, 700); } catch (err) { toast('error', err.message); }
    }
  }); else del.remove();
})();
