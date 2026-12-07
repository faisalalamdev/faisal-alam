/* Runs in <head>: applies theme and guards private pages before anything renders. */
(function () {
  var r = document.documentElement;
  try { r.classList.toggle('dark', localStorage.getItem('adm_theme') !== 'light'); } catch (e) { r.classList.add('dark'); }
  var page = (location.pathname.split('/').pop() || 'index.html').toLowerCase();
  var open = ['login.html', 'forgot-password.html', 'reset-password.html', '404.html'];
  var s = null;
  try { s = JSON.parse(localStorage.getItem('adm_session') || sessionStorage.getItem('adm_session') || 'null'); } catch (e) {}
  if (!s && open.indexOf(page) < 0) location.replace('login.html');
  if (s && (page === 'login.html' || page === 'forgot-password.html')) location.replace('index.html');
})();
