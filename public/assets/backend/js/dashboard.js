/* Dashboard */
(function () {
  const { $, esc, fmtDate, img } = UI;
  const projects = Store.all('projects'), posts = Store.all('posts'), msgs = Store.all('messages'), services = Store.all('services');
  const set = (id, v) => { const e = $(id); if (e) e.textContent = v; };
  set('#sProjects', projects.length); set('#sPosts', posts.length); set('#sMsgs', Store.unread()); set('#sServices', services.length);
  set('#sFeatured', projects.filter(p => p.featured).length + ' featured'); set('#sTotalMsgs', msgs.length + ' total');
  const u = Store.user(); set('#welcome', 'Welcome back, ' + String(u.name || '').split(' ')[0] + ' 👋');

  /* donut: projects by category */
  const cats = {}; projects.forEach(p => cats[p.category] = (cats[p.category] || 0) + 1);
  const keys = Object.keys(cats), colors = ['--brand', '--brand2', '--mint', '--sky', '--violet'], total = projects.length || 1;
  let off = 0; const R = 15.9155;
  const segs = keys.map((k, i) => { const len = cats[k] / total * 100; const s = `<circle cx="21" cy="21" r="${R}" fill="none" stroke="rgb(var(${colors[i % 5]}))" stroke-width="5" stroke-dasharray="${Math.max(len - 1, 0)} ${100 - Math.max(len - 1, 0)}" stroke-dashoffset="${-off}" transform="rotate(-90 21 21)"/>`; off += len; return s; }).join('');
  $('#donut').innerHTML = `<svg viewBox="0 0 42 42" class="w-40 h-40"><circle cx="21" cy="21" r="${R}" fill="none" stroke="rgb(var(--surface2))" stroke-width="5"/>${segs}<text x="21" y="22.5" text-anchor="middle" font-size="8" font-weight="700" fill="rgb(var(--ink))">${projects.length}</text><text x="21" y="28" text-anchor="middle" font-size="3" fill="rgb(var(--muted))">projects</text></svg>`;
  $('#donutLegend').innerHTML = keys.map((k, i) => `<li class="flex items-center justify-between gap-6 text-sm"><span class="flex items-center gap-2"><i class="w-2.5 h-2.5 rounded-full" style="background:rgb(var(${colors[i % 5]}))"></i>${esc(k)}</span><b>${cats[k]}</b></li>`).join('') || '<li class="text-muted text-sm">No projects yet.</li>';

  /* bars: messages last 6 months */
  const now = new Date(), months = [];
  for (let i = 5; i >= 0; i--) { const d = new Date(now.getFullYear(), now.getMonth() - i, 1); months.push({ k: d.getFullYear() + '-' + d.getMonth(), l: d.toLocaleString('en', { month: 'short' }), n: 0 }); }
  msgs.forEach(m => { const d = new Date(m.createdAt), k = d.getFullYear() + '-' + d.getMonth(), x = months.find(o => o.k === k); if (x) x.n++; });
  const max = Math.max(1, ...months.map(m => m.n));
  $('#bars').innerHTML = months.map(m => `<div class="flex-1 flex flex-col items-center gap-2"><span class="text-xs font-semibold">${m.n}</span><div class="w-full max-w-[2.6rem] rounded-t-lg bg-gradient-to-t from-brand to-violet" style="height:${Math.max(6, m.n / max * 120)}px;opacity:${m.n ? 1 : .25}"></div><span class="text-xs text-muted">${m.l}</span></div>`).join('');

  /* recent messages / projects */
  $('#recentMsgs').innerHTML = msgs.slice(0, 5).map(m => `<a href="${Store.url('messages.index')}" class="flex items-start gap-3 p-3 rounded-lg hover:bg-tint1 transition"><img class="w-9 h-9 rounded-full" src="${UI.avatar(m.name)}" alt=""><div class="min-w-0 flex-1"><p class="text-sm font-semibold truncate">${esc(m.name)} ${m.read ? '' : '<span class="badge peach ml-1">New</span>'}</p><p class="text-xs text-muted truncate">${esc(m.subject)}</p></div><span class="text-xs text-muted whitespace-nowrap">${fmtDate(m.createdAt)}</span></a>`).join('') || '<p class="empty">No messages yet.</p>';
  $('#recentProjects').innerHTML = projects.slice(0, 5).map(p => `<tr><td><div class="flex items-center gap-3"><img class="thumb" src="${esc(img(p.image))}" alt=""><div><p class="font-semibold">${esc(p.title)}</p><p class="text-xs text-muted">${esc(p.industry || '')}</p></div></div></td><td><span class="chip">${esc(p.category)}</span></td><td class="text-muted text-xs">${fmtDate(p.createdAt)}</td><td class="text-right"><a class="btn-icon btn" href="${esc(Store.url('projects.edit', p.id))}" title="Edit"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m4 20 4-1 11-11a2.1 2.1 0 0 0-3-3L5 16l-1 4z"/></svg></a></td></tr>`).join('');
  const s = Store.settings();
  $('#siteStatus').innerHTML = s.maintenance ? '<span class="badge warn">Maintenance mode ON</span>' : '<span class="badge green">Site is live</span>';
})();
