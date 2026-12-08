/* Common admin behaviour + UI helpers (window.UI). */
(function () {
  const $ = (s, c = document) => c.querySelector(s);
  const $$ = (s, c = document) => [...c.querySelectorAll(s)];
  const esc = (s) => String(s == null ? '' : s).replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
  const slugify = (s) => String(s).toLowerCase().trim().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');
  /* every date is shown in the site timezone (Bangladesh), whatever the browser's own timezone is */
  const TZ = (window.ADMIN_CONFIG || {}).timezone || 'Asia/Dhaka';
  const fmtDate = (d, t) => {
    if (!d) return '—'; const x = new Date(d); if (isNaN(x)) return esc(d);
    return x.toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric', timeZone: TZ }) + (t ? ' · ' + x.toLocaleTimeString('en-GB', { hour: '2-digit', minute: '2-digit', timeZone: TZ }) : '');
  };
  /* money in the site currency, grouped Bangladeshi style: ৳1,20,000 */
  const CUR = (window.ADMIN_CONFIG || {}).currency || { symbol: '৳' };
  const taka = (n) => CUR.symbol + new Intl.NumberFormat('en-IN', { maximumFractionDigits: 0 }).format(Math.round(+n || 0));
  /* { y, m } (m = 1–12) of a date in the site timezone */
  const ym = (d) => { const p = new Intl.DateTimeFormat('en-CA', { year: 'numeric', month: '2-digit', timeZone: TZ }).formatToParts(new Date(d)); const g = (k) => +p.find(x => x.type === k).value; return { y: g('year'), m: g('month') }; };
  const avatar = (name) => {
    const ini = String(name || 'U').trim().split(/\s+/).slice(0, 2).map(w => w[0]).join('').toUpperCase();
    const svg = `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 80 80"><defs><linearGradient id="g" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#6366f1"/><stop offset="1" stop-color="#fb923c"/></linearGradient></defs><rect width="80" height="80" rx="40" fill="url(#g)"/><text x="40" y="51" text-anchor="middle" font-family="Arial" font-weight="700" font-size="30" fill="#fff">${esc(ini)}</text></svg>`;
    return 'data:image/svg+xml;charset=utf-8,' + encodeURIComponent(svg);
  };
  const CFG = window.ADMIN_CONFIG || {};
  const PLACEHOLDER = (CFG.assetUrl || '') + 'images/no-image.svg'; /* dummy image used when an image is missing or fails to load */
  const INLINE_PH = 'data:image/svg+xml;charset=utf-8,' + encodeURIComponent('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 160 100"><rect width="160" height="100" fill="#8a8fc8" fill-opacity=".2"/><path d="M50 70l22-26 16 18 12-12 18 20z" fill="#8a8fc8" fill-opacity=".6"/><circle cx="58" cy="36" r="8" fill="#8a8fc8" fill-opacity=".6"/></svg>');
  /* any <img> that fails to load (missing file, broken path, bad URL) is swapped for the dummy image */
  document.addEventListener('error', (e) => {
    const t = e.target; if (!t || t.tagName !== 'IMG') return;
    if (t.dataset.fb === '2') return;
    t.src = t.dataset.fb === '1' ? INLINE_PH : (t.dataset.fallback || PLACEHOLDER); t.dataset.fb = t.dataset.fb === '1' ? '2' : '1'; t.classList.add('is-placeholder');
  }, true);
  const img = (src) => !src ? PLACEHOLDER : /^(data:|https?:|\/\/)/.test(src) ? src : (CFG.siteUrl || '/') + String(src).replace(/^\/+/, '');

  /* ---------- SweetAlert helpers ---------- */
  const base = { customClass: { popup: 'sw-popup', confirmButton: 'btn btn-primary', cancelButton: 'btn btn-ghost', denyButton: 'btn btn-danger' }, buttonsStyling: false };
  const toast = (icon, title) => Swal.fire({ toast: true, position: 'top-end', icon, title, showConfirmButton: false, timer: 2600, timerProgressBar: true, customClass: { popup: 'sw-toast' } });
  const alert = (o) => Swal.fire(Object.assign({}, base, o));
  const confirmDelete = async (name, extra) => {
    const r = await Swal.fire(Object.assign({}, base, {
      icon: 'warning', title: 'Delete this item?', html: `<b>${esc(name)}</b> will be permanently removed.${extra ? '<br>' + extra : ''}<br>This action cannot be undone.`,
      showCancelButton: true, confirmButtonText: 'Yes, delete it', cancelButtonText: 'Cancel', reverseButtons: true, focusCancel: true,
      customClass: Object.assign({}, base.customClass, { confirmButton: 'btn btn-primary !bg-none !bg-red-500 !text-white' })
    }));
    return r.isConfirmed;
  };

  /* ---------- images ---------- */
  const readImage = (file, o = {}) => new Promise((res, rej) => {
    const max = o.maxBytes || 4 * 1024 * 1024;
    if (!file) return rej(new Error('No file'));
    if (!/^image\//.test(file.type)) return rej(new Error('Please choose an image file.'));
    if (file.size > max) return rej(new Error('File is too large (max ' + Math.round(max / 1048576) + ' MB).'));
    const fr = new FileReader();
    fr.onerror = () => rej(new Error('Could not read file.'));
    fr.onload = () => {
      if (file.type === 'image/svg+xml' || file.type === 'image/gif') return res(fr.result);
      const im = new Image();
      im.onerror = () => rej(new Error('Invalid image.'));
      im.onload = () => {
        const maxW = o.maxW || 1400, maxH = o.maxH || 7000;
        const k = Math.min(1, maxW / im.width, maxH / im.height);
        const c = document.createElement('canvas'); c.width = Math.round(im.width * k); c.height = Math.round(im.height * k);
        c.getContext('2d').drawImage(im, 0, 0, c.width, c.height);
        res(c.toDataURL(o.keepAlpha ? 'image/png' : 'image/jpeg', o.quality || 0.85));
      };
      im.src = fr.result;
    };
    fr.readAsDataURL(file);
  });
  const dropzone = (el, { onFile, accept }) => {
    el = typeof el === 'string' ? $(el) : el; if (!el) return;
    const input = document.createElement('input'); input.type = 'file'; input.accept = accept || 'image/*'; input.className = 'hidden';
    el.appendChild(input);
    el.addEventListener('click', (e) => { if (e.target !== input) input.click(); });
    input.addEventListener('change', () => { if (input.files[0]) onFile(input.files[0]); input.value = ''; });
    ['dragenter', 'dragover'].forEach(ev => el.addEventListener(ev, (e) => { e.preventDefault(); el.classList.add('drag'); }));
    ['dragleave', 'drop'].forEach(ev => el.addEventListener(ev, (e) => { e.preventDefault(); el.classList.remove('drag'); }));
    el.addEventListener('drop', (e) => { const f = e.dataTransfer.files[0]; if (f) onFile(f); });
  };
  /* hover-scroll preview for tall screenshots */
  const hoverScroll = (view) => {
    const im = $('img', view); if (!im) return;
    const host = view.parentElement;
    host.onmouseenter = () => { const sh = im.offsetHeight - view.offsetHeight; if (sh <= 0) return; view.style.setProperty('--dur', Math.min(Math.max(sh / 240, 3), 12) + 's'); view.classList.add('scrolling'); im.style.transform = `translateY(-${sh}px)`; };
    host.onmouseleave = () => { view.classList.remove('scrolling'); im.style.transform = 'translateY(0)'; };
  };

  /* ---------- tag input ---------- */
  const tagInput = (root, initial) => {
    root = typeof root === 'string' ? $(root) : root; let tags = (initial || []).slice();
    const input = $('input', root);
    const render = () => { $$('.tag', root).forEach(t => t.remove()); tags.forEach((t, i) => { const s = document.createElement('span'); s.className = 'tag'; s.innerHTML = `${esc(t)}<button type="button" aria-label="Remove" data-i="${i}">×</button>`; root.insertBefore(s, input); }); };
    const add = (v) => { v = v.trim().replace(/,$/, ''); if (v && tags.indexOf(v) < 0) { tags.push(v); render(); } input.value = ''; };
    input.addEventListener('keydown', (e) => { if (e.key === 'Enter' || e.key === ',') { e.preventDefault(); add(input.value); } else if (e.key === 'Backspace' && !input.value && tags.length) { tags.pop(); render(); } });
    input.addEventListener('blur', () => add(input.value));
    root.addEventListener('click', (e) => { const b = e.target.closest('button[data-i]'); if (b) { tags.splice(+b.dataset.i, 1); render(); } else input.focus(); });
    render();
    return { get: () => { add(input.value); return tags.slice(); }, set: (a) => { tags = (a || []).slice(); render(); } };
  };

  /* ---------- modal ---------- */
  const modal = {
    open(id) { const m = typeof id === 'string' ? $(id) : id; m.classList.add('open'); document.body.style.overflow = 'hidden'; const f = $('input,textarea,select', m); if (f) setTimeout(() => f.focus(), 50); },
    close(id) { const m = typeof id === 'string' ? $(id) : id; m.classList.remove('open'); document.body.style.overflow = ''; }
  };
  document.addEventListener('click', (e) => {
    if (e.target.closest('[data-modal-close]')) modal.close(e.target.closest('.modal-bg'));
    else if (e.target.classList && e.target.classList.contains('modal-bg')) modal.close(e.target);
  });
  document.addEventListener('keydown', (e) => { if (e.key === 'Escape') $$('.modal-bg.open').forEach(m => modal.close(m)); });

  /* ---------- form helpers ---------- */
  const setErr = (el, msg) => {
    el = typeof el === 'string' ? $(el) : el; if (!el) return;
    el.classList.toggle('invalid', !!msg);
    let e = el.parentElement.querySelector('.err'); if (!e) { e = document.createElement('p'); e.className = 'err'; el.parentElement.appendChild(e); }
    e.textContent = msg || ''; e.classList.toggle('show', !!msg);
  };
  const clearErrs = (form) => $$('.field.invalid', form).forEach(f => setErr(f, ''));
  /* show Laravel validation errors (422) next to the matching fields */
  const serverErrors = (form, err, fallback) => {
    const errors = (err && err.errors) || {}; let first = null; const loose = [];
    Object.keys(errors).forEach(k => {
      const name = k.split('.')[0], el = form && form.elements ? form.elements.namedItem(name) : null;
      if (el && el.classList) { setErr(el, errors[k][0]); first = first || el; } else loose.push(errors[k][0]);
    });
    if (first) first.scrollIntoView({ behavior: 'smooth', block: 'center' });
    toast('error', loose[0] || (err && err.status === 422 ? 'Please fix the highlighted fields' : (err && err.message) || fallback || 'Something went wrong'));
  };
  /* disable a button while a request runs */
  const busy = async (btn, label, fn) => {
    const old = btn ? btn.innerHTML : ''; if (btn) { btn.disabled = true; btn.innerHTML = label; }
    try { return await fn(); } finally { if (btn) { btn.disabled = false; btn.innerHTML = old; } }
  };
  const validUrl = (u) => { try { const x = new URL(u); return /^https?:$/.test(x.protocol); } catch (e) { return false; } };
  const validEmail = (v) => /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v);
  const strength = (pw) => { let s = 0; if (pw.length >= 8) s++; if (/[A-Z]/.test(pw) && /[a-z]/.test(pw)) s++; if (/\d/.test(pw)) s++; if (/[^A-Za-z0-9]/.test(pw)) s++; return s; };
  const bindStrength = (input, bar, label) => {
    input.addEventListener('input', () => {
      const s = strength(input.value), cols = ['#ef4444', '#f59e0b', '#eab308', '#34b28e', '#34b28e'], names = ['Too weak', 'Weak', 'Fair', 'Good', 'Strong'];
      const sp = $('span', bar); sp.style.width = (input.value ? (s + 1) * 20 : 0) + '%'; sp.style.background = cols[s];
      if (label) label.textContent = input.value ? names[s] : '';
    });
  };
  document.addEventListener('click', (e) => {
    const b = e.target.closest('[data-toggle-pass]'); if (!b) return;
    const i = $(b.dataset.togglePass); i.type = i.type === 'password' ? 'text' : 'password'; b.textContent = i.type === 'password' ? 'Show' : 'Hide';
  });

  /* ---------- data table ---------- */
  const table = (cfg) => {
    const root = typeof cfg.el === 'string' ? $(cfg.el) : cfg.el; if (!root) return;
    const pageSize = cfg.pageSize || (window.ADMIN_CONFIG && ADMIN_CONFIG.pageSize) || 8;
    let q = '', page = 1, sort = cfg.sort || null, filters = {}; const selected = new Set();
    const searchEl = cfg.search && $(cfg.search.input);
    (cfg.filters || []).forEach(f => { const el = $(f.input); filters[f.key] = ''; el.addEventListener('change', () => { filters[f.key] = el.value; page = 1; draw(); }); });
    if (searchEl) searchEl.addEventListener('input', () => { q = searchEl.value.trim().toLowerCase(); page = 1; draw(); });
    const rows = () => {
      let a = cfg.data().slice();
      if (q) a = a.filter(r => (cfg.search.keys || []).some(k => String(Array.isArray(r[k]) ? r[k].join(' ') : (r[k] == null ? '' : r[k])).toLowerCase().includes(q)));
      (cfg.filters || []).forEach(f => { const v = filters[f.key]; if (v) a = a.filter(r => f.match ? f.match(r, v) : String(r[f.key]) === v); });
      if (sort) a.sort((x, y) => { let A = x[sort.key], B = y[sort.key]; if (typeof A === 'string') { A = A.toLowerCase(); B = String(B || '').toLowerCase(); } return (A > B ? 1 : A < B ? -1 : 0) * (sort.dir === 'desc' ? -1 : 1); });
      return a;
    };
    const draw = () => {
      const all = rows(), pages = Math.max(1, Math.ceil(all.length / pageSize)); if (page > pages) page = pages;
      const slice = all.slice((page - 1) * pageSize, page * pageSize);
      const ths = (cfg.select ? '<th class="w-10"><input type="checkbox" data-all></th>' : '') + cfg.columns.map(c => `<th class="${c.sortable ? 'sortable' : ''} ${c.cls || ''}" data-k="${c.key || ''}">${c.label}${sort && sort.key === c.key ? (sort.dir === 'asc' ? ' ↑' : ' ↓') : ''}</th>`).join('');
      const trs = slice.map(r => `<tr data-id="${esc(r.id)}">${cfg.select ? `<td><input type="checkbox" data-sel value="${esc(r.id)}" ${selected.has(String(r.id)) ? 'checked' : ''}></td>` : ''}${cfg.columns.map(c => `<td class="${c.cls || ''}">${c.render ? c.render(r) : esc(r[c.key])}</td>`).join('')}</tr>`).join('');
      const from = all.length ? (page - 1) * pageSize + 1 : 0, to = Math.min(page * pageSize, all.length);
      let pg = ''; for (let i = 1; i <= pages; i++) { if (pages > 7 && i !== 1 && i !== pages && Math.abs(i - page) > 1) { if (!/…/.test(pg.slice(-12))) pg += '<button disabled>…</button>'; continue; } pg += `<button data-p="${i}" class="${i === page ? 'on' : ''}">${i}</button>`; }
      root.innerHTML = `<div class="tbl-wrap"><table class="tbl"><thead><tr>${ths}</tr></thead><tbody>${trs}</tbody></table></div>` +
        (all.length ? '' : `<div class="empty">${cfg.empty || 'Nothing found.'}</div>`) +
        `<div class="flex flex-wrap items-center justify-between gap-3 p-4 border-t border-line text-sm text-muted"><span>Showing ${from}–${to} of ${all.length}</span><div class="pg"><button data-p="${page - 1}" ${page === 1 ? 'disabled' : ''}>‹</button>${pg}<button data-p="${page + 1}" ${page === pages ? 'disabled' : ''}>›</button></div></div>`;
      const allCb = $('[data-all]', root); if (allCb) allCb.checked = slice.length && slice.every(r => selected.has(String(r.id)));
      if (cfg.onSelect) cfg.onSelect([...selected]);
      if (cfg.onDraw) cfg.onDraw(all, slice);
    };
    root.addEventListener('click', (e) => {
      const th = e.target.closest('th.sortable'); if (th) { const k = th.dataset.k; sort = sort && sort.key === k && sort.dir === 'asc' ? { key: k, dir: 'desc' } : { key: k, dir: 'asc' }; draw(); return; }
      const p = e.target.closest('[data-p]'); if (p && !p.disabled) { page = +p.dataset.p; draw(); return; }
      const a = e.target.closest('[data-act]'); if (a && cfg.onAction) { e.preventDefault(); e.stopPropagation(); cfg.onAction(a.dataset.act, a.dataset.id, a); return; }
      const tr = e.target.closest('tbody tr'); if (tr && cfg.onRow && !e.target.closest('a,button,input,label')) cfg.onRow(tr.dataset.id);
    });
    root.addEventListener('change', (e) => {
      if (e.target.matches('[data-all]')) { $$('[data-sel]', root).forEach(c => { c.checked = e.target.checked; e.target.checked ? selected.add(c.value) : selected.delete(c.value); }); if (cfg.onSelect) cfg.onSelect([...selected]); }
      else if (e.target.matches('[data-sel]')) { e.target.checked ? selected.add(e.target.value) : selected.delete(e.target.value); if (cfg.onSelect) cfg.onSelect([...selected]); }
      else if (e.target.matches('[data-toggle]') && cfg.onToggle) cfg.onToggle(e.target.dataset.id, e.target.dataset.toggle, e.target.checked);
    });
    draw();
    return { refresh: () => { selected.clear(); draw(); }, selected: () => [...selected] };
  };

  /* ---------- shell behaviour ---------- */
  const syncTheme = () => { const d = document.documentElement.classList.contains('dark'); $$('[data-ic="sun"]').forEach(e => e.classList.toggle('hidden', !d)); $$('[data-ic="moon"]').forEach(e => e.classList.toggle('hidden', d)); };
  document.addEventListener('DOMContentLoaded', () => {
    syncTheme();
    $$('[data-theme-toggle]').forEach(b => b.addEventListener('click', () => { const r = document.documentElement; r.classList.toggle('dark'); try { localStorage.setItem('adm_theme', r.classList.contains('dark') ? 'dark' : 'light'); } catch (e) {} syncTheme(); }));
    const sb = $('#sidebar'), ov = $('#sbOverlay');
    const tog = (o) => { sb.classList.toggle('open', o); ov.classList.toggle('open', o); };
    const t = $('#sbToggle'); if (t) { t.addEventListener('click', () => tog(!sb.classList.contains('open'))); ov.addEventListener('click', () => tog(false)); }
    $$('.dd').forEach(d => $('[data-dd]', d).addEventListener('click', (e) => { e.stopPropagation(); const o = d.classList.contains('open'); $$('.dd').forEach(x => x.classList.remove('open')); d.classList.toggle('open', !o); }));
    document.addEventListener('click', () => $$('.dd').forEach(x => x.classList.remove('open')));
    if (!window.Store) return;
    const u = Store.user();
    $$('[data-user-name]').forEach(e => e.textContent = u.name || ''); $$('[data-user-email]').forEach(e => e.textContent = u.email || ''); $$('[data-user-title]').forEach(e => e.textContent = u.title || '');
    $$('[data-user-avatar]').forEach(e => e.src = u.avatar || avatar(u.name));
    const unread = Store.unread();
    $$('[data-unread]').forEach(e => { e.textContent = unread; e.classList.toggle('hidden', !unread); });
    $$('[data-logout]').forEach(b => b.addEventListener('click', async () => {
      const r = await Swal.fire(Object.assign({}, base, { icon: 'question', title: 'Log out?', text: 'You will need to sign in again to access the dashboard.', showCancelButton: true, confirmButtonText: 'Log out', cancelButtonText: 'Stay', reverseButtons: true }));
      if (r.isConfirmed) Auth.logout();
    }));
  });

  /* form(): named access to controls (safe even for names like title/name/type) */
  const form = (el) => new Proxy(el, { get(t, p) { if (typeof p === 'string') { const c = t.elements && t.elements.namedItem(p); if (c) return c; } const v = t[p]; return typeof v === 'function' ? v.bind(t) : v; } });

  window.UI = { form, $, $$, esc, slugify, fmtDate, ym, TZ, taka, avatar, img, toast, alert, confirmDelete, readImage, dropzone, hoverScroll, tagInput, modal, setErr, clearErrs, serverErrors, busy, validUrl, validEmail, strength, bindStrength, table, base, PLACEHOLDER };
})();
