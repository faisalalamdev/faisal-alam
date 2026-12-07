/* Shared layout: theme toggle, mobile menu. Loaded in <head>. */
(function () {
  const root = document.documentElement;
  /* Site details come from the Laravel layout (admin settings); these are fallbacks only. */
  window.SITE = Object.assign({ email: '', phone: '', wa: '', github: '', linkedin: '', web: '', theme: 'light', contactUrl: '' }, window.SITE || {});
  const fallback = window.SITE.theme === 'dark' ? 'dark' : 'light';
  let saved = null;
  try { saved = localStorage.getItem('theme'); } catch (e) {}
  root.classList.toggle('dark', (saved === 'dark' || saved === 'light' ? saved : fallback) === 'dark');

  function init() {
    const sync = () => { const d = root.classList.contains('dark');
      document.querySelectorAll('[data-ic="sun"]').forEach(e => e.classList.toggle('hidden', !d));
      document.querySelectorAll('[data-ic="moon"]').forEach(e => e.classList.toggle('hidden', d)); };
    sync();
    document.querySelectorAll('[data-theme-toggle]').forEach(b => b.addEventListener('click', () => {
      root.classList.toggle('dark'); try { localStorage.setItem('theme', root.classList.contains('dark') ? 'dark' : 'light'); } catch (e) {} sync(); }));
    const mb = document.querySelector('[data-menu-button]'), mn = document.querySelector('[data-mobile-nav]');
    if (mb && mn) mb.addEventListener('click', () => mn.classList.toggle('open'));
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init); else init();
})();
