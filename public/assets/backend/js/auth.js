/* Login / forgot password / reset password */
(function () {
  const { $, setErr, validEmail, alert, toast, bindStrength } = UI;
  const page = document.body.dataset.page;
  const shake = (el) => { el.classList.remove('shake'); void el.offsetWidth; el.classList.add('shake'); };

  if (page === 'login') {
    const f = UI.form($('#loginForm')), card = $('#authCard');
    f.addEventListener('submit', (e) => {
      e.preventDefault();
      const email = f.email.value.trim(), pw = f.password.value; let bad = false;
      setErr(f.email, !email ? 'Email is required.' : !validEmail(email) ? 'Enter a valid email address.' : '');
      setErr(f.password, !pw ? 'Password is required.' : '');
      bad = !email || !validEmail(email) || !pw;
      if (bad) return shake(card);
      const btn = $('#loginBtn'); btn.disabled = true; btn.innerHTML = 'Signing in…';
      setTimeout(() => {
        if (Auth.login(email, pw, f.remember.checked)) {
          toast('success', 'Welcome back, ' + Store.user().name.split(' ')[0] + '!');
          setTimeout(() => location.href = 'index.html', 700);
        } else {
          btn.disabled = false; btn.innerHTML = 'Sign in'; shake(card);
          alert({ icon: 'error', title: 'Login failed', text: 'Incorrect email or password. Please try again.' });
        }
      }, 500);
    });
    const u = Store.user(); const hint = $('#demoHint'); if (hint) hint.innerHTML = `Demo login — <b>${UI.esc(u.email)}</b> / <b>admin123</b>`;
    $('#fillDemo') && $('#fillDemo').addEventListener('click', () => { f.email.value = u.email; f.password.value = u.password; });
  }

  if (page === 'forgot') {
    const f = UI.form($('#forgotForm'));
    f.addEventListener('submit', async (e) => {
      e.preventDefault();
      const email = f.email.value.trim();
      setErr(f.email, !email ? 'Email is required.' : !validEmail(email) ? 'Enter a valid email address.' : '');
      if (!email || !validEmail(email)) return shake($('#authCard'));
      const token = Auth.createReset(email);
      $('#forgotWrap').classList.add('hidden'); $('#sentWrap').classList.remove('hidden'); $('#sentEmail').textContent = email;
      if (token) {
        $('#demoLinkBox').classList.remove('hidden'); $('#demoLink').href = 'reset-password.html?token=' + token;
        toast('success', 'Reset link sent');
      } else toast('info', 'If that account exists, a link was sent');
    });
  }

  if (page === 'reset') {
    const token = new URLSearchParams(location.search).get('token');
    if (!Auth.checkReset(token)) { $('#resetWrap').classList.add('hidden'); $('#invalidWrap').classList.remove('hidden'); return; }
    const f = UI.form($('#resetForm')); bindStrength(f.password, $('#strBar'), $('#strLabel'));
    f.addEventListener('submit', async (e) => {
      e.preventDefault();
      const p = f.password.value, c = f.confirm.value; let ok = true;
      if (p.length < 8) { setErr(f.password, 'Use at least 8 characters.'); ok = false; } else setErr(f.password, '');
      if (c !== p) { setErr(f.confirm, 'Passwords do not match.'); ok = false; } else setErr(f.confirm, '');
      if (!ok) return shake($('#authCard'));
      Auth.resetPassword(token, p);
      await alert({ icon: 'success', title: 'Password updated', text: 'You can now sign in with your new password.', confirmButtonText: 'Go to login' });
      location.href = 'login.html';
    });
  }
})();
