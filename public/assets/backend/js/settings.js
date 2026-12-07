/* Site settings (tabs) */
(function () {
  const { $, $$, esc, setErr, clearErrs, validEmail, validUrl, readImage, dropzone, toast, confirmDelete } = UI;
  const s = Store.settings();
  /* tabs */
  const show = (n) => { $$('.tab').forEach(t => t.classList.toggle('on', t.dataset.tab === n)); $$('.tab-pane').forEach(p => p.classList.toggle('on', p.id === 'tab-' + n)); try { history.replaceState(null, '', '#' + n); } catch (e) {} };
  $$('.tab').forEach(t => t.addEventListener('click', () => show(t.dataset.tab)));
  const first = location.hash.slice(1); show(['general', 'logos', 'homepage', 'social', 'seo', 'system'].indexOf(first) > -1 ? first : 'general');
  const fill = (form, keys) => keys.forEach(k => { const el = form[k]; if (!el) return; if (el.type === 'checkbox') el.checked = !!s[k]; else el.value = s[k] == null ? '' : s[k]; });
  const grab = (form, keys) => { const o = {}; keys.forEach(k => { const el = form[k]; o[k] = el.type === 'checkbox' ? el.checked : el.value.trim(); }); return o; };
  const save = (patch, msg) => { if (Store.saveSettings(patch)) toast('success', msg || 'Settings saved'); };

  /* general */
  const g = UI.form($('#formGeneral')), gk = ['siteTitle', 'tagline', 'email', 'phone', 'whatsapp', 'location']; fill(g, gk);
  g.addEventListener('submit', (e) => { e.preventDefault(); clearErrs(g); let ok = true;
    if (!g.siteTitle.value.trim()) { setErr(g.siteTitle, 'Site title is required.'); ok = false; }
    if (!validEmail(g.email.value.trim())) { setErr(g.email, 'Enter a valid email address.'); ok = false; }
    if (!ok) return toast('error', 'Please fix the highlighted fields'); save(grab(g, gk), 'General settings saved'); });
  /* resume */
  $('#resumeName').textContent = s.resumeName || 'No file';
  dropzone('#dzResume', { accept: '.pdf,application/pdf', onFile: (f) => { if (f.type !== 'application/pdf') return UI.alert({ icon: 'error', title: 'PDF only', text: 'Please choose a PDF file.' }); if (f.size > 3 * 1048576) return UI.alert({ icon: 'error', title: 'File too large', text: 'Max 3 MB.' }); const fr = new FileReader(); fr.onload = () => { save({ resumeName: f.name, resumeData: fr.result }, 'Resume uploaded'); $('#resumeName').textContent = f.name; }; fr.readAsDataURL(f); } });

  /* logos */
  const logo = (key, boxId, imgId, def, opts) => {
    const render = () => { const v = Store.settings()[key]; $(imgId).src = v || def; $(boxId + 'Reset').classList.toggle('hidden', !v); };
    dropzone(boxId + 'Dz', { accept: 'image/png,image/svg+xml,image/jpeg,image/webp', onFile: async (f) => { try { const d = await readImage(f, Object.assign({ maxBytes: 1.5 * 1048576, maxW: 600, maxH: 300, keepAlpha: true }, opts)); save({ [key]: d }, 'Logo updated'); render(); if (key === 'logoLight') UI.$$('img[data-logo=light]').forEach(e => e.src = d); if (key === 'logoDark') UI.$$('img[data-logo=dark]').forEach(e => e.src = d); } catch (er) { UI.alert({ icon: 'error', title: 'Upload failed', text: er.message }); } } });
    $(boxId + 'Reset').addEventListener('click', async (e) => { e.stopPropagation(); if (await confirmDelete('The custom logo', 'The default logo will be used instead.')) { save({ [key]: '' }, 'Logo reset to default'); render(); const dflt = def; if (key === 'logoLight') UI.$$('img[data-logo=light]').forEach(x => x.src = dflt); if (key === 'logoDark') UI.$$('img[data-logo=dark]').forEach(x => x.src = dflt); } });
    render();
  };
  logo('logoLight', '#lLight', '#lLightImg', 'assets/images/logo-light.png'); logo('logoDark', '#lDark', '#lDarkImg', 'assets/images/logo-dark.png');
  const fav = () => { const v = Store.settings().favicon; $('#favImg').src = v || 'assets/images/favicon-32.png'; $('#favReset').classList.toggle('hidden', !v); };
  dropzone('#favDz', { accept: 'image/png,image/svg+xml,image/x-icon,image/jpeg', onFile: async (f) => { try { const d = await readImage(f, { maxBytes: 512 * 1024, maxW: 128, maxH: 128, keepAlpha: true }); save({ favicon: d }, 'Favicon updated'); fav(); } catch (er) { UI.alert({ icon: 'error', title: 'Upload failed', text: er.message }); } } });
  $('#favReset').addEventListener('click', (e) => { e.stopPropagation(); save({ favicon: '' }, 'Favicon reset'); fav(); }); fav();

  /* homepage */
  const h = UI.form($('#formHome')), hk = ['heroTitle', 'heroText', 'available', 'statYears', 'statSites', 'statGateways', 'statIndustries']; fill(h, hk);
  h.addEventListener('submit', (e) => { e.preventDefault(); clearErrs(h); if (!h.heroTitle.value.trim()) { setErr(h.heroTitle, 'Headline is required.'); return toast('error', 'Please fix the highlighted fields'); } save(grab(h, hk), 'Homepage content saved'); });
  /* social */
  const so = UI.form($('#formSocial')), sk = ['github', 'linkedin', 'website', 'facebook', 'twitter']; fill(so, sk);
  so.addEventListener('submit', (e) => { e.preventDefault(); clearErrs(so); let ok = true; sk.forEach(k => { const v = so[k].value.trim(); if (v && !validUrl(v)) { setErr(so[k], 'Enter a valid URL (https://…).'); ok = false; } }); if (!ok) return toast('error', 'Please fix the highlighted fields'); save(grab(so, sk), 'Social links saved'); });
  /* seo */
  const se = UI.form($('#formSeo')), ek = ['metaDescription', 'metaKeywords']; fill(se, ek);
  const cnt = () => $('#descCount').textContent = se.metaDescription.value.length + ' / 160'; se.metaDescription.addEventListener('input', cnt); cnt();
  se.addEventListener('submit', (e) => { e.preventDefault(); clearErrs(se); if (se.metaDescription.value.length > 160) { setErr(se.metaDescription, 'Keep the description under 160 characters.'); return toast('error', 'Please fix the highlighted fields'); } save(grab(se, ek), 'SEO settings saved'); });
  /* system */
  const sy = UI.form($('#formSystem')), yk = ['defaultTheme', 'maintenance', 'maintenanceEta']; fill(sy, yk);
  const eta = () => $('#etaWrap').classList.toggle('hidden', !sy.maintenance.checked); sy.maintenance.addEventListener('change', eta); eta();
  sy.addEventListener('submit', (e) => { e.preventDefault(); save(grab(sy, yk), sy.maintenance.checked ? 'Maintenance mode enabled' : 'System settings saved'); });
  $('#resetDemo').addEventListener('click', async () => { const r = await Swal.fire(Object.assign({}, UI.base, { icon: 'warning', title: 'Reset all demo data?', text: 'Projects, posts, messages and settings will return to the original demo content.', showCancelButton: true, confirmButtonText: 'Yes, reset', cancelButtonText: 'Cancel', reverseButtons: true })); if (r.isConfirmed) { const sess = localStorage.getItem('adm_session'); Store.resetDemo(); if (sess) localStorage.setItem('adm_session', sess); await UI.alert({ icon: 'success', title: 'Demo data restored' }); location.reload(); } });
})();
