/* Site settings (tabs) */
(function () {
  const { $, $$, setErr, clearErrs, validEmail, validUrl, readImage, dropzone, toast, confirmDelete, serverErrors, busy } = UI;
  const s = Store.settings();
  const ASSET = (window.ADMIN_CONFIG && ADMIN_CONFIG.assetUrl) || '';

  /* tabs */
  const show = (n) => { $$('.tab').forEach(t => t.classList.toggle('on', t.dataset.tab === n)); $$('.tab-pane').forEach(p => p.classList.toggle('on', p.id === 'tab-' + n)); try { history.replaceState(null, '', '#' + n); } catch (e) {} };
  $$('.tab').forEach(t => t.addEventListener('click', () => show(t.dataset.tab)));
  const first = location.hash.slice(1); show(['general', 'logos', 'homepage', 'social', 'seo', 'system'].indexOf(first) > -1 ? first : 'general');

  const fill = (form, keys) => keys.forEach(k => { const el = form[k]; if (!el) return; if (el.type === 'checkbox') el.checked = !!s[k]; else el.value = s[k] == null ? '' : s[k]; });
  const grab = (form, keys) => { const o = {}; keys.forEach(k => { const el = form[k]; o[k] = el.type === 'checkbox' ? el.checked : el.value.trim(); }); return o; };
  const save = async (form, group, keys) => {
    try {
      const r = await busy($('button[type=submit]', form), 'Saving…', () => Store.saveSettings(group, grab(form, keys)));
      toast('success', r.message);
    } catch (err) { serverErrors(form, err); }
  };

  /* general */
  const g = UI.form($('#formGeneral')), gk = ['siteTitle', 'tagline', 'email', 'phone', 'whatsapp', 'location']; fill(g, gk);
  g.addEventListener('submit', (e) => {
    e.preventDefault(); clearErrs(g); let ok = true;
    if (!g.siteTitle.value.trim()) { setErr(g.siteTitle, 'Site title is required.'); ok = false; }
    if (!validEmail(g.email.value.trim())) { setErr(g.email, 'Enter a valid email address.'); ok = false; }
    if (!ok) return toast('error', 'Please fix the highlighted fields');
    save(g, 'general', gk);
  });

  /* resume */
  const resumeLabel = () => { const cur = Store.settings(); $('#resumeName').innerHTML = cur.resumeUrl ? `<a class="text-brand hover:underline" target="_blank" rel="noopener" href="${UI.esc(cur.resumeUrl)}">${UI.esc(cur.resumeName || 'Resume')}</a>` : 'No file'; };
  resumeLabel();
  dropzone('#dzResume', {
    accept: '.pdf,application/pdf', onFile: async (f) => {
      if (f.type !== 'application/pdf') return UI.alert({ icon: 'error', title: 'PDF only', text: 'Please choose a PDF file.' });
      if (f.size > 3 * 1048576) return UI.alert({ icon: 'error', title: 'File too large', text: 'Max 3 MB.' });
      try { const r = await Store.uploadResume(f); resumeLabel(); toast('success', r.message); }
      catch (err) { UI.alert({ icon: 'error', title: 'Upload failed', text: (err.errors && err.errors.resume && err.errors.resume[0]) || err.message }); }
    }
  });

  /* logos */
  const swap = (key, url) => { if (key === 'logoLight') $$('img[data-logo=light]').forEach(e => e.src = url); if (key === 'logoDark') $$('img[data-logo=dark]').forEach(e => e.src = url); };
  const logo = (key, boxId, imgId, def, opts) => {
    const render = () => { const v = Store.settings()[key]; $(imgId).src = v || def; $(boxId + 'Reset').classList.toggle('hidden', !v); };
    dropzone(boxId + 'Dz', {
      accept: 'image/png,image/jpeg,image/webp', onFile: async (f) => {
        try {
          const d = await readImage(f, Object.assign({ maxBytes: 1.5 * 1048576, maxW: 600, maxH: 300, keepAlpha: true }, opts));
          const r = await Store.uploadBrand(key, d); render(); swap(key, r.url); toast('success', r.message);
        } catch (er) { UI.alert({ icon: 'error', title: 'Upload failed', text: (er.errors && er.errors.image && er.errors.image[0]) || er.message }); }
      }
    });
    $(boxId + 'Reset').addEventListener('click', async (e) => {
      e.stopPropagation();
      if (await confirmDelete('The custom logo', 'The default logo will be used instead.')) {
        try { const r = await Store.resetBrand(key); render(); swap(key, def); toast('success', r.message); } catch (er) { toast('error', er.message); }
      }
    });
    render();
  };
  logo('logoLight', '#lLight', '#lLightImg', ASSET + 'images/logo-light.png');
  logo('logoDark', '#lDark', '#lDarkImg', ASSET + 'images/logo-dark.png');
  const fav = () => { const v = Store.settings().favicon; $('#favImg').src = v || ASSET + 'images/favicon-32.png'; $('#favReset').classList.toggle('hidden', !v); };
  dropzone('#favDz', {
    accept: 'image/png,image/x-icon,image/jpeg,image/webp', onFile: async (f) => {
      try {
        const d = /icon/.test(f.type) ? await new Promise((res, rej) => { const fr = new FileReader(); fr.onload = () => res(fr.result); fr.onerror = () => rej(new Error('Could not read file.')); fr.readAsDataURL(f); }) : await readImage(f, { maxBytes: 512 * 1024, maxW: 128, maxH: 128, keepAlpha: true });
        const r = await Store.uploadBrand('favicon', d); fav(); toast('success', r.message);
      } catch (er) { UI.alert({ icon: 'error', title: 'Upload failed', text: (er.errors && er.errors.image && er.errors.image[0]) || er.message }); }
    }
  });
  $('#favReset').addEventListener('click', async (e) => { e.stopPropagation(); try { const r = await Store.resetBrand('favicon'); fav(); toast('success', r.message); } catch (er) { toast('error', er.message); } });
  fav();

  /* homepage */
  const h = UI.form($('#formHome')), hk = ['heroTitle', 'heroText', 'available', 'statYears', 'statSites', 'statGateways', 'statIndustries']; fill(h, hk);
  h.addEventListener('submit', (e) => { e.preventDefault(); clearErrs(h); if (!h.heroTitle.value.trim()) { setErr(h.heroTitle, 'Headline is required.'); return toast('error', 'Please fix the highlighted fields'); } save(h, 'homepage', hk); });

  /* social */
  const so = UI.form($('#formSocial')), sk = ['github', 'linkedin', 'website', 'facebook', 'twitter']; fill(so, sk);
  so.addEventListener('submit', (e) => { e.preventDefault(); clearErrs(so); let ok = true; sk.forEach(k => { const v = so[k].value.trim(); if (v && !validUrl(v)) { setErr(so[k], 'Enter a valid URL (https://…).'); ok = false; } }); if (!ok) return toast('error', 'Please fix the highlighted fields'); save(so, 'social', sk); });

  /* seo */
  const se = UI.form($('#formSeo')), ek = ['metaDescription', 'metaKeywords']; fill(se, ek);
  const cnt = () => $('#descCount').textContent = se.metaDescription.value.length + ' / 160'; se.metaDescription.addEventListener('input', cnt); cnt();
  se.addEventListener('submit', (e) => { e.preventDefault(); clearErrs(se); if (se.metaDescription.value.length > 160) { setErr(se.metaDescription, 'Keep the description under 160 characters.'); return toast('error', 'Please fix the highlighted fields'); } save(se, 'seo', ek); });

  /* system */
  const sy = UI.form($('#formSystem')), yk = ['defaultTheme', 'maintenance', 'maintenanceEta']; fill(sy, yk);
  const eta = () => $('#etaWrap').classList.toggle('hidden', !sy.maintenance.checked); sy.maintenance.addEventListener('change', eta); eta();
  sy.addEventListener('submit', async (e) => {
    e.preventDefault(); clearErrs(sy);
    await save(sy, 'system', yk);
    UI.$$('[data-site-status]').forEach(el => el.innerHTML = sy.maintenance.checked ? '<span class="badge warn">Maintenance mode ON</span>' : '');
  });
  $('#clearCache').addEventListener('click', async () => {
    const r = await Swal.fire(Object.assign({}, UI.base, { icon: 'question', title: 'Clear the cache?', text: 'Config, route and view caches will be rebuilt. Your content is not affected.', showCancelButton: true, confirmButtonText: 'Clear cache', cancelButtonText: 'Cancel', reverseButtons: true }));
    if (!r.isConfirmed) return;
    try { const res = await busy($('#clearCache'), 'Clearing…', () => Store.clearCache()); toast('success', res.message); } catch (er) { toast('error', er.message); }
  });
})();
