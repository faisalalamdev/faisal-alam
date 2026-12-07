/* Login / forgot password / reset password: quick client checks, then the form posts to Laravel. */
(function () {
  const { $, setErr, validEmail, bindStrength } = UI;
  const page = document.body.dataset.page;
  const shake = (el) => { if (!el) return; el.classList.remove('shake'); void el.offsetWidth; el.classList.add('shake'); };
  const card = $('#authCard');
  if (card && card.dataset.failed) shake(card);
  const sending = (btn, label) => { if (btn) { btn.disabled = true; btn.innerHTML = label; } };

  if (page === 'login') {
    const f = UI.form($('#loginForm'));
    f.addEventListener('submit', (e) => {
      const email = f.email.value.trim(), pw = f.password.value;
      setErr(f.email, !email ? 'Email is required.' : !validEmail(email) ? 'Enter a valid email address.' : '');
      setErr(f.password, !pw ? 'Password is required.' : '');
      if (!email || !validEmail(email) || !pw) { e.preventDefault(); return shake(card); }
      sending($('#loginBtn'), 'Signing in…');
    });
  }

  if (page === 'forgot') {
    const f = UI.form($('#forgotForm'));
    if (f) f.addEventListener('submit', (e) => {
      const email = f.email.value.trim();
      setErr(f.email, !email ? 'Email is required.' : !validEmail(email) ? 'Enter a valid email address.' : '');
      if (!email || !validEmail(email)) { e.preventDefault(); return shake(card); }
      sending($('button[type=submit]', f), 'Sending…');
    });
  }

  if (page === 'reset') {
    const f = UI.form($('#resetForm'));
    bindStrength(f.password, $('#strBar'), $('#strLabel'));
    f.addEventListener('submit', (e) => {
      const p = f.password.value, c = f.password_confirmation.value; let ok = true;
      if (p.length < 8) { setErr(f.password, 'Use at least 8 characters.'); ok = false; } else setErr(f.password, '');
      if (c !== p) { setErr(f.password_confirmation, 'Passwords do not match.'); ok = false; } else setErr(f.password_confirmation, '');
      if (!ok) { e.preventDefault(); return shake(card); }
      sending($('button[type=submit]', f), 'Saving…');
    });
  }
})();
