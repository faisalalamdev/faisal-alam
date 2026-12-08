/* Data layer. Pages read the records Laravel rendered into window.ADMIN_DATA;
   every write goes to the Laravel admin routes and returns a Promise. */
(function () {
  const cfg = window.ADMIN_CONFIG || {};
  const D = window.ADMIN_DATA || {};
  const routes = cfg.routes || {};
  const ROUTE = { projects: 'projects', posts: 'blog', services: 'services', plans: 'pricing', skills: 'skills', experience: 'experience', messages: 'messages' };
  const cache = {};
  Object.keys(D).forEach(k => { if (Array.isArray(D[k])) cache[k] = D[k].slice(); });
  const list = (n) => (cache[n] = cache[n] || []);
  const url = (name, id) => {
    const u = routes[name];
    if (!u) throw new Error('Unknown route: ' + name);
    return id == null ? u : u.replace('__ID__', encodeURIComponent(id));
  };

  class ApiError extends Error {
    constructor(message, status, errors, data) { super(message); this.status = status; this.errors = errors || {}; this.data = data || {}; }
  }

  let expiredShown = false;
  async function request(method, u, body) {
    const isForm = body instanceof FormData;
    const headers = { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': cfg.csrf };
    if (body != null && !isForm) headers['Content-Type'] = 'application/json';
    let res;
    try {
      res = await fetch(u, { method, headers, credentials: 'same-origin', body: body == null ? undefined : (isForm ? body : JSON.stringify(body)) });
    } catch (e) {
      throw new ApiError('Network error. Check your connection and try again.', 0);
    }
    let json = {};
    try { json = await res.json(); } catch (e) { json = {}; }
    if (res.status === 401 || res.status === 419) {
      if (!expiredShown && window.Swal) {
        expiredShown = true;
        await Swal.fire({ icon: 'warning', title: 'Session expired', text: 'Please sign in again.', confirmButtonText: 'Sign in', customClass: { popup: 'sw-popup', confirmButton: 'btn btn-primary' }, buttonsStyling: false });
      }
      location.href = routes.login || location.href;
      throw new ApiError('Session expired', res.status);
    }
    if (!res.ok) {
      const msg = res.status === 422 ? (json.message || 'Please fix the highlighted fields') : (json.message || 'Something went wrong (' + res.status + ').');
      throw new ApiError(msg, res.status, json.errors, json);
    }
    return json;
  }

  const put = (n, item) => { const a = list(n); const i = a.findIndex(x => String(x.id) === String(item.id)); if (i < 0) a.unshift(item); else a[i] = item; return item; };
  const drop = (n, ids) => { const s = [].concat(ids).map(String); cache[n] = list(n).filter(x => s.indexOf(String(x.id)) < 0); };
  const setUnread = (n) => { if (typeof n === 'number') D.unread = n; };

  const Store = {
    all: (n) => list(n),
    get: (n, id) => list(n).find(x => String(x.id) === String(id)),
    item: () => D.item || null,
    url,
    async add(n, item) { const r = await request('POST', url(ROUTE[n] + '.store'), item); put(n, r.item); return r; },
    async update(n, id, patch) { const r = await request('PUT', url(ROUTE[n] + '.update', id), patch); put(n, r.item); return r; },
    async toggle(n, id, patch) { const r = await request('PATCH', url(ROUTE[n] + '.toggle', id), patch); put(n, r.item); return r; },
    async remove(n, id) { const r = await request('DELETE', url(ROUTE[n] + '.destroy', id)); drop(n, id); setUnread(r.unread); return r; },
    async removeMany(n, ids) { const r = await request('POST', url(ROUTE[n] + '.bulk-destroy'), { ids: ids.map(Number) }); drop(n, ids); setUnread(r.unread); return r; },

    /* messages */
    async markRead(id, read) { const r = await request('PATCH', url('messages.update', id), { read: !!read }); put('messages', r.item); setUnread(r.unread); return r; },
    async markAllRead() { const r = await request('POST', url('messages.mark-all-read')); list('messages').forEach(m => { m.read = true; }); setUnread(0); return r; },
    unread: () => typeof D.unread === 'number' ? D.unread : list('messages').filter(m => !m.read).length,

    /* settings */
    settings: () => Object.assign({}, D.settings || {}),
    async saveSettings(group, data) { const r = await request('PUT', url('settings.update', group), data); D.settings = r.settings; return r; },
    async uploadBrand(key, dataUrl) { const r = await request('POST', url('settings.branding.upload', key), { image: dataUrl }); D.settings = r.settings; return r; },
    async resetBrand(key) { const r = await request('DELETE', url('settings.branding.reset', key)); D.settings = r.settings; return r; },
    async uploadResume(file) { const f = new FormData(); f.append('resume', file); const r = await request('POST', url('settings.resume'), f); D.settings = r.settings; return r; },
    async clearCache() { return request('POST', url('cache.clear')); },

    /* profile */
    user: () => Object.assign({}, D.user || {}),
    async saveUser(data) { const r = await request('PUT', url('profile.update'), data); D.user = r.user; return r; },
    async uploadAvatar(dataUrl) { const r = await request('POST', url('profile.avatar'), { image: dataUrl }); D.user = r.user; return r; },
    async removeAvatar() { const r = await request('DELETE', url('profile.avatar.remove')); D.user = r.user; return r; },
    async changePassword(data) { return request('PUT', url('profile.password'), data); }
  };

  const Auth = {
    session: () => D.session || null,
    logout() { const f = document.getElementById('logoutForm'); if (f) f.submit(); }
  };

  window.Store = Store; window.Auth = Auth; window.ApiError = ApiError;
})();
