/* Pricing packages list */
(function () {
  const { esc, confirmDelete, toast, taka } = UI;
  const ic = { edit: '<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m4 20 4-1 11-11a2.1 2.1 0 0 0-3-3L5 16l-1 4z"/></svg>', del: '<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M10 11v6M14 11v6M6 7l1 12a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2l1-12M9 7V4h6v3"/></svg>' };
  const typeLabel = { portfolio: 'Portfolio', ecommerce: 'E-commerce' };
  const t = UI.table({
    el: '#tbl', data: () => Store.all('plans'), sort: { key: 'order', dir: 'asc' }, search: { input: '#q', keys: ['name', 'category', 'type', 'tagline', 'description'] },
    filters: [
      { input: '#fCat', key: 'category', match: (r, v) => r.category === v },
      { input: '#fVis', key: 'visible', match: (r, v) => String(!!r.visible) === v }
    ],
    empty: 'No packages yet.',
    columns: [
      { label: '#', key: 'order', sortable: true, render: r => `<span class="font-mono text-muted">${esc(r.order)}</span>` },
      { label: 'Package', key: 'name', sortable: true, render: r => `<p class="font-semibold">${esc(r.name)} ${r.featured ? '<span class="badge peach ml-1">Highlighted</span>' : ''}</p><p class="text-xs text-muted truncate max-w-sm">${esc(r.tagline || r.description)}</p>` },
      { label: 'Category', key: 'category', sortable: true, render: r => `<span class="chip">${esc(r.category)}</span> <span class="badge">${esc(typeLabel[r.type] || r.type)}</span>` },
      { label: 'Price', key: 'price', sortable: true, render: r => `<span class="font-semibold whitespace-nowrap">${esc(taka(r.price))}</span>` },
      { label: 'Delivery', render: r => `<span class="text-xs text-muted whitespace-nowrap">${esc(r.delivery || '—')}</span>` },
      { label: 'Visible', render: r => `<label class="switch"><input type="checkbox" data-toggle="visible" data-id="${esc(r.id)}" ${r.visible ? 'checked' : ''}><span></span></label>` },
      { label: 'Actions', cls: 'text-right', render: r => `<div class="flex justify-end gap-1.5"><a class="btn btn-icon" title="Edit" href="${esc(Store.url('pricing.edit', r.id))}">${ic.edit}</a><button class="btn btn-icon del" title="Delete" data-act="del" data-id="${esc(r.id)}">${ic.del}</button></div>` }
    ],
    onToggle: async (id, k, v) => {
      try { const r = await Store.toggle('plans', id, { [k]: v }); toast('success', r.message); }
      catch (e) { toast('error', e.message); t.refresh(); }
    },
    onAction: async (a, id) => {
      const p = Store.get('plans', id);
      if (a === 'del' && await confirmDelete(p.name)) {
        try { const r = await Store.remove('plans', id); t.refresh(); toast('success', r.message); } catch (e) { toast('error', e.message); }
      }
    }
  });
})();
