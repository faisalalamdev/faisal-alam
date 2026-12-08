/* Add / edit blog post with block editor */
(function () {
  const { $, $$, esc, setErr, clearErrs, slugify, readImage, dropzone, confirmDelete, toast, img } = UI;
  const item = Store.item(); const f = UI.form($('#postForm'));
  const listUrl = Store.url('blog.index');
  $('#pageTitle').textContent = item ? 'Edit post' : 'New post'; document.title = (item ? 'Edit' : 'New') + ' post — Admin';
  let image = item ? item.image : '', slugTouched = !!item;
  const dzErr = (m) => { const e = $('#dzErr'); e.textContent = m; e.classList.toggle('show', !!m); };

  /* cover */
  const paint = () => { $('#coverWrap').classList.toggle('hidden', !image); $('#dz').classList.toggle('hidden', !!image); if (image) $('#coverImg').src = img(image); };
  dropzone('#dz', { onFile: async (file) => { try { image = await readImage(file, { maxW: 1400, maxH: 1000, quality: .85 }); dzErr(''); paint(); } catch (e) { UI.alert({ icon: 'error', title: 'Upload failed', text: e.message }); } } });
  $('#changeImg').addEventListener('click', () => $('#dz input').click()); $('#removeImg').addEventListener('click', () => { image = ''; paint(); }); paint();

  /* block editor */
  const wrap = $('#blocks'); const types = { p: 'Paragraph', h: 'Heading', ul: 'Bullet list', code: 'Code' };
  const blockEl = (b = { t: 'p', c: '' }) => {
    const d = document.createElement('div'); d.className = 'block-card';
    const val = Array.isArray(b.c) ? b.c.join('\n') : b.c;
    d.innerHTML = `<div class="flex items-center gap-2 mb-2"><select class="field !w-auto !py-1.5 text-sm">${Object.keys(types).map(k => `<option value="${k}" ${b.t === k ? 'selected' : ''}>${types[k]}</option>`).join('')}</select><span class="text-xs text-muted hidden sm:inline" data-hint></span><span class="ml-auto flex gap-1"><button type="button" class="btn btn-icon" data-m="up" title="Move up">↑</button><button type="button" class="btn btn-icon" data-m="down" title="Move down">↓</button><button type="button" class="btn btn-icon del" data-m="rm" title="Remove">✕</button></span></div><textarea class="field" rows="3">${esc(val)}</textarea>`;
    const hint = () => { const t = $('select', d).value; $('[data-hint]', d).textContent = t === 'ul' ? 'One item per line' : t === 'code' ? 'Monospace code block' : ''; $('textarea', d).classList.toggle('font-mono', t === 'code'); $('textarea', d).rows = t === 'h' ? 1 : t === 'code' ? 7 : 3; };
    $('select', d).addEventListener('change', hint); hint(); return d;
  };
  (item ? item.body : [{ t: 'p', c: '' }]).forEach(b => wrap.appendChild(blockEl(b)));
  $$('[data-add]').forEach(b => b.addEventListener('click', () => { const d = blockEl({ t: b.dataset.add, c: '' }); wrap.appendChild(d); $('textarea', d).focus(); }));
  wrap.addEventListener('click', (e) => {
    const b = e.target.closest('[data-m]'); if (!b) return; const blk = b.closest('.block-card');
    if (b.dataset.m === 'rm') { blk.remove(); if (!wrap.children.length) wrap.appendChild(blockEl()); }
    else if (b.dataset.m === 'up' && blk.previousElementSibling) wrap.insertBefore(blk, blk.previousElementSibling);
    else if (b.dataset.m === 'down' && blk.nextElementSibling) wrap.insertBefore(blk.nextElementSibling, blk);
  });

  if (item) { ['title', 'slug', 'kind', 'date', 'read', 'excerpt', 'metaTitle', 'metaDescription', 'metaKeywords', 'status'].forEach(k => { if (f[k]) f[k].value = item[k] || (k === 'status' ? 'published' : ''); }); }
  else { f.date.value = new Date().toLocaleString('en', { month: 'short', year: 'numeric', timeZone: UI.TZ }); f.read.value = '3 min'; }
  /* character counters for the SEO fields (Google shows roughly 60 / 160 characters) */
  $$('[data-count]').forEach(c => { const el = f[c.dataset.count], max = +c.dataset.max; const upd = () => { const n = el.value.trim().length; c.textContent = `(${n}/${max})`; c.classList.toggle('text-red-500', n > max); }; el.addEventListener('input', upd); upd(); });
  f.title.addEventListener('input', () => { if (!slugTouched) f.slug.value = slugify(f.title.value); }); f.slug.addEventListener('input', () => slugTouched = true);

  f.addEventListener('submit', async (e) => {
    e.preventDefault(); clearErrs(f); let ok = true; const bad = (el, m) => { setErr(el, m); ok = false; }; const v = (k) => f[k].value.trim();
    f.slug.value = slugify(v('slug') || v('title'));
    if (!v('title')) bad(f.title, 'Title is required.');
    if (!f.slug.value) bad(f.slug, 'Slug is required.'); else if (Store.all('posts').some(p => p.slug === f.slug.value && String(p.id) !== String(item && item.id))) bad(f.slug, 'This slug is already used.');
    if (!v('kind')) bad(f.kind, 'Type is required.');
    if (!v('excerpt')) bad(f.excerpt, 'Excerpt is required.');
    const body = $$('.block-card', wrap).map(d => { const t = $('select', d).value, raw = $('textarea', d).value.trim(); return { t, c: t === 'ul' ? raw.split('\n').map(x => x.trim()).filter(Boolean) : raw }; }).filter(b => Array.isArray(b.c) ? b.c.length : b.c);
    if (!body.length) { UI.toast('error', 'Add at least one content block'); ok = false; }
    if (!ok) { ($('.invalid', f) || $('#dzErr')).scrollIntoView({ behavior: 'smooth', block: 'center' }); return UI.toast('error', 'Please fix the highlighted fields'); }
    const data = { title: v('title'), slug: f.slug.value, kind: v('kind'), date: v('date'), read: v('read'), excerpt: v('excerpt'), metaTitle: v('metaTitle'), metaDescription: v('metaDescription'), metaKeywords: v('metaKeywords'), status: f.status.value, image, body };
    try {
      const r = await UI.busy($('button[type=submit]', f), 'Saving…', () => item ? Store.update('posts', item.id, data) : Store.add('posts', data));
      toast('success', r.message); setTimeout(() => location.href = listUrl, 800);
    } catch (err) { UI.serverErrors(f, err); }
  });
  const del = $('#deleteBtn');
  if (item) del.addEventListener('click', async () => {
    if (await confirmDelete(item.title)) {
      try { const r = await Store.remove('posts', item.id); toast('success', r.message); setTimeout(() => location.href = listUrl, 700); } catch (err) { toast('error', err.message); }
    }
  }); else del.remove();
})();
