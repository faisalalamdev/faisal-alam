<?php

use App\Models\Admin;
use App\Models\AnalyticsPageView;
use App\Models\AnalyticsVisit;

beforeEach(function () {
    $this->seed();
    $this->admin = Admin::query()->where('email', 'admin@admin.com')->firstOrFail();
});

const BROWSER_UA = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0 Safari/537.36';

it('has no forgot password link on the login page', function () {
    $this->get('/admin/login')->assertOk()->assertDontSee('Forgot password');
});

it('no longer has a cache section in site settings', function () {
    $this->actingAs($this->admin, 'admin')->get('/admin/settings')->assertOk()->assertDontSee('id="clearCache"', false);
    $this->actingAs($this->admin, 'admin')->postJson('/admin/settings/clear-cache')->assertStatus(405);
});

it('shows the clear cache page and clears every cache', function () {
    $this->actingAs($this->admin, 'admin')->get('/admin/cache')->assertOk()->assertSee('What will be cleared')->assertSee('7 caches');

    $response = $this->actingAs($this->admin, 'admin')->postJson('/admin/cache/clear')->assertOk();

    expect($response->json('results'))->toHaveCount(7)
        ->and(collect($response->json('results'))->every(fn ($r) => $r['ok']))->toBeTrue();
});

it('protects the clear cache and analytics pages', function () {
    $this->get('/admin/cache')->assertRedirect('/admin/login');
    $this->get('/admin/analytics')->assertRedirect('/admin/login');
    $this->postJson('/admin/cache/clear')->assertUnauthorized();
});

it('records visits and page views from real browsers', function () {
    $first = $this->withHeaders(['User-Agent' => BROWSER_UA, 'Referer' => 'https://www.google.com/', 'CF-IPCountry' => 'BD'])->get('/')->assertOk();

    // A browser sends its session and visitor cookies back on the next page.
    $session = $first->getCookie(config('session.cookie'), false)->getValue();
    $this->withHeaders(['User-Agent' => BROWSER_UA])
        ->withUnencryptedCookie(config('session.cookie'), $session)
        ->withUnencryptedCookie('fa_vid', $first->getCookie('fa_vid', false)->getValue())
        ->get('/about')->assertOk();

    $visit = AnalyticsVisit::query()->sole();

    expect($visit->page_views)->toBe(2)
        ->and($visit->browser)->toBe('Chrome')
        ->and($visit->os)->toBe('Windows 10')
        ->and($visit->device)->toBe('Desktop')
        ->and($visit->country)->toBe('BD')
        ->and($visit->referrer_host)->toBe('www.google.com')
        ->and(AnalyticsPageView::query()->pluck('path')->all())->toBe(['/', '/about']);
});

it('does not track bots, admins or missing pages', function () {
    $this->withHeaders(['User-Agent' => 'Googlebot/2.1 (+http://www.google.com/bot.html)'])->get('/')->assertOk();
    $this->withHeaders(['User-Agent' => BROWSER_UA])->get('/projects/missing')->assertNotFound();
    $this->actingAs($this->admin, 'admin')->withHeaders(['User-Agent' => BROWSER_UA])->get('/')->assertOk();

    expect(AnalyticsPageView::count())->toBe(0);
});

it('extends the visit when the page pings', function () {
    $cookie = $this->withHeaders(['User-Agent' => BROWSER_UA])->get('/')->assertOk()->getCookie('fa_vid', false);
    $this->travel(5)->minutes();
    $this->withUnencryptedCookie('fa_vid', $cookie->getValue())->post('/analytics/ping')->assertNoContent();

    $visit = AnalyticsVisit::query()->sole();
    expect((int) $visit->started_at->diffInSeconds($visit->last_seen_at))->toBeGreaterThanOrEqual(299);
});

it('shows the analytics dashboard with live numbers', function (string $query) {
    $this->withHeaders(['User-Agent' => BROWSER_UA, 'CF-IPCountry' => 'DE'])->get('/');
    $this->withHeaders(['User-Agent' => BROWSER_UA])->get('/blog');

    $this->actingAs($this->admin, 'admin')->get('/admin/analytics'.$query)
        ->assertOk()
        ->assertSee('Analytics Dashboard')
        ->assertSee('Traffic Overview')
        ->assertSee('/blog')
        ->assertSee('Germany');
})->with(['', '?range=today', '?range=7d&type=desktop', '?range=90d', '?range=12m', '?range=nonsense&type=nonsense']);

it('filters analytics by device', function () {
    $this->withHeaders(['User-Agent' => BROWSER_UA])->get('/contact');

    $this->actingAs($this->admin, 'admin')->get('/admin/analytics?type=mobile')
        ->assertOk()->assertDontSee('/contact');
});

it('opens the website in the light theme by default', function () {
    $this->get('/')->assertOk()->assertSee('"theme":"light"', false);
});
