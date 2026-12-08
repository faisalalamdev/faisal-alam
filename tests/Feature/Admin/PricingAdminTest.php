<?php

use App\Models\Admin;
use App\Models\Post;
use App\Models\PricingPlan;

beforeEach(function () {
    $this->seed();
    $this->actingAs(Admin::query()->where('email', 'admin@admin.com')->firstOrFail(), 'admin');
});

it('renders the pricing admin pages', function () {
    $plan = PricingPlan::query()->firstOrFail();

    $this->get('/admin/pricing')->assertOk()->assertSee('Pricing packages');
    $this->get('/admin/pricing/create')->assertOk();
    $this->get("/admin/pricing/{$plan->id}/edit")->assertOk();
});

it('creates, updates, hides and deletes a package', function () {
    $id = $this->postJson('/admin/pricing', [
        'category' => 'WordPress', 'type' => 'portfolio', 'name' => 'WordPress Landing Page',
        'description' => 'A single conversion-focused page.', 'price' => 8000, 'order' => 5, 'visible' => true,
        'features' => ['One page', '', 'Contact form'], 'deliverables' => ['Live page'],
    ])->assertCreated()
        ->assertJsonPath('item.slug', 'wordpress-landing-page')
        ->assertJsonPath('item.priceLabel', '৳8,000')
        ->assertJsonPath('item.features', ['One page', 'Contact form'])
        ->json('item.id');

    $this->get('/pricing')->assertSee('WordPress Landing Page')->assertSee('৳8,000');

    $this->putJson("/admin/pricing/{$id}", [
        'category' => 'WordPress', 'type' => 'portfolio', 'name' => 'WordPress Landing Page', 'slug' => 'wordpress-landing-page',
        'description' => 'A single conversion-focused page.', 'price' => 9500, 'order' => 5, 'visible' => true, 'featured' => true,
    ])->assertOk()->assertJsonPath('item.price', 9500)->assertJsonPath('item.featured', true);

    $this->patchJson("/admin/pricing/{$id}/toggle", ['visible' => false])->assertOk()->assertJsonPath('item.visible', false);
    $this->get('/pricing')->assertDontSee('WordPress Landing Page');

    $this->deleteJson("/admin/pricing/{$id}")->assertOk();
    expect(PricingPlan::find($id))->toBeNull();
});

it('validates package input', function () {
    $this->postJson('/admin/pricing', ['category' => 'Shopify', 'type' => 'blog', 'price' => '12.5', 'name' => ''])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['category', 'type', 'name', 'description', 'price', 'order']);

    $this->postJson('/admin/pricing', [
        'category' => 'Laravel', 'type' => 'portfolio', 'name' => 'Laravel Portfolio Website', 'description' => 'Duplicate', 'price' => 1, 'order' => 1,
    ])->assertUnprocessable()->assertJsonValidationErrors('slug');
});

it('saves SEO fields on blog posts', function () {
    $post = Post::query()->where('slug', 'laravel-best-practices')->firstOrFail();

    $this->putJson("/admin/blog/{$post->id}", [
        'title' => $post->title, 'slug' => $post->slug, 'kind' => $post->kind, 'excerpt' => $post->excerpt, 'status' => 'published',
        'body' => $post->body, 'image' => $post->image,
        'metaTitle' => 'Custom SEO title', 'metaDescription' => 'Custom description for search.', 'metaKeywords' => 'laravel, clean code',
    ])->assertOk()->assertJsonPath('item.metaTitle', 'Custom SEO title');

    $this->get('/blog/laravel-best-practices')
        ->assertSee('<title>Custom SEO title | Faisal Alam</title>', false)
        ->assertSee('<meta name="description" content="Custom description for search.">', false)
        ->assertSee('<meta name="keywords" content="laravel, clean code">', false);
});
