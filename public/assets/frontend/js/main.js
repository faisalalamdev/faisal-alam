/* Subtle effects: fade-in on scroll, skill bars, hover-scroll project previews, contact form, floating actions. */
(function () {
  const $ = (s, c = document) => c.querySelector(s);
  const $$ = (s, c = document) => [...c.querySelectorAll(s)];

  const io = new IntersectionObserver((es) => es.forEach(e => {
    if (!e.isIntersecting) return;
    e.target.classList.add('in');
    $$('.bar > span', e.target).forEach(b => b.style.width = b.dataset.level + '%');
    io.unobserve(e.target);
  }), { threshold: 0.1 });
  const observe = (root = document) => $$('.reveal', root).forEach(el => io.observe(el));

  /* hover-scroll: the page screenshot scrolls from top to bottom while hovering */
  function initShots(root = document) {
    $$('.shot-view', root).forEach(view => {
      if (view.dataset.bound) return; view.dataset.bound = 1;
      const img = $('img', view); if (!img) return;
      const host = view.closest('[data-shot-host]') || view;
      const go = () => {
        const shift = img.offsetHeight - view.offsetHeight; if (shift <= 0) return;
        view.style.setProperty('--dur', Math.min(Math.max(shift / 240, 3), 12) + 's');
        view.classList.add('scrolling'); img.style.transform = `translateY(-${shift}px)`;
      };
      const back = () => { view.classList.remove('scrolling'); img.style.transform = 'translateY(0)'; };
      host.addEventListener('mouseenter', go); host.addEventListener('mouseleave', back);
      host.addEventListener('touchstart', () => { view.classList.contains('scrolling') ? back() : go(); }, { passive: true });
      host.addEventListener('focusin', go); host.addEventListener('focusout', back);
    });
  }

  /* contact form: posts to Laravel (saved as a message in the admin panel) */
  const form = $('[data-contact-form]');
  if (form) form.addEventListener('submit', async (e) => {
    e.preventDefault();
    const note = $('[data-contact-note]'), btn = $('button[type=submit]', form);
    const say = (msg, ok) => { if (!note) return; note.textContent = msg; note.classList.toggle('text-brand', !!ok); note.classList.toggle('text-red-500', ok === false); };
    $$('[data-error-for]', form).forEach(el => { el.textContent = ''; el.classList.add('hidden'); });
    $$('.field', form).forEach(el => el.removeAttribute('aria-invalid'));
    if (!form.checkValidity()) { form.reportValidity(); return; }
    const token = (document.querySelector('meta[name="csrf-token"]') || {}).content || '';
    btn.disabled = true; say('Sending…');
    try {
      const res = await fetch(form.action || window.SITE.contactUrl, {
        method: 'POST', body: new FormData(form), credentials: 'same-origin',
        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': token }
      });
      const data = await res.json().catch(() => ({}));
      if (res.ok) { form.reset(); say(data.message || 'Thanks! Your message has been sent.', true); return; }
      if (res.status === 422 && data.errors) {
        Object.entries(data.errors).forEach(([name, msgs]) => {
          const field = form.elements.namedItem(name), out = $(`[data-error-for="${name}"]`, form);
          if (field) field.setAttribute('aria-invalid', 'true');
          if (out) { out.textContent = msgs[0]; out.classList.remove('hidden'); }
        });
        say('Please check the highlighted fields.', false); return;
      }
      say(res.status === 429 ? 'Too many messages. Please wait a minute and try again.' : res.status === 419 ? 'Your session expired. Please refresh the page and try again.' : (data.message || 'Something went wrong. Please try again.'), false);
    } catch (err) {
      say('Network error. Please check your connection and try again.', false);
    } finally { btn.disabled = false; }
  });

  /* analytics heartbeat: lets Site Analytics measure how long a visit lasts */
  const pingUrl = (window.SITE || {}).pingUrl;
  const csrf = (document.querySelector('meta[name="csrf-token"]') || {}).content;
  if (pingUrl && csrf && navigator.sendBeacon) {
    const ping = () => { const d = new FormData(); d.append('_token', csrf); navigator.sendBeacon(pingUrl, d); };
    let timer = setInterval(() => { if (document.visibilityState === 'visible') ping(); }, 30000);
    document.addEventListener('visibilitychange', () => { if (document.visibilityState === 'hidden') ping(); });
    window.addEventListener('pagehide', () => { clearInterval(timer); ping(); });
  }

  /* Back to Top: appears after scrolling, ring shows how far down the page you are */
  const topBtn = $('[data-back-to-top]');
  if (topBtn) {
    const ring = $('[data-top-progress]', topBtn);
    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)');
    let ticking = false;
    const update = () => {
      ticking = false;
      const max = document.documentElement.scrollHeight - window.innerHeight;
      const y = window.scrollY, show = y > Math.min(420, window.innerHeight * .6);
      topBtn.classList.toggle('show', show); topBtn.tabIndex = show ? 0 : -1; topBtn.setAttribute('aria-hidden', String(!show));
      if (ring) ring.style.strokeDashoffset = String(100 - (max > 0 ? Math.min(1, y / max) : 0) * 100);
    };
    window.addEventListener('scroll', () => { if (!ticking) { ticking = true; requestAnimationFrame(update); } }, { passive: true });
    window.addEventListener('resize', update, { passive: true });
    topBtn.addEventListener('click', () => {
      window.scrollTo({ top: 0, behavior: reduce.matches ? 'auto' : 'smooth' });
      const main = document.getElementById('main'); if (main) { main.setAttribute('tabindex', '-1'); main.focus({ preventScroll: true }); }
    });
    update();
  }

  /* WhatsApp launcher: small chat card that opens WhatsApp with the visitor's message */
  const wa = $('[data-wa]');
  if (wa) {
    const toggle = $('[data-wa-toggle]', wa), panel = $('[data-wa-panel]', wa), form = $('[data-wa-form]', wa), input = $('[data-wa-input]', wa);
    const setOpen = (open) => {
      panel.classList.toggle('open', open); panel.setAttribute('aria-hidden', String(!open));
      toggle.setAttribute('aria-expanded', String(open)); toggle.setAttribute('aria-label', open ? 'Close WhatsApp chat' : 'Chat on WhatsApp');
      if (open) { tick(); setTimeout(() => input.focus({ preventScroll: true }), 120); }
    };
    /* local time in Bangladesh, so visitors abroad know when a reply is likely */
    const timeEl = $('[data-wa-time]', wa), tz = (window.SITE || {}).timezone || 'Asia/Dhaka';
    const tick = () => { if (!timeEl) return; try { timeEl.textContent = new Intl.DateTimeFormat('en-US', { hour: 'numeric', minute: '2-digit', timeZone: tz }).format(new Date()) + ' local time'; } catch (e) {} };
    toggle.addEventListener('click', () => setOpen(!panel.classList.contains('open')));
    $('[data-wa-close]', wa).addEventListener('click', () => { setOpen(false); toggle.focus(); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && panel.classList.contains('open')) { setOpen(false); toggle.focus(); } });
    document.addEventListener('click', (e) => { if (panel.classList.contains('open') && !wa.contains(e.target)) setOpen(false); });
    $$('[data-wa-topic]', wa).forEach(b => b.addEventListener('click', () => {
      $$('[data-wa-topic]', wa).forEach(x => x.classList.toggle('active', x === b));
      input.value = b.dataset.waTopic + ' ';
      input.focus(); input.setSelectionRange(input.value.length, input.value.length);
    }));
    input.addEventListener('keydown', (e) => { if (e.key === 'Enter' && !e.shiftKey) { e.preventDefault(); form.requestSubmit ? form.requestSubmit() : form.submit(); } });
    form.addEventListener('submit', (e) => {
      e.preventDefault();
      const text = input.value.trim() || 'Hi! I found your website and would like to discuss a project.';
      window.open(form.action + '?text=' + encodeURIComponent(`${text}\n\n(Sent from: ${location.href})`), '_blank', 'noopener');
      input.value = ''; $$('[data-wa-topic]', wa).forEach(x => x.classList.remove('active')); setOpen(false);
    });
  }

  window.Fx = { observe, initShots };
  const run = () => { observe(); initShots(); };
  document.addEventListener('DOMContentLoaded', run);
  if (document.readyState !== 'loading') run();
})();
