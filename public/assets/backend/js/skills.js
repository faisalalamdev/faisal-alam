/* Skills: table + modal form */
(function () {
  const { $, esc, setErr, clearErrs, confirmDelete, toast, modal } = UI;
  const f = UI.form($('#skillForm')); let editing = null;
  const ic = { edit: '<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m4 20 4-1 11-11a2.1 2.1 0 0 0-3-3L5 16l-1 4z"/></svg>', del: '<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M10 11v6M14 11v6M6 7l1 12a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2l1-12M9 7V4h6v3"/></svg>' };
  const t = UI.table({
    el: '#tbl', data: () => Store.all('skills'), sort: { key: 'level', dir: 'desc' }, search: { input: '#q', keys: ['name', 'category'] }, empty: 'No skills yet.',
    columns: [
      { label: 'Skill', key: 'name', sortable: true, render: r => `<span class="font-semibold">${esc(r.name)}</span>` },
      { label: 'Category', key: 'category', sortable: true, render: r => `<span class="chip">${esc(r.category)}</span>` },
      { label: 'Proficiency', key: 'level', sortable: true, render: r => `<div class="flex items-center gap-3 min-w-[10rem]"><div class="flex-1 h-1.5 rounded-full bg-surface2 overflow-hidden"><div class="h-full rounded-full bg-gradient-to-r from-brand to-brand2" style="width:${+r.level}%"></div></div><span class="text-xs font-mono text-muted w-9">${+r.level}%</span></div>` },
      { label: 'Actions', cls: 'text-right', render: r => `<div class="flex justify-end gap-1.5"><button class="btn btn-icon" title="Edit" data-act="edit" data-id="${esc(r.id)}">${ic.edit}</button><button class="btn btn-icon del" title="Delete" data-act="del" data-id="${esc(r.id)}">${ic.del}</button></div>` }
    ],
    onAction: async (a, id) => {
      const s = Store.get('skills', id); if (a === 'edit') open(s);
      if (a === 'del' && await confirmDelete(s.name)) {
        try { const r = await Store.remove('skills', id); t.refresh(); toast('success', r.message); } catch (e) { toast('error', e.message); }
      }
    }
  });
  function open(s) { editing = s || null; clearErrs(f); $('#mTitle').textContent = s ? 'Edit skill' : 'Add skill'; f.name.value = s ? s.name : ''; f.category.value = s ? s.category : ''; f.level.value = s ? s.level : 80; $('#lvl').textContent = f.level.value + '%'; modal.open('#skillModal'); }
  f.level.addEventListener('input', () => $('#lvl').textContent = f.level.value + '%');
  $('#addBtn').addEventListener('click', () => open(null));
  f.addEventListener('submit', async (e) => {
    e.preventDefault(); clearErrs(f); let ok = true;
    if (!f.name.value.trim()) { setErr(f.name, 'Skill name is required.'); ok = false; } if (!f.category.value.trim()) { setErr(f.category, 'Category is required.'); ok = false; } if (!ok) return;
    const data = { name: f.name.value.trim(), category: f.category.value.trim(), level: +f.level.value };
    try {
      const r = await UI.busy($('button[type=submit]', f), 'Saving…', () => editing ? Store.update('skills', editing.id, data) : Store.add('skills', data));
      modal.close('#skillModal'); t.refresh(); toast('success', r.message);
    } catch (err) { UI.serverErrors(f, err); }
  });
})();
