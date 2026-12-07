/* Clear Cache page: runs every cache clear on the server and shows the result per cache. */
(function () {
  const { $, $$, toast, base } = UI;
  const btn = $('#clearCacheBtn');
  if (!btn) return;
  const label = $('span', btn);
  const setState = (row, state, text) => {
    $('.cc-ic', row).dataset.state = state;
    const s = $('[data-status]', row); s.textContent = text || ''; s.classList.toggle('text-danger', state === 'fail');
  };

  btn.addEventListener('click', async () => {
    const r = await Swal.fire(Object.assign({}, base, {
      icon: 'question', title: 'Clear all cache?', text: 'All 7 caches will be cleared. No content, images or settings are deleted.',
      showCancelButton: true, confirmButtonText: 'Clear all cache', cancelButtonText: 'Cancel', reverseButtons: true
    }));
    if (!r.isConfirmed) return;

    const rows = $$('.cc-row');
    rows.forEach(row => setState(row, 'busy', 'Clearing…'));
    btn.disabled = true; btn.classList.add('busy'); label.textContent = 'Clearing…';

    try {
      const res = await Store.clearCache();
      rows.forEach(row => {
        const out = (res.results || {})[row.dataset.cache];
        setState(row, out && out.ok ? 'done' : 'fail', out ? out.message : 'Skipped');
      });
      $('#lastCleared').textContent = 'Last cleared ' + (res.clearedAtLabel || 'just now');
      toast(Object.values(res.results || {}).every(o => o.ok) ? 'success' : 'warning', res.message);
    } catch (er) {
      const results = (er.data && er.data.results) || {};
      rows.forEach(row => { const o = results[row.dataset.cache]; setState(row, o && o.ok ? 'done' : 'fail', o ? o.message : 'Failed'); });
      toast('error', er.message);
    } finally {
      btn.disabled = false; btn.classList.remove('busy'); label.textContent = 'Clear all cache';
    }
  });
})();
