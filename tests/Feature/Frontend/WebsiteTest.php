<?php

use App\Models\Message;

beforeEach(fn () => $this->seed());

it('renders every public page from the database', function (string $uri) {
    $this->get($uri)->assertOk()->assertSee('<link rel="canonical"', false);
})->with(['/', '/about', '/services', '/projects', '/projects/hongkong-nextgen', '/experience', '/blog', '/blog/sslcommerz-laravel-payments', '/contact']);

it('returns 404 for unknown projects and posts', function () {
    $this->get('/projects/missing')->assertNotFound();
    $this->get('/blog/missing')->assertNotFound();
});

it('serves an xml sitemap', function () {
    $this->get('/sitemap.xml')->assertOk()
        ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
        ->assertSee(route('projects.show', 'hongkong-nextgen'), false);
});

it('saves contact form messages', function () {
    $this->postJson('/contact', [
        'name' => 'Jane', 'email' => 'jane@example.com', 'budget' => '৳75,000 – ৳1,50,000', 'message' => 'I need a new website.',
    ])->assertOk();

    expect(Message::query()->where('email', 'jane@example.com')->value('subject'))->toBe('Project inquiry');
});

it('validates the contact form', function () {
    $this->postJson('/contact', ['email' => 'nope'])->assertUnprocessable()->assertJsonValidationErrors(['name', 'email', 'message']);
});

it('silently drops honeypot submissions', function () {
    $this->postJson('/contact', ['name' => 'Bot', 'email' => 'b@example.com', 'message' => 'spam spam spam', 'website' => 'x'])->assertOk();

    expect(Message::count())->toBe(0);
});
