/* Projects list (table) */
(function () {
  const { $, esc, fmtDate, img, confirmDelete, toast } = UI;
  const cats = () => [...new Set(Store.all('projects').map(p => p.category))];
  $('#fCat').innerHTML = '<option value="">All categories</option>' + cats().map(c => `<option>${esc(c)}</option>`).join('');
  const ic = {
    edit: '<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m4 20 4-1 11-11a2.1 2.1 0 0 0-3-3L5 16l-1 4z"/></svg>',
    del: '<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M10 11v6M14 11v6M6 7l1 12a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2l1-12M9 7V4h6v3"/></svg>',
    view: '<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>'
  };
  const bulk = $('#bulkDel');
  const t = UI.table({
    el: '#tbl', data: () => Store.all('projects'), select: true, sort: { key: 'createdAt', dir: 'desc' },
    search: { input: '#q', keys: ['title', 'category', 'industry', 'summary', 'stack', 'url'] },
    filters: [{ input: '#fCat', key: 'category' }, { input: '#fVis', key: 'visible', match: (r, v) => String(r.visible !== false) === v }, { input: '#fFeat', key: 'featured', match: (r, v) => String(!!r.featured) === v }],
    empty: 'No projects found. Click “Add project” to create one.',
    columns: [
      { label: 'Preview', render: r => `<img class="thumb" src="${esc(img(r.image))}" alt="">` },
      { label: 'Project', key: 'title', sortable: true, render: r => `<p class="font-semibold">${esc(r.title)}</p><p class="text-xs text-muted">/${esc(r.slug)}</p>` },
      { label: 'Category', key: 'category', sortable: true, render: r => `<span class="chip">${esc(r.category)}</span>` },
      { label: 'Industry', key: 'industry', sortable: true, render: r => `<span class="text-muted">${esc(r.industry || '—')}</span>` },
      { label: 'Live site', render: r => r.url ? `<a class="text-brand hover:underline text-xs" target="_blank" rel="noopener" href="${esc(r.url)}">${esc(r.url.replace(/^https?:\/\//, ''))}</a>` : '—' },
      { label: 'Visible', render: r => `<label class="switch" title="${r.visible !== false ? 'Shown on the website' : 'Hidden from the website'}"><input type="checkbox" data-toggle="visible" data-id="${esc(r.id)}" aria-label="Visible on website" ${r.visible !== false ? 'checked' : ''}><span></span></label>` },
      { label: 'Featured', render: r => `<label class="switch"><input type="checkbox" data-toggle="featured" data-id="${esc(r.id)}" ${r.featured ? 'checked' : ''}><span></span></label>` },
      { label: 'Added', key: 'createdAt', sortable: true, render: r => `<span class="text-xs text-muted whitespace-nowrap">${fmtDate(r.createdAt)}</span>` },
      { label: 'Actions', cls: 'text-right', render: r => `<div class="flex justify-end gap-1.5">${r.visible === false ? '' : `<a class="btn btn-icon" title="View on site" target="_blank" href="${esc((window.ADMIN_CONFIG.siteUrl || '/') + 'projects/' + encodeURIComponent(r.slug))}">${ic.view}</a>`}<a class="btn btn-icon" title="Edit" href="${esc(Store.url('projects.edit', r.id))}">${ic.edit}</a><button class="btn btn-icon del" title="Delete" data-act="del" data-id="${esc(r.id)}">${ic.del}</button></div>` }
    ],
    onToggle: async (id, k, v) => {
      try { const r = await Store.toggle('projects', id, { [k]: v }); toast('success', r.message); t.refresh(); }
      catch (e) { toast('error', e.message); t.refresh(); }
    },
    onSelect: (ids) => { bulk.classList.toggle('hidden', !ids.length); bulk.querySelector('span').textContent = ids.length; },
    onAction: async (a, id) => {
      const p = Store.get('projects', id);
      if (a === 'del' && await confirmDelete(p.title)) {
        try { const r = await Store.remove('projects', id); t.refresh(); toast('success', r.message); } catch (e) { toast('error', e.message); }
      }
    }
  });
  bulk.addEventListener('click', async () => {
    const ids = t.selected();
    if (ids.length && await confirmDelete(ids.length + ' selected project' + (ids.length > 1 ? 's' : ''))) {
      try { const r = await Store.removeMany('projects', ids); t.refresh(); toast('success', r.message); } catch (e) { toast('error', e.message); }
    }
  });
})();
