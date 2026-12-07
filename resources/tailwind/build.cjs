/*
 * Builds the precompiled Tailwind stylesheets used by the website and the admin panel
 * (replaces the in-browser Tailwind CDN compiler, which blocked rendering on every page).
 *
 * Run after changing Tailwind classes in views or JS:
 *   node resources/tailwind/build.cjs
 *
 * The theme is read from public/assets/{frontend,backend}/js/tailwind.config.js, so those stay the single source of truth.
 */
const { execFileSync } = require('child_process');
const fs = require('fs');
const path = require('path');
const vm = require('vm');

const root = path.resolve(__dirname, '../..');

function themeFrom(file) {
    const sandbox = { tailwind: {} };
    vm.runInNewContext(fs.readFileSync(path.join(root, file), 'utf8').replace(/^\s*tailwind\.config\s*=/m, 'tailwind.config ='), sandbox);
    return sandbox.tailwind.config;
}

const targets = {
    frontend: {
        theme: 'public/assets/frontend/js/tailwind.config.js',
        content: ['resources/views/frontend/**/*.blade.php', 'resources/views/errors/**/*.blade.php', 'public/assets/frontend/js/*.js', 'app/**/*.php'],
        output: 'public/assets/frontend/css/tailwind.css',
    },
    admin: {
        theme: 'public/assets/backend/js/tailwind.config.js',
        content: ['resources/views/admin/**/*.blade.php', 'public/assets/backend/js/*.js', 'app/**/*.php'],
        output: 'public/assets/backend/css/tailwind.css',
    },
};

const only = process.argv[2];
for (const [name, t] of Object.entries(targets)) {
    if (only && only !== name) continue;
    const config = { ...themeFrom(t.theme), content: t.content.map((g) => path.join(root, g)) };
    const tmp = path.join(__dirname, `.${name}.config.cjs`);
    fs.writeFileSync(tmp, 'module.exports = ' + JSON.stringify(config, null, 2) + ';\n');
    try {
        execFileSync('npx', ['--yes', 'tailwindcss@3.4.17', '-c', tmp, '-i', path.join(__dirname, `${name}.css`), '-o', path.join(root, t.output), '--minify'], { stdio: 'inherit', cwd: root });
    } finally {
        fs.unlinkSync(tmp);
    }
}
