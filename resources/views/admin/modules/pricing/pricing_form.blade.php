<a href="{{ route('admin.pricing.index') }}" class="inline-flex items-center gap-2 text-sm text-muted hover:text-brand mb-4"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m6-6-6 6 6 6"/></svg> Back to pricing</a><h2 id="pageTitle" class="text-xl font-bold mb-4">Add package</h2>
<form id="planForm" novalidate class="grid xl:grid-cols-[1.6fr_1fr] gap-4 items-start">
    <div class="space-y-4">
        <div class="card"><div class="card-h"><h2>Package details</h2></div><div class="card-b grid sm:grid-cols-2 gap-4">
            <div class="sm:col-span-2"><label class="label" for="name">Package name <span class=text-red-500>*</span></label><input class="field" id="name" name="name" placeholder="e.g. Laravel E-commerce Website"></div>
            <div><label class="label" for="category">Category <span class=text-red-500>*</span></label><select class="field" id="category" name="category"></select></div>
            <div><label class="label" for="type">Package type <span class=text-red-500>*</span></label><select class="field" id="type" name="type"></select></div>
            <div class="sm:col-span-2"><label class="label" for="slug">Slug <small>(used in links, e.g. /pricing#slug)</small></label><input class="field font-mono" id="slug" name="slug" placeholder="laravel-ecommerce-website"></div>
            <div class="sm:col-span-2"><label class="label" for="tagline">Tagline</label><input class="field" id="tagline" name="tagline" maxlength="255" placeholder="One line under the name"></div>
            <div class="sm:col-span-2"><label class="label" for="description">Description <span class=text-red-500>*</span></label><textarea class="field" id="description" name="description" rows="3"></textarea></div>
        </div></div>
        <div class="card"><div class="card-h"><h2>Price &amp; timeline</h2></div><div class="card-b grid sm:grid-cols-2 gap-4">
            <div><label class="label" for="price">Price in BDT (৳) <span class=text-red-500>*</span></label><div class="relative"><span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-muted font-semibold">৳</span><input class="field !pl-8" id="price" name="price" type="number" min="0" step="500" inputmode="numeric" placeholder="28000"></div></div>
            <div><label class="label" for="priceNote">Price note</label><input class="field" id="priceNote" name="priceNote" maxlength="100" placeholder="One-time · starting price"></div>
            <div><label class="label" for="delivery">Delivery time</label><input class="field" id="delivery" name="delivery" maxlength="60" placeholder="15–20 working days"></div>
            <div><label class="label" for="support">Free support</label><input class="field" id="support" name="support" maxlength="60" placeholder="60 days free support"></div>
            <div><label class="label" for="order">Display order <span class=text-red-500>*</span></label><input class="field" id="order" name="order" type="number" min="1"></div>
        </div></div>
        <div class="card"><div class="card-h"><h2>Key features</h2><button type="button" data-add-row="features" class="btn btn-ghost btn-sm"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" d="M12 5v14M5 12h14"/></svg> Add feature</button></div><div class="card-b"><div id="features" data-rows="features"></div></div></div>
        <div class="card"><div class="card-h"><h2>Deliverables</h2><button type="button" data-add-row="deliverables" class="btn btn-ghost btn-sm"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" d="M12 5v14M5 12h14"/></svg> Add deliverable</button></div><div class="card-b"><div id="deliverables" data-rows="deliverables"></div></div></div>
    </div>
    <div class="space-y-4 xl:sticky xl:top-20">
        <div class="card"><div class="card-h"><h2>Preview</h2></div><div class="card-b"><p class="text-xs text-muted" id="prevType">—</p><p class="font-semibold mt-1" id="prevName">Package name</p><p class="text-2xl font-extrabold mt-2" id="prevPrice">৳0</p><p class="text-xs text-muted" id="prevNote"></p></div></div>
        <div class="card"><div class="card-b space-y-4">
            <div class="flex items-center justify-between gap-4"><div><p class="font-semibold text-sm">Visible on website</p><p class="text-xs text-muted">Hidden packages are not shown publicly.</p></div><label class="switch"><input type="checkbox" name="visible"><span></span></label></div>
            <div class="flex items-center justify-between gap-4"><div><p class="font-semibold text-sm">Highlight package</p><p class="text-xs text-muted">Adds a “Most requested” badge.</p></div><label class="switch"><input type="checkbox" name="featured"><span></span></label></div>
        </div></div>
        <div class="card"><div class="card-b flex flex-wrap gap-2"><button class="btn btn-primary flex-1" type="submit">Save package</button><a href="{{ route('admin.pricing.index') }}" class="btn btn-ghost">Cancel</a><button type="button" id="deleteBtn" class="btn btn-danger" aria-label="Delete package"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M10 11v6M14 11v6M6 7l1 12a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2l1-12M9 7V4h6v3"/></svg></button></div></div>
    </div>
</form>
