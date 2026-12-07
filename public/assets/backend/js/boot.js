/* Runs in <head>: applies the saved admin theme before anything renders (light unless the user picked dark). */
(function () {
  var r = document.documentElement, t = null;
  try { t = localStorage.getItem('adm_theme'); } catch (e) {}
  r.classList.toggle('dark', t === 'dark');
})();
