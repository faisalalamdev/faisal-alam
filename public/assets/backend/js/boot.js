/* Runs in <head>: applies the saved admin theme before anything renders. Access control is done by Laravel. */
(function () {
  var r = document.documentElement;
  try { r.classList.toggle('dark', localStorage.getItem('adm_theme') !== 'light'); } catch (e) { r.classList.add('dark'); }
})();
