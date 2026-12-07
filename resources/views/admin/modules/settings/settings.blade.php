@extends('admin.dashboard')
@section('admin_title', 'Site settings — Admin')
@section('admin_page_title', 'Site settings')
@section('admin_contents')

<div class="flex flex-wrap items-end justify-between gap-3 mb-6"><div><h2 class="text-xl font-bold">Site settings</h2><p class="text-sm text-muted">Control how your website looks and behaves.</p></div><div class="flex flex-wrap gap-2"></div></div>
<div class="card"><div class="tabs px-3"><button class="tab on" data-tab="general">General</button><button class="tab" data-tab="logos">Logos & branding</button><button class="tab" data-tab="homepage">Homepage</button><button class="tab" data-tab="social">Social links</button><button class="tab" data-tab="seo">SEO</button><button class="tab" data-tab="system">System</button></div>
<div class="card-b">
 <div class="tab-pane on" id="tab-general"><form id="formGeneral" novalidate class="grid lg:grid-cols-2 gap-4 max-w-4xl">
  <div class="lg:col-span-2"><label class="label" for="siteTitle">Site title <span class=text-red-500>*</span> </label><input class="field" id="siteTitle" name="siteTitle"></div>
  <div class="lg:col-span-2"><label class="label" for="tagline">Tagline </label><input class="field" id="tagline" name="tagline"></div>
  <div><label class="label" for="email">Contact email <span class=text-red-500>*</span> </label><input class="field" id="email" name="email" type="email"></div><div><label class="label" for="phone">Phone </label><input class="field" id="phone" name="phone"></div>
  <div><label class="label" for="whatsapp">WhatsApp number <small>(digits with country code)</small></label><input class="field" id="whatsapp" name="whatsapp"></div><div><label class="label" for="location">Location </label><input class="field" id="location" name="location"></div>
  <div class="lg:col-span-2"><div class="pt-2"><button class="btn btn-primary" type="submit">Save changes</button></div></div></form>
  <div class="max-w-4xl mt-8 pt-6 border-t border-line"><h3 class="font-semibold mb-1">Resume / CV</h3><p class="text-sm text-muted mb-3">Current file: <b id="resumeName" class="text-ink"></b></p><div id="dzResume" class="dropzone"><p class="font-semibold text-sm">Click or drop a PDF to replace your resume</p><p class="text-xs text-muted">PDF · max 3 MB</p></div></div></div>
 <div class="tab-pane" id="tab-logos"><div class="grid md:grid-cols-2 gap-4 max-w-4xl">
  <div class="card"><div class="card-h"><div><h2>Logo for light mode</h2><p class="text-xs text-muted font-normal">Regular (dark) logo — shown on light backgrounds</p></div><button id="lLightReset" type="button" class="btn btn-ghost btn-sm hidden">Reset</button></div><div class="card-b"><div class="logo-box" style="background:#ffffff"><img id="lLightImg" src="{{ asset('assets/backend/images') }}/logo-light.png" alt="Logo for light mode"></div><div id="lLightDz" class="dropzone mt-4"><p class="font-semibold text-sm">Click or drop a logo</p><p class="text-xs text-muted">Recommended: 400 × 90 px · transparent PNG · max 1.5 MB</p></div></div></div>
  <div class="card"><div class="card-h"><div><h2>Logo for dark mode</h2><p class="text-xs text-muted font-normal">White logo — shown on dark backgrounds</p></div><button id="lDarkReset" type="button" class="btn btn-ghost btn-sm hidden">Reset</button></div><div class="card-b"><div class="logo-box" style="background:#161626"><img id="lDarkImg" src="{{ asset('assets/backend/images') }}/logo-dark.png" alt="Logo for dark mode"></div><div id="lDarkDz" class="dropzone mt-4"><p class="font-semibold text-sm">Click or drop a logo</p><p class="text-xs text-muted">Recommended: 400 × 90 px · transparent PNG · max 1.5 MB</p></div></div></div></div>
  <div class="card max-w-4xl mt-4"><div class="card-h"><div><h2>Favicon</h2><p class="text-xs text-muted font-normal">Small icon shown in the browser tab (square, ≥ 64px)</p></div><button id="favReset" type="button" class="btn btn-ghost btn-sm hidden">Reset</button></div><div class="card-b flex flex-wrap items-center gap-5"><div class="logo-box !w-24 !h-24"><img id="favImg" class="!max-h-12" src="{{ asset('assets/backend/images') }}/favicon-32.png" alt="Favicon"></div><div id="favDz" class="dropzone flex-1 min-w-[14rem]"><p class="font-semibold text-sm">Click or drop a favicon</p><p class="text-xs text-muted">Recommended: 64 × 64 px square · PNG / ICO · max 512 KB</p></div></div></div></div>
 <div class="tab-pane" id="tab-homepage"><form id="formHome" novalidate class="grid lg:grid-cols-2 gap-4 max-w-4xl">
  <div class="lg:col-span-2"><label class="label" for="heroTitle">Hero headline <span class=text-red-500>*</span> </label><textarea class="field" id="heroTitle" name="heroTitle" rows="2"></textarea></div>
  <div class="lg:col-span-2"><label class="label" for="heroText">Hero text </label><textarea class="field" id="heroText" name="heroText" rows="3"></textarea></div>
  <div class="lg:col-span-2 flex items-center justify-between card !rounded-xl p-4"><div><p class="font-semibold text-sm">Show “Available for new projects”</p><p class="text-xs text-muted">Green availability badge in the hero.</p></div><label class="switch"><input type="checkbox" name="available"><span></span></label></div>
  <div><label class="label" for="statYears">Years of experience </label><input class="field" id="statYears" name="statYears"></div><div><label class="label" for="statSites">Live websites </label><input class="field" id="statSites" name="statSites"></div>
  <div><label class="label" for="statGateways">Payment gateways </label><input class="field" id="statGateways" name="statGateways"></div><div><label class="label" for="statIndustries">Industries served </label><input class="field" id="statIndustries" name="statIndustries"></div>
  <div class="lg:col-span-2"><div class="pt-2"><button class="btn btn-primary" type="submit">Save changes</button></div></div></form></div>
 <div class="tab-pane" id="tab-social"><form id="formSocial" novalidate class="grid lg:grid-cols-2 gap-4 max-w-4xl">
  <div><label class="label" for="github">GitHub </label><input class="field" id="github" name="github" type="url" placeholder="https://github.com/…"></div><div><label class="label" for="linkedin">LinkedIn </label><input class="field" id="linkedin" name="linkedin" type="url"></div>
  <div><label class="label" for="website">Website </label><input class="field" id="website" name="website" type="url"></div><div><label class="label" for="facebook">Facebook </label><input class="field" id="facebook" name="facebook" type="url"></div>
  <div><label class="label" for="twitter">X / Twitter </label><input class="field" id="twitter" name="twitter" type="url"></div><div class="lg:col-span-2"><div class="pt-2"><button class="btn btn-primary" type="submit">Save changes</button></div></div></form></div>
 <div class="tab-pane" id="tab-seo"><form id="formSeo" novalidate class="grid gap-4 max-w-3xl">
  <div><div class="flex justify-between"><label class="label" for="metaDescription">Meta description</label><span id="descCount" class="text-xs text-muted font-mono"></span></div><textarea class="field" id="metaDescription" name="metaDescription" rows="3"></textarea></div>
  <div><label class="label" for="metaKeywords">Meta keywords <small>(comma separated)</small></label><input class="field" id="metaKeywords" name="metaKeywords"></div><div class="pt-2"><button class="btn btn-primary" type="submit">Save changes</button></div></form></div>
 <div class="tab-pane" id="tab-system"><form id="formSystem" novalidate class="grid gap-4 max-w-3xl">
  <div><label class="label" for="defaultTheme">Default theme for visitors </label><select class="field" id="defaultTheme" name="defaultTheme"><option value="dark">Dark</option><option value="light">Light</option></select></div>
  <div class="card !rounded-xl p-4"><div class="flex items-center justify-between gap-4"><div><p class="font-semibold text-sm">Maintenance mode</p><p class="text-xs text-muted">Visitors see the maintenance page while you work.</p></div><label class="switch"><input type="checkbox" name="maintenance"><span></span></label></div><div id="etaWrap" class="mt-4 hidden"><label class="label" for="maintenanceEta">Expected back online </label><input class="field" id="maintenanceEta" name="maintenanceEta" type="datetime-local"></div></div>
  <div class="pt-2"><button class="btn btn-primary" type="submit">Save changes</button></div></form>
  <div class="max-w-3xl mt-8 pt-6 border-t border-line"><h3 class="font-semibold">Cache</h3><p class="text-sm text-muted mb-3">Clear the config, route and view caches after deploying changes. Your content is not affected.</p><button type="button" id="clearCache" class="btn btn-ghost">Clear cache</button></div></div>
</div></div>

@endsection

@push('admin_scripts')
    <script src="{{ asset('assets/backend/js/settings.js') }}"></script>
@endpush
