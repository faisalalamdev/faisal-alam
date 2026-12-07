/* Profile */
(function () {
  const { $, $$, setErr, clearErrs, validEmail, readImage, dropzone, toast, bindStrength, fmtDate, serverErrors, busy } = UI;
  const f = UI.form($('#profileForm'));
  const u0 = Store.user();
  ['name', 'email', 'phone', 'title', 'bio'].forEach(k => f[k].value = u0[k] || '');
  const paint = () => {
    const u = Store.user(), src = u.avatar || UI.avatar(u.name);
    $$('[data-user-avatar]').forEach(e => e.src = src); $('#bigAvatar').src = src;
    $$('[data-user-name]').forEach(x => x.textContent = u.name || ''); $$('[data-user-email]').forEach(x => x.textContent = u.email || ''); $$('[data-user-title]').forEach(x => x.textContent = u.title || '');
    $('#avRemove').classList.toggle('hidden', !u.avatar);
  };
  paint();

  dropzone('#avDz', {
    onFile: async (file) => {
      try { const d = await readImage(file, { maxW: 320, maxH: 320, quality: .88 }); const r = await Store.uploadAvatar(d); paint(); toast('success', r.message); }
      catch (e) { UI.alert({ icon: 'error', title: 'Upload failed', text: (e.errors && e.errors.image && e.errors.image[0]) || e.message }); }
    }
  });
  $('#avRemove').addEventListener('click', async (e) => { e.stopPropagation(); try { const r = await Store.removeAvatar(); paint(); toast('success', r.message); } catch (er) { toast('error', er.message); } });

  /* session card */
  const sess = Auth.session() || {};
  $('#statSince').textContent = fmtDate(u0.createdAt);
  $('#sessTime').textContent = sess.at ? fmtDate(sess.at, true) : '—';
  $('#sessType').textContent = sess.remember ? 'Remembered on this device' : 'This browser session';
  const ua = navigator.userAgent; $('#sessBrowser').textContent = /Edg\//.test(ua) ? 'Microsoft Edge' : /Chrome\//.test(ua) ? 'Google Chrome' : /Firefox\//.test(ua) ? 'Mozilla Firefox' : /Safari\//.test(ua) ? 'Safari' : 'Browser';

  f.addEventListener('submit', async (e) => {
    e.preventDefault(); clearErrs(f); let ok = true;
    if (!f.name.value.trim()) { setErr(f.name, 'Name is required.'); ok = false; }
    if (!validEmail(f.email.value.trim())) { setErr(f.email, 'Enter a valid email address.'); ok = false; }
    if (!ok) return toast('error', 'Please fix the highlighted fields');
    const data = {}; ['name', 'email', 'phone', 'title', 'bio'].forEach(k => data[k] = f[k].value.trim());
    try { const r = await busy($('button[type=submit]', f), 'Saving…', () => Store.saveUser(data)); paint(); toast('success', r.message); }
    catch (err) { serverErrors(f, err); }
  });

  const p = UI.form($('#passForm')); bindStrength(p.newPass, $('#strBar'), $('#strLabel'));
  p.addEventListener('submit', async (e) => {
    e.preventDefault(); clearErrs(p); let ok = true;
    if (!p.current.value) { setErr(p.current, 'Enter your current password.'); ok = false; }
    if (p.newPass.value.length < 8) { setErr(p.newPass, 'Use at least 8 characters.'); ok = false; } else if (p.newPass.value === p.current.value) { setErr(p.newPass, 'New password must be different.'); ok = false; }
    if (p.confirm.value !== p.newPass.value) { setErr(p.confirm, 'Passwords do not match.'); ok = false; }
    if (!ok) return toast('error', 'Please fix the highlighted fields');
    try {
      const r = await busy($('button[type=submit]', p), 'Updating…', () => Store.changePassword({ current: p.current.value, newPass: p.newPass.value, confirm: p.confirm.value }));
      p.reset(); $('#strBar span').style.width = '0'; $('#strLabel').textContent = '';
      UI.alert({ icon: 'success', title: 'Password changed', text: r.message });
    } catch (err) { serverErrors(p, err); }
  });
})();
