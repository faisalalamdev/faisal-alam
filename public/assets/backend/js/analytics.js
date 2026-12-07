/* Site Analytics: traffic chart and "View All" toggles. Data comes from window.ADMIN_DATA.analytics. */
(function () {
  const { $, $$ } = UI;
  const data = (window.ADMIN_DATA || {}).analytics || { labels: [], views: [], visitors: [] };

  /* View All / Show less */
  $$('[data-an-more]').forEach(btn => btn.addEventListener('click', () => {
    const card = btn.closest('[data-an-list]'), open = btn.getAttribute('aria-expanded') !== 'true';
    $$('[data-extra]', card).forEach(li => li.classList.toggle('hidden', !open));
    btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    btn.textContent = open ? 'Show less' : 'View All';
  }));

  /* refresh the page when a filter changes */
  $$('form[aria-label="Analytics filters"] select').forEach(s => s.addEventListener('change', () => s.form.requestSubmit ? s.form.requestSubmit() : s.form.submit()));

  const canvas = $('#trafficChart');
  if (!canvas) return;
  if (!window.Chart) { canvas.classList.add('hidden'); $('#chartFallback').classList.remove('hidden'); return; }

  const css = (v) => 'rgb(' + getComputedStyle(document.documentElement).getPropertyValue(v).trim().replace(/\s+/g, ', ') + ')';
  const pink = 'rgb(214, 51, 132)', green = 'rgb(34, 197, 94)';
  let chart;

  function draw() {
    const grid = css('--line'), muted = css('--muted');
    if (chart) chart.destroy();
    chart = new Chart(canvas, {
      type: 'line',
      data: {
        labels: data.labels,
        datasets: [
          { label: 'Views', data: data.views, borderColor: pink, backgroundColor: pink, borderWidth: 2.5, tension: 0.4, pointRadius: 3.5, pointHoverRadius: 6 },
          { label: 'Visitors', data: data.visitors, borderColor: green, backgroundColor: green, borderWidth: 2.5, borderDash: [7, 5], tension: 0.4, pointRadius: 3.5, pointHoverRadius: 6 }
        ]
      },
      options: {
        responsive: true, maintainAspectRatio: false, interaction: { mode: 'index', intersect: false },
        plugins: {
          legend: { position: 'top', labels: { color: muted, usePointStyle: false, boxWidth: 22, boxHeight: 3, font: { weight: '600' } } },
          tooltip: { padding: 10, cornerRadius: 8 }
        },
        scales: {
          x: { grid: { display: false }, ticks: { color: muted, font: { size: 10 }, maxRotation: 0, autoSkip: true, autoSkipPadding: 8 } },
          y: { beginAtZero: true, grid: { color: grid }, border: { display: false }, ticks: { color: muted, font: { size: 10 }, precision: 0 } }
        }
      }
    });
  }
  draw();

  /* redraw in the new colours when the theme changes */
  new MutationObserver(draw).observe(document.documentElement, { attributes: true, attributeFilter: ['class'] });
})();
