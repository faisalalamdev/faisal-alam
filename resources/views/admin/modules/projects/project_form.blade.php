<a href="{{ route('admin.projects.index') }}" class="inline-flex items-center gap-2 text-sm text-muted hover:text-brand mb-4"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m6-6-6 6 6 6"/></svg> Back to projects</a>
<h2 id="pageTitle" class="text-xl font-bold mb-4">Add project</h2><form id="projectForm" novalidate class="grid xl:grid-cols-[1.6fr_1fr] gap-4 items-start">
 <div class="space-y-4">
  <div class="card"><div class="card-h"><h2>Project details</h2></div><div class="card-b grid sm:grid-cols-2 gap-4">
    <div class="sm:col-span-2"><label class="label" for="title">Title <span class=text-red-500>*</span> </label><input class="field" id="title" name="title" placeholder="e.g. Trip Travello"></div>
    <div><label class="label" for="slug">Slug <span class=text-red-500>*</span> <small>(URL name)</small></label><input class="field" id="slug" name="slug" placeholder="trip-travello"></div>
    <div><label class="label" for="category">Category <span class=text-red-500>*</span> </label><input class="field" id="category" name="category" list="catList" placeholder="Laravel / WordPress"><datalist id="catList"></datalist></div>
    <div><label class="label" for="industry">Industry </label><input class="field" id="industry" name="industry" placeholder="Travel & Visa"></div>
    <div><label class="label" for="role">Role </label><input class="field" id="role" name="role" placeholder="Development & deployment"></div>
    <div class="sm:col-span-2"><label class="label" for="url">Live website URL <span class=text-red-500>*</span> </label><input class="field" id="url" name="url" type="url" placeholder="https://example.com"></div>
    <div class="sm:col-span-2"><label class="label" for="summary">Short summary <span class=text-red-500>*</span> <small>(shown on cards, max 220 chars)</small></label><textarea class="field" id="summary" name="summary" rows="2" maxlength="260"></textarea></div>
    <div class="sm:col-span-2"><label class="label" for="description">Full description </label><textarea class="field" id="description" name="description" rows="4"></textarea></div>
  </div></div>
  <div class="card"><div class="card-h"><h2>Tech stack</h2></div><div class="card-b"><div id="stackInput" class="tag-input"><input placeholder="Type and press Enter…"></div><p class="hint">Press Enter or comma to add a technology.</p></div></div>
  <div class="card"><div class="card-h"><h2>What's inside</h2><button type="button" id="addFeat" class="btn btn-ghost btn-sm"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" d="M12 5v14M5 12h14"/></svg> Add feature</button></div><div class="card-b"><div id="features"></div></div></div>
 </div>
 <div class="space-y-4 xl:sticky xl:top-20">
  <div class="card"><div class="card-h"><h2>Screenshot</h2></div><div class="card-b">
    <div id="dz" class="dropzone"><svg class="w-8 h-8 mx-auto text-brand" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="9" cy="10" r="2"/><path stroke-linecap="round" stroke-linejoin="round" d="m21 16-5-5-9 9"/></svg><p class="font-semibold mt-2">Click or drop a full-page screenshot (optional)</p><p class="text-xs text-muted">Recommended: 1200 px wide × 1500–6000 px tall · JPG / PNG / WebP · a “No image” placeholder is used if empty</p></div><p id="dzErr" class="err"></p>
    <div id="shotWrap" class="hidden"><div class="shot"><div class="shot-bar"><i></i><i></i><i></i><span id="shotUrl" class="ml-2 text-[11px] font-mono text-muted">example.com</span></div><div id="shotView" class="shot-view"><img id="shotImg" alt="Preview"></div></div><p class="hint">Hover the preview to see the scroll effect.</p><div class="flex gap-2 mt-3"><button type="button" id="changeImg" class="btn btn-ghost btn-sm">Change</button><button type="button" id="removeImg" class="btn btn-danger btn-sm">Remove</button></div></div>
  </div></div>
  <div class="card"><div class="card-b flex items-center justify-between gap-4"><div><p class="font-semibold text-sm">Featured on homepage</p><p class="text-xs text-muted">Show in the “Featured projects” section.</p></div><label class="switch"><input type="checkbox" name="featured"><span></span></label></div></div>
  <div class="card"><div class="card-b flex flex-wrap gap-2"><button class="btn btn-primary flex-1" type="submit">Save project</button><a href="{{ route('admin.projects.index') }}" class="btn btn-ghost">Cancel</a><button type="button" id="deleteBtn" class="btn btn-danger"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M10 11v6M14 11v6M6 7l1 12a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2l1-12M9 7V4h6v3"/></svg></button></div></div>
 </div>
</form>
