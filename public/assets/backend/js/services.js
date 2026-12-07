/* Services list */
(function () {
  const { $, esc, confirmDelete, toast } = UI;
  const ic = { edit: '<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m4 20 4-1 11-11a2.1 2.1 0 0 0-3-3L5 16l-1 4z"/></svg>', del: '<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M10 11v6M14 11v6M6 7l1 12a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2l1-12M9 7V4h6v3"/></svg>' };
  const t = UI.table({
    el: '#tbl', data: () => Store.all('services'), sort: { key: 'order', dir: 'asc' }, search: { input: '#q', keys: ['title', 'description', 'features'] },
    filters: [{ input: '#fVis', key: 'visible', match: (r, v) => String(!!r.visible) === v }], empty: 'No services yet.',
    columns: [
      { label: '#', key: 'order', sortable: true, render: r => `<span class="font-mono text-muted">${esc(r.order)}</span>` },
      { label: 'Icon', render: r => `<span class="ic c${(+r.order || 1) % 4 + 1} font-mono text-sm font-bold">${esc(r.icon)}</span>` },
      { label: 'Service', key: 'title', sortable: true, render: r => `<p class="font-semibold">${esc(r.title)}</p><p class="text-xs text-muted truncate max-w-sm">${esc(r.description)}</p>` },
      { label: 'Features', render: r => `<span class="badge">${(r.features || []).length} items</span>` },
      { label: 'Visible', render: r => `<label class="switch"><input type="checkbox" data-toggle="visible" data-id="${esc(r.id)}" ${r.visible ? 'checked' : ''}><span></span></label>` },
      { label: 'Actions', cls: 'text-right', render: r => `<div class="flex justify-end gap-1.5"><a class="btn btn-icon" title="Edit" href="${esc(Store.url('services.edit', r.id))}">${ic.edit}</a><button class="btn btn-icon del" title="Delete" data-act="del" data-id="${esc(r.id)}">${ic.del}</button></div>` }
    ],
    onToggle: async (id, k, v) => {
      try { const r = await Store.toggle('services', id, { [k]: v }); toast('success', r.message); }
      catch (e) { toast('error', e.message); t.refresh(); }
    },
    onAction: async (a, id) => {
      const s = Store.get('services', id);
      if (a === 'del' && await confirmDelete(s.title)) {
        try { const r = await Store.remove('services', id); t.refresh(); toast('success', r.message); } catch (e) { toast('error', e.message); }
      }
    }
  });
})();
