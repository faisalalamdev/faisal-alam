/* Blog posts list */
(function () {
  const { $, esc, fmtDate, img, confirmDelete, toast } = UI;
  const kinds = () => [...new Set(Store.all('posts').map(p => p.kind))];
  $('#fKind').innerHTML = '<option value="">All types</option>' + kinds().map(c => `<option>${esc(c)}</option>`).join('');
  const ic = { edit: '<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m4 20 4-1 11-11a2.1 2.1 0 0 0-3-3L5 16l-1 4z"/></svg>', del: '<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M10 11v6M14 11v6M6 7l1 12a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2l1-12M9 7V4h6v3"/></svg>' };
  const t = UI.table({
    el: '#tbl', data: () => Store.all('posts'), sort: { key: 'createdAt', dir: 'desc' },
    search: { input: '#q', keys: ['title', 'kind', 'excerpt'] }, filters: [{ input: '#fKind', key: 'kind' }, { input: '#fStatus', key: 'status' }],
    empty: 'No posts yet. Click “New post” to write one.',
    columns: [
      { label: 'Cover', render: r => `<img class="thumb" style="object-position:center" src="${esc(img(r.image))}" alt="">` },
      { label: 'Title', key: 'title', sortable: true, render: r => `<p class="font-semibold max-w-xs">${esc(r.title)}</p><p class="text-xs text-muted truncate max-w-xs">${esc(r.excerpt || '')}</p>` },
      { label: 'Type', key: 'kind', sortable: true, render: r => `<span class="chip">${esc(r.kind)}</span>` },
      { label: 'Status', key: 'status', sortable: true, render: r => r.status === 'draft' ? '<span class="badge gray">Draft</span>' : '<span class="badge green">Published</span>' },
      { label: 'Date', key: 'date', render: r => `<span class="text-xs text-muted whitespace-nowrap">${esc(r.date || fmtDate(r.createdAt))}</span>` },
      { label: 'Read', render: r => `<span class="text-xs text-muted">${esc(r.read || '—')}</span>` },
      { label: 'Actions', cls: 'text-right', render: r => `<div class="flex justify-end gap-1.5"><a class="btn btn-icon" title="Edit" href="${esc(Store.url('blog.edit', r.id))}">${ic.edit}</a><button class="btn btn-icon del" title="Delete" data-act="del" data-id="${esc(r.id)}">${ic.del}</button></div>` }
    ],
    onAction: async (a, id) => {
      const p = Store.get('posts', id);
      if (a === 'del' && await confirmDelete(p.title)) {
        try { const r = await Store.remove('posts', id); t.refresh(); toast('success', r.message); } catch (e) { toast('error', e.message); }
      }
    }
  });
})();
