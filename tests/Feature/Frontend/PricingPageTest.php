<?php

use App\Models\Message;
use App\Models\PricingPlan;

beforeEach(fn () => $this->seed());

it('shows all four packages with prices in taka', function () {
    $this->get('/pricing')->assertOk()
        ->assertSee('Laravel Portfolio Website')
        ->assertSee('Laravel E-commerce Website')
        ->assertSee('WordPress Portfolio Website')
        ->assertSee('WordPress E-commerce Website')
        ->assertSee('৳28,000')
        ->assertSee('৳65,000')
        ->assertSee('"priceCurrency":"BDT"', false);
});

it('never shows dollar prices on the public pages', function (string $uri) {
    $html = $this->get($uri)->assertOk()->getContent();
    $visibleText = preg_replace('/<(script|style)\b[^>]*>.*?<\/\1>/s', '', $html);

    expect($visibleText)->not->toMatch('/(?<![\w\\\\])\$\s?\d/')->not->toContain('USD');
})->with(['/', '/services', '/pricing', '/contact', '/blog']);

it('hides packages switched off in the admin panel', function () {
    PricingPlan::query()->where('slug', 'wordpress-portfolio-website')->update(['visible' => false]);

    $this->get('/pricing')->assertOk()->assertDontSee('WordPress Portfolio Website');
});

it('pre-fills the contact form from a chosen package', function () {
    $this->get('/contact?plan=laravel-ecommerce-website')->assertOk()
        ->assertSee('Laravel E-commerce Website (৳65,000 package)', false)
        ->assertSee('<option selected>৳30,000 – ৳75,000</option>', false);
});

it('only accepts the taka budget options', function () {
    $this->postJson('/contact', ['name' => 'Jane', 'email' => 'jane@example.com', 'budget' => '$5,000+', 'message' => 'I need a new website.'])
        ->assertUnprocessable()->assertJsonValidationErrors('budget');

    $this->postJson('/contact', ['name' => 'Jane', 'email' => 'jane@example.com', 'budget' => 'Under ৳15,000', 'message' => 'I need a new website.'])
        ->assertOk();

    expect(Message::query()->value('budget'))->toBe('Under ৳15,000');
});

it('lists the pricing page in the navigation and sitemap', function () {
    $this->get('/')->assertSee(route('pricing'), false);
    $this->get('/sitemap.xml')->assertSee(route('pricing'), false);
});

it('renders the WhatsApp launcher above the back to top button', function () {
    $html = $this->get('/')->assertOk()->getContent();

    expect($html)->toContain('data-wa-toggle')->toContain('data-back-to-top')->toContain('https://wa.me/8801624823163')
        ->and(strpos($html, 'data-wa-toggle'))->toBeLessThan(strpos($html, 'data-back-to-top'));
});

it('uses each article\'s SEO meta fields', function () {
    $this->get('/blog/laravel-13-new-features')->assertOk()
        ->assertSee('<title>Laravel 13 New Features: What&#039;s Worth Using | Faisal Alam</title>', false)
        ->assertSee('<meta name="keywords" content="laravel 13, laravel 13 features', false)
        ->assertSee('"keywords":"laravel 13, laravel 13 features', false);
});

it('publishes the Laravel and WordPress articles', function (string $slug) {
    $this->get("/blog/{$slug}")->assertOk()->assertSee('<meta name="description"', false);
})->with([
    'laravel-best-practices', 'laravel-performance-optimization', 'laravel-security-authentication',
    'scalable-laravel-applications', 'laravel-ecommerce-development-bangladesh', 'laravel-13-new-features',
    'wordpress-website-development-guide', 'wordpress-speed-optimization', 'wordpress-security-maintenance',
    'woocommerce-customization-guide', 'wordpress-seo-best-practices',
]);
