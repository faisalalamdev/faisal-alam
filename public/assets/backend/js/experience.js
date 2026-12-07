/* Experience / education / training: table + modal form */
(function () {
  const { $, esc, setErr, clearErrs, confirmDelete, toast, modal } = UI;
  const f = UI.form($('#expForm')); let editing = null;
  const ic = { edit: '<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m4 20 4-1 11-11a2.1 2.1 0 0 0-3-3L5 16l-1 4z"/></svg>', del: '<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M10 11v6M14 11v6M6 7l1 12a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2l1-12M9 7V4h6v3"/></svg>' };
  const badge = { Job: 'badge', Education: 'badge green', Training: 'badge peach' };
  const t = UI.table({
    el: '#tbl', data: () => Store.all('experience'), search: { input: '#q', keys: ['title', 'org', 'type'] }, filters: [{ input: '#fType', key: 'type' }], empty: 'No entries yet.',
    columns: [
      { label: 'Type', key: 'type', render: r => `<span class="${badge[r.type] || 'badge'}">${esc(r.type)}</span>` },
      { label: 'Title', key: 'title', render: r => `<p class="font-semibold">${esc(r.title)}</p><p class="text-xs text-muted">${esc(r.org)}</p>` },
      { label: 'Period', render: r => `<span class="text-xs text-muted whitespace-nowrap">${esc([r.start, r.end].filter(Boolean).join(' – ') || '—')}</span>` },
      { label: 'Highlights', render: r => `<span class="text-xs text-muted">${(r.points || []).length ? (r.points.length + ' points') : '—'}</span>` },
      { label: 'Actions', cls: 'text-right', render: r => `<div class="flex justify-end gap-1.5"><button class="btn btn-icon" title="Edit" data-act="edit" data-id="${esc(r.id)}">${ic.edit}</button><button class="btn btn-icon del" title="Delete" data-act="del" data-id="${esc(r.id)}">${ic.del}</button></div>` }
    ],
    onAction: async (a, id) => {
      const s = Store.get('experience', id); if (a === 'edit') open(s);
      if (a === 'del' && await confirmDelete(s.title + ' · ' + s.org)) {
        try { const r = await Store.remove('experience', id); t.refresh(); toast('success', r.message); } catch (e) { toast('error', e.message); }
      }
    }
  });
  function open(s) {
    editing = s || null; clearErrs(f); $('#mTitle').textContent = s ? 'Edit entry' : 'Add entry';
    f.type.value = s ? s.type : 'Job'; f.title.value = s ? s.title : ''; f.org.value = s ? s.org : ''; f.start.value = s ? (s.start || '') : ''; f.end.value = s ? (s.end || '') : ''; f.points.value = s ? (s.points || []).join('\n') : ''; modal.open('#expModal');
  }
  $('#addBtn').addEventListener('click', () => open(null));
  f.addEventListener('submit', async (e) => {
    e.preventDefault(); clearErrs(f); let ok = true;
    if (!f.title.value.trim()) { setErr(f.title, 'Title is required.'); ok = false; } if (!f.org.value.trim()) { setErr(f.org, 'Organisation is required.'); ok = false; } if (!ok) return;
    const data = { type: f.type.value, title: f.title.value.trim(), org: f.org.value.trim(), start: f.start.value.trim(), end: f.end.value.trim(), points: f.points.value.split('\n').map(x => x.trim()).filter(Boolean) };
    try {
      const r = await UI.busy($('button[type=submit]', f), 'Saving…', () => editing ? Store.update('experience', editing.id, data) : Store.add('experience', data));
      modal.close('#expModal'); t.refresh(); toast('success', r.message);
    } catch (err) { UI.serverErrors(f, err); }
  });
})();
