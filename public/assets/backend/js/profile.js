/* Profile */
(function () {
  const { $, esc, setErr, clearErrs, validEmail, readImage, dropzone, toast, bindStrength, fmtDate } = UI;
  const u = Store.user(); const f = UI.form($('#profileForm'));
  ['name', 'email', 'phone', 'title', 'bio'].forEach(k => f[k].value = u[k] || '');
  const av = () => { const s = Store.user().avatar || UI.avatar(Store.user().name); $$('[data-user-avatar]').forEach(e => e.src = s); $('#bigAvatar').src = s; };
  const $$ = UI.$$; av();
  dropzone('#avDz', { onFile: async (file) => { try { const d = await readImage(file, { maxW: 320, maxH: 320, quality: .88 }); if (Store.saveUser({ avatar: d })) { av(); toast('success', 'Profile photo updated'); } } catch (e) { UI.alert({ icon: 'error', title: 'Upload failed', text: e.message }); } } });
  $('#avRemove').addEventListener('click', (e) => { e.stopPropagation(); Store.saveUser({ avatar: '' }); av(); toast('success', 'Profile photo removed'); });
  $('#statSince').textContent = fmtDate(Store.user().createdAt || (Store.all('projects').slice(-1)[0] || {}).createdAt || new Date());
  const sess = Auth.session(); $('#sessTime').textContent = sess ? fmtDate(sess.at, true) : '—'; $('#sessType').textContent = sess && sess.remember ? 'Remembered on this device' : 'This browser session';
  const ua = navigator.userAgent; $('#sessBrowser').textContent = /Edg\//.test(ua) ? 'Microsoft Edge' : /Chrome\//.test(ua) ? 'Google Chrome' : /Firefox\//.test(ua) ? 'Mozilla Firefox' : /Safari\//.test(ua) ? 'Safari' : 'Browser';

  f.addEventListener('submit', (e) => {
    e.preventDefault(); clearErrs(f); let ok = true;
    if (!f.name.value.trim()) { setErr(f.name, 'Name is required.'); ok = false; }
    if (!validEmail(f.email.value.trim())) { setErr(f.email, 'Enter a valid email address.'); ok = false; }
    if (!ok) return toast('error', 'Please fix the highlighted fields');
    const data = {}; ['name', 'email', 'phone', 'title', 'bio'].forEach(k => data[k] = f[k].value.trim());
    if (!Store.saveUser(data)) return; $$('[data-user-name]').forEach(x => x.textContent = data.name); $$('[data-user-email]').forEach(x => x.textContent = data.email); $$('[data-user-title]').forEach(x => x.textContent = data.title); av();
    toast('success', 'Profile updated');
  });

  const p = UI.form($('#passForm')); bindStrength(p.newPass, $('#strBar'), $('#strLabel'));
  p.addEventListener('submit', async (e) => {
    e.preventDefault(); clearErrs(p); let ok = true;
    if (!p.current.value) { setErr(p.current, 'Enter your current password.'); ok = false; }
    if (p.newPass.value.length < 8) { setErr(p.newPass, 'Use at least 8 characters.'); ok = false; } else if (p.newPass.value === p.current.value) { setErr(p.newPass, 'New password must be different.'); ok = false; }
    if (p.confirm.value !== p.newPass.value) { setErr(p.confirm, 'Passwords do not match.'); ok = false; }
    if (!ok) return toast('error', 'Please fix the highlighted fields');
    if (!Auth.changePassword(p.current.value, p.newPass.value)) { setErr(p.current, 'Current password is incorrect.'); return toast('error', 'Current password is incorrect'); }
    p.reset(); $('#strBar span').style.width = '0'; $('#strLabel').textContent = '';
    UI.alert({ icon: 'success', title: 'Password changed', text: 'Your password has been updated successfully.' });
  });
})();
