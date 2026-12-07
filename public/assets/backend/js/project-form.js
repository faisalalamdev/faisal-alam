/* Add / edit project */
(function () {
  const { $, $$, esc, setErr, clearErrs, validUrl, slugify, readImage, dropzone, confirmDelete, toast, tagInput, hoverScroll, img } = UI;
  const item = Store.item();
  const listUrl = Store.url('projects.index');
  const f = UI.form($('#projectForm'));
  $('#pageTitle').textContent = item ? 'Edit project' : 'Add project'; document.title = (item ? 'Edit' : 'Add') + ' project — Admin';
  $('#catList').innerHTML = [...new Set(['Laravel', 'WordPress', ...Store.all('projects').map(p => p.category)])].map(c => `<option value="${esc(c)}">`).join('');
  const stack = tagInput('#stackInput', item ? item.stack : ['PHP', 'Laravel MVC', 'MySQL']);
  let image = item ? item.image : '', slugTouched = !!item;
  const dzErr = (m) => { const e = $('#dzErr'); e.textContent = m; e.classList.toggle('show', !!m); };

  /* features repeater */
  const feats = $('#features');
  const addFeat = (v = '') => { const r = document.createElement('div'); r.className = 'rep-row'; r.innerHTML = `<input class="field" placeholder="e.g. Fully responsive interface" value="${esc(v)}"><button type="button" class="btn btn-icon del" aria-label="Remove">✕</button>`; feats.appendChild(r); };
  (item ? item.features : ['']).forEach(addFeat);
  $('#addFeat').addEventListener('click', () => { addFeat(); feats.lastChild.querySelector('input').focus(); });
  feats.addEventListener('click', (e) => { const b = e.target.closest('button'); if (b) { b.parentElement.remove(); if (!feats.children.length) addFeat(); } });

  /* image */
  const paint = () => {
    $('#shotWrap').classList.toggle('hidden', !image); $('#dz').classList.toggle('hidden', !!image);
    if (image) { $('#shotImg').src = img(image); setTimeout(() => hoverScroll($('#shotView')), 200); }
  };
  const take = async (file) => { try { image = await readImage(file, { maxW: 1200, maxH: 6000, quality: .82 }); paint(); dzErr(''); } catch (e) { UI.alert({ icon: 'error', title: 'Upload failed', text: e.message }); } };
  dropzone('#dz', { onFile: take });
  $('#changeImg').addEventListener('click', () => $('#dz input').click());
  $('#removeImg').addEventListener('click', () => { image = ''; paint(); });
  paint();

  /* fill */
  if (item) { ['title', 'slug', 'category', 'industry', 'url', 'summary', 'description', 'role'].forEach(k => f[k].value = item[k] || ''); f.featured.checked = !!item.featured; f.visible.checked = item.visible !== false; }
  else f.role.value = 'Development & deployment';
  f.title.addEventListener('input', () => { if (!slugTouched) f.slug.value = slugify(f.title.value); });
  f.slug.addEventListener('input', () => { slugTouched = true; });
  f.url.addEventListener('input', () => { $('#shotUrl').textContent = f.url.value.replace(/^https?:\/\//, '') || 'example.com'; }); $('#shotUrl').textContent = (item && item.url ? item.url.replace(/^https?:\/\//, '') : 'example.com');

  f.addEventListener('submit', async (e) => {
    e.preventDefault(); clearErrs(f); let ok = true; const bad = (el, m) => { setErr(el, m); ok = false; };
    const v = (k) => f[k].value.trim(); f.slug.value = slugify(v('slug') || v('title'));
    if (!v('title')) bad(f.title, 'Title is required.');
    if (!f.slug.value) bad(f.slug, 'Slug is required.'); else if (Store.all('projects').some(p => p.slug === f.slug.value && String(p.id) !== String(item && item.id))) bad(f.slug, 'This slug is already used.');
    if (!v('category')) bad(f.category, 'Category is required.');
    if (!v('url')) bad(f.url, 'Website URL is required.'); else if (!validUrl(v('url'))) bad(f.url, 'Enter a valid URL starting with http:// or https://');
    if (!v('summary')) bad(f.summary, 'Short summary is required.'); else if (v('summary').length > 220) bad(f.summary, 'Keep the summary under 220 characters.');
    if (!ok) { const first = $('.invalid', f) || $('#dzErr'); first.scrollIntoView({ behavior: 'smooth', block: 'center' }); return UI.toast('error', 'Please fix the highlighted fields'); }
    const data = { title: v('title'), slug: f.slug.value, category: v('category'), industry: v('industry'), url: v('url'), summary: v('summary'), description: v('description') || v('summary'), role: v('role'), featured: f.featured.checked, visible: f.visible.checked, image, stack: stack.get(), features: $$('input', feats).map(i => i.value.trim()).filter(Boolean) };
    try {
      const r = await UI.busy($('button[type=submit]', f), 'Saving…', () => item ? Store.update('projects', item.id, data) : Store.add('projects', data));
      toast('success', r.message); setTimeout(() => location.href = listUrl, 800);
    } catch (err) { UI.serverErrors(f, err); }
  });
  const del = $('#deleteBtn');
  if (item) del.addEventListener('click', async () => {
    if (await confirmDelete(item.title)) {
      try { const r = await Store.remove('projects', item.id); toast('success', r.message); setTimeout(() => location.href = listUrl, 700); } catch (err) { toast('error', err.message); }
    }
  }); else del.remove();
})();
