/* Admin configuration. The Laravel layout sets window.ADMIN_CONFIG (URLs, routes, CSRF token) before this file. */
window.ADMIN_CONFIG = Object.assign({
  siteUrl: '/',              // link to the public website
  assetUrl: '/assets/backend/',
  routes: {},                // named Laravel routes, "__ID__" is replaced with the record id
  csrf: '',
  pageSize: 8
}, window.ADMIN_CONFIG || {});
