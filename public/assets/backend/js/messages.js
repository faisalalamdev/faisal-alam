/* Contact messages inbox */
(function () {
  const { $, esc, fmtDate, confirmDelete, toast } = UI;
  const trash = '<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M10 11v6M14 11v6M6 7l1 12a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2l1-12M9 7V4h6v3"/></svg>';
  const eye = '<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>';
  const bulk = $('#bulkDel');
  const refreshBadge = () => { const n = Store.unread(); UI.$$('[data-unread]').forEach(e => { e.textContent = n; e.classList.toggle('hidden', !n); }); $('#unreadCount').textContent = n + ' unread'; };
  const t = UI.table({
    el: '#tbl', data: () => Store.all('messages'), select: true, sort: { key: 'createdAt', dir: 'desc' },
    search: { input: '#q', keys: ['name', 'email', 'subject', 'message'] }, filters: [{ input: '#fStatus', key: 'read', match: (r, v) => String(!!r.read) === v }],
    empty: 'Your inbox is empty.', onRow: (id) => open(id),
    columns: [
      { label: 'Sender', key: 'name', sortable: true, render: r => `<div class="flex items-center gap-3"><img class="w-9 h-9 rounded-full" src="${UI.avatar(r.name)}" alt=""><div><p class="${r.read ? 'font-medium' : 'font-bold'}">${esc(r.name)}</p><p class="text-xs text-muted">${esc(r.email)}</p></div></div>` },
      { label: 'Message', key: 'subject', sortable: true, render: r => `<p class="${r.read ? '' : 'font-semibold'}">${esc(r.subject)}</p><p class="text-xs text-muted truncate max-w-sm">${esc(r.message)}</p>` },
      { label: 'Status', key: 'read', render: r => r.read ? '<span class="badge gray">Read</span>' : '<span class="badge peach">New</span>' },
      { label: 'Received', key: 'createdAt', sortable: true, render: r => `<span class="text-xs text-muted whitespace-nowrap">${fmtDate(r.createdAt, true)}</span>` },
      { label: 'Actions', cls: 'text-right', render: r => `<div class="flex justify-end gap-1.5"><button class="btn btn-icon" title="Open" data-act="view" data-id="${esc(r.id)}">${eye}</button><button class="btn btn-icon del" title="Delete" data-act="del" data-id="${esc(r.id)}">${trash}</button></div>` }
    ],
    onSelect: (ids) => { bulk.classList.toggle('hidden', !ids.length); bulk.querySelector('span').textContent = ids.length; },
    onAction: async (a, id) => { if (a === 'view') open(id); if (a === 'del') remove(id); },
    onDraw: refreshBadge
  });
  async function remove(id) {
    const m = Store.get('messages', id);
    if (m && await confirmDelete('Message from ' + m.name)) {
      try { const r = await Store.remove('messages', id); t.refresh(); toast('success', r.message); } catch (e) { toast('error', e.message); }
    }
  }
  async function open(id) {
    const m = Store.get('messages', id); if (!m) return;
    if (!m.read) { try { await Store.markRead(id, true); t.refresh(); } catch (e) { toast('error', e.message); } }
    const r = await Swal.fire(Object.assign({}, UI.base, {
      title: esc(m.subject), width: 600, showCloseButton: true, showDenyButton: true, showCancelButton: true, confirmButtonText: 'Reply by email', denyButtonText: 'Delete', cancelButtonText: 'Mark as unread',
      html: `<div class="text-left"><div class="flex items-center gap-3 mb-4"><img class="w-10 h-10 rounded-full" src="${UI.avatar(m.name)}" alt=""><div><p style="font-weight:600;color:rgb(var(--ink))">${esc(m.name)}</p><p style="font-size:.8rem">${esc(m.email)} · ${fmtDate(m.createdAt, true)}</p></div></div>${m.budget ? `<p style="font-size:.8rem;margin-bottom:.75rem"><b>Budget:</b> ${esc(m.budget)}</p>` : ''}<p style="white-space:pre-wrap;line-height:1.7">${esc(m.message)}</p></div>`
    }));
    if (r.isConfirmed) location.href = `mailto:${m.email}?subject=${encodeURIComponent('Re: ' + m.subject)}`;
    else if (r.isDenied) remove(id);
    else if (r.dismiss === Swal.DismissReason.cancel) { try { await Store.markRead(id, false); t.refresh(); toast('info', 'Marked as unread'); } catch (e) { toast('error', e.message); } }
  }
  bulk.addEventListener('click', async () => {
    const ids = t.selected();
    if (ids.length && await confirmDelete(ids.length + ' selected message' + (ids.length > 1 ? 's' : ''))) {
      try { const r = await Store.removeMany('messages', ids); t.refresh(); toast('success', r.message); } catch (e) { toast('error', e.message); }
    }
  });
  $('#markAll').addEventListener('click', async () => {
    try { const r = await Store.markAllRead(); t.refresh(); toast('success', r.message); } catch (e) { toast('error', e.message); }
  });
  refreshBadge();
})();
