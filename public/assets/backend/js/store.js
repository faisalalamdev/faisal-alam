/* Data layer (localStorage demo). Every read/write in the admin goes through Store/Auth,
   so replacing this single file with fetch() calls to your Laravel API makes the admin dynamic. */
(function () {
  const NS = 'adm_';
  const read = (k, d) => { try { const v = localStorage.getItem(NS + k); return v ? JSON.parse(v) : d; } catch (e) { return d; } };
  const write = (k, v) => {
    try { localStorage.setItem(NS + k, JSON.stringify(v)); return true; }
    catch (e) { if (window.Swal) Swal.fire({ icon: 'error', title: 'Storage full', text: 'Browser storage is full. Use smaller images or delete some items.', customClass: { popup: 'sw-popup', confirmButton: 'btn btn-primary' }, buttonsStyling: false }); return false; }
  };
  if (!read('seeded', false) && window.ADMIN_SEED) {
    Object.keys(ADMIN_SEED).forEach(k => write(k, ADMIN_SEED[k])); write('seeded', true);
  }
  const uid = () => Date.now().toString(36) + Math.random().toString(36).slice(2, 6);
  const Store = {
    all: (n) => read(n, []),
    get: (n, id) => read(n, []).find(x => String(x.id) === String(id)),
    add(n, item) { const a = read(n, []); item = Object.assign({ id: uid(), createdAt: new Date().toISOString() }, item); a.unshift(item); return write(n, a) ? item : null; },
    update(n, id, patch) { const a = read(n, []); const i = a.findIndex(x => String(x.id) === String(id)); if (i < 0) return null; a[i] = Object.assign({}, a[i], patch, { updatedAt: new Date().toISOString() }); return write(n, a) ? a[i] : null; },
    remove(n, id) { write(n, read(n, []).filter(x => String(x.id) !== String(id))); },
    removeMany(n, ids) { const s = ids.map(String); write(n, read(n, []).filter(x => s.indexOf(String(x.id)) < 0)); },
    settings: () => Object.assign({}, window.ADMIN_SEED ? ADMIN_SEED.settings : {}, read('settings', {})),
    saveSettings(p) { return write('settings', Object.assign(Store.settings(), p)); },
    user: () => Object.assign({}, window.ADMIN_SEED ? ADMIN_SEED.user : {}, read('user', {})),
    saveUser(p) { return write('user', Object.assign(Store.user(), p)); },
    resetDemo() { Object.keys(localStorage).filter(k => k.indexOf(NS) === 0 && k !== NS + 'theme').forEach(k => localStorage.removeItem(k)); }
  };
  const Auth = {
    session() { try { return JSON.parse(localStorage.getItem('adm_session') || sessionStorage.getItem('adm_session') || 'null'); } catch (e) { return null; } },
    login(email, pw, remember) {
      const u = Store.user();
      if (email.trim().toLowerCase() !== u.email.toLowerCase() || pw !== u.password) return false;
      const s = JSON.stringify({ email: u.email, at: new Date().toISOString(), remember: !!remember });
      (remember ? localStorage : sessionStorage).setItem('adm_session', s); return true;
    },
    logout() { localStorage.removeItem('adm_session'); sessionStorage.removeItem('adm_session'); location.href = 'login.html'; },
    createReset(email) {
      if (email.trim().toLowerCase() !== Store.user().email.toLowerCase()) return null;
      const t = uid() + uid(); write('reset', { token: t, exp: Date.now() + 15 * 60 * 1000 }); return t;
    },
    checkReset(t) { const r = read('reset', null); return !!(r && t && r.token === t && r.exp > Date.now()); },
    resetPassword(t, pw) { if (!Auth.checkReset(t)) return false; Store.saveUser({ password: pw }); localStorage.removeItem(NS + 'reset'); return true; },
    changePassword(cur, pw) { if (cur !== Store.user().password) return false; Store.saveUser({ password: pw }); return true; }
  };
  window.Store = Store; window.Auth = Auth;
})();
