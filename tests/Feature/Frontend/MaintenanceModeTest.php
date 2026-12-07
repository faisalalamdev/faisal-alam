<?php

use App\Models\Admin;
use App\Models\Setting;

beforeEach(function () {
    $this->seed();
    $this->admin = Admin::query()->where('email', 'admin@admin.com')->firstOrFail();
});

function switchMaintenance(object $test, bool $on, string $eta = ''): void
{
    $test->actingAs($test->admin, 'admin')
        ->putJson('/admin/settings/system', ['defaultTheme' => 'light', 'maintenance' => $on, 'maintenanceEta' => $eta])
        ->assertOk()->assertJsonPath('settings.maintenance', $on);

    auth('admin')->logout();
    app('auth')->forgetGuards();
}

it('serves the site normally while maintenance mode is off', function () {
    $this->get('/')->assertOk()->assertDontSee('Maintenance mode is on');
});

it('shows the maintenance page on every public page once switched on in the admin panel', function () {
    switchMaintenance($this, true);

    expect(Setting::query()->where('key', 'maintenance')->value('value'))->toBe('1');

    foreach (['/', '/about', '/services', '/projects', '/projects/euro-link', '/blog', '/experience', '/contact'] as $path) {
        $this->get($path)->assertStatus(503)->assertSee('Under Maintenance')
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow')
            ->assertHeader('Cache-Control', 'must-revalidate, no-cache, no-store, private');
    }

    $this->postJson('/contact', ['name' => 'A', 'email' => 'a@example.com', 'message' => 'Hello there'])->assertStatus(503);
});

it('keeps the setting after the cache is cleared, like after a restart', function () {
    switchMaintenance($this, true);
    Setting::flush();
    cache()->flush();

    $this->get('/')->assertStatus(503);
});

it('lets the admin use the admin panel and browse the live site with a notice', function () {
    switchMaintenance($this, true);

    $this->actingAs($this->admin, 'admin')->get('/admin/dashboard')->assertOk()->assertSee('Maintenance mode ON');
    $this->actingAs($this->admin, 'admin')->get('/admin/settings')->assertOk();
    $this->actingAs($this->admin, 'admin')->get('/')->assertOk()->assertSee('Maintenance mode is on.');
    $this->actingAs($this->admin, 'admin')->get('/?maintenance-preview=1')->assertStatus(503)->assertSee('Admin preview.');
});

it('sends a Retry-After header and a countdown when a return time is set', function () {
    $eta = now()->addHours(2)->toIso8601ZuluString();
    switchMaintenance($this, true, $eta);

    $response = $this->get('/')->assertStatus(503)->assertSee('data-eta="', false)->assertSee('data-maint-poll', false);
    expect((int) $response->headers->get('Retry-After'))->toBeGreaterThan(7000);
});

it('returns to normal immediately when switched off', function () {
    switchMaintenance($this, true);
    $this->get('/')->assertStatus(503);

    switchMaintenance($this, false);
    $this->get('/')->assertOk();
    $this->get('/projects')->assertOk();
    $this->actingAs($this->admin, 'admin')->get('/admin/dashboard')->assertOk()->assertDontSee('Maintenance mode ON');
});

it('can be checked and switched from the command line', function () {
    $this->artisan('site:maintenance', ['state' => 'on'])->expectsOutputToContain('Maintenance mode: ON')->assertSuccessful();
    $this->get('/')->assertStatus(503);

    $this->artisan('site:maintenance')->expectsOutputToContain("Stored in database: '1'")->assertSuccessful();

    $this->artisan('site:maintenance', ['state' => 'off'])->expectsOutputToContain('Maintenance mode: OFF')->assertSuccessful();
    $this->get('/')->assertOk();
});
