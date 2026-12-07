<?php

use App\Models\Admin;
use App\Models\Message;
use App\Models\Post;
use App\Models\Project;
use App\Models\Service;
use App\Models\Setting;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;

beforeEach(function () {
    $this->seed();
    $this->admin = Admin::query()->where('email', 'admin@admin.com')->firstOrFail();
});

afterEach(function () {
    foreach (['projects', 'blog', 'branding', 'avatars'] as $folder) {
        foreach (File::glob(public_path("uploads/{$folder}/*")) as $file) {
            if (filemtime($file) >= ADMIN_TEST_STARTED) {
                File::delete($file);
            }
        }
    }
});

if (! defined('ADMIN_TEST_STARTED')) {
    define('ADMIN_TEST_STARTED', time() - 1);
}

function tinyPng(): string
{
    return 'data:image/png;base64,'.base64_encode(base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII='));
}

it('redirects guests to the admin login', function () {
    $this->get('/admin/dashboard')->assertRedirect('/admin/login');
});

it('no longer exposes admin registration', function () {
    $this->get('/admin/register')->assertNotFound();
});

it('signs in with the seeded admin account', function () {
    $this->post('/admin/login', ['email' => 'admin@admin.com', 'password' => 'admin@123##'])
        ->assertRedirect('/admin/dashboard');

    $this->assertAuthenticatedAs($this->admin, 'admin');
});

it('renders every admin page', function (string $uri) {
    $this->actingAs($this->admin, 'admin')->get($uri)->assertOk();
})->with([
    '/admin/dashboard', '/admin/projects', '/admin/projects/create', '/admin/projects/1/edit',
    '/admin/blog', '/admin/blog/create', '/admin/blog/1/edit', '/admin/services', '/admin/services/create',
    '/admin/services/1/edit', '/admin/skills', '/admin/experience', '/admin/messages', '/admin/settings', '/admin/profile',
]);

it('creates, updates, toggles and deletes a project', function () {
    $this->actingAs($this->admin, 'admin');

    $id = $this->postJson('/admin/projects', [
        'title' => 'Shop Rebuild', 'category' => 'Laravel', 'url' => 'https://shop.test', 'summary' => 'Store',
        'featured' => true, 'image' => tinyPng(), 'stack' => ['PHP'], 'features' => ['Checkout'],
    ])->assertCreated()->assertJsonPath('item.slug', 'shop-rebuild')->json('item.id');

    expect(public_path(Project::find($id)->image))->toBeFile();

    $this->putJson("/admin/projects/{$id}", [
        'title' => 'Shop Rebuild', 'slug' => 'shop-rebuild', 'category' => 'WordPress', 'url' => 'https://shop.test',
        'summary' => 'Store', 'featured' => true, 'image' => Project::find($id)->image,
    ])->assertOk()->assertJsonPath('item.category', 'WordPress');

    $this->patchJson("/admin/projects/{$id}/toggle", ['featured' => false])->assertOk()->assertJsonPath('item.featured', false);
    $this->deleteJson("/admin/projects/{$id}")->assertOk();

    expect(Project::find($id))->toBeNull();
});

it('validates project input', function () {
    $this->actingAs($this->admin, 'admin')
        ->postJson('/admin/projects', ['title' => ''])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['title', 'category', 'url', 'summary']);
});

it('manages blog posts and hides drafts from the website', function () {
    $this->actingAs($this->admin, 'admin');

    $this->postJson('/admin/blog', [
        'title' => 'Draft notes', 'kind' => 'Guide', 'excerpt' => 'Soon', 'status' => 'draft',
        'body' => [['t' => 'p', 'c' => 'Hello']],
    ])->assertCreated();

    $this->get('/blog/draft-notes')->assertNotFound();

    Post::query()->where('slug', 'draft-notes')->update(['status' => 'published']);
    $this->get('/blog/draft-notes')->assertOk()->assertSee('Draft notes');
});

it('toggles service visibility on the website', function () {
    $service = Service::query()->firstOrFail();
    $this->actingAs($this->admin, 'admin')
        ->patchJson("/admin/services/{$service->id}/toggle", ['visible' => false])
        ->assertOk()->assertJsonPath('item.visible', false);

    $this->get('/services')->assertOk()->assertDontSee($service->title);
});

it('saves settings and shows them on the website', function () {
    $this->actingAs($this->admin, 'admin')
        ->putJson('/admin/settings/general', [
            'siteTitle' => 'Jane Doe — Developer', 'tagline' => 'Laravel Developer', 'email' => 'jane@example.com',
            'phone' => '+1 555 0100', 'whatsapp' => '15550100', 'location' => 'Berlin',
        ])->assertOk();

    $this->get('/contact')->assertOk()->assertSee('jane@example.com')->assertSee('Berlin');
});

it('turns maintenance mode on for visitors only', function () {
    Setting::putMany(['maintenance' => true]);

    $this->get('/')->assertStatus(503);
    $this->actingAs($this->admin, 'admin')->get('/')->assertOk();
});

it('updates the profile and rejects a wrong current password', function () {
    $this->actingAs($this->admin, 'admin');

    $this->putJson('/admin/profile', ['name' => 'Site Owner', 'email' => 'admin@admin.com'])->assertOk();
    $this->putJson('/admin/profile/password', ['current' => 'nope', 'newPass' => 'Another#Pass1', 'confirm' => 'Another#Pass1'])
        ->assertUnprocessable();
    $this->putJson('/admin/profile/password', ['current' => 'admin@123##', 'newPass' => 'Another#Pass1', 'confirm' => 'Another#Pass1'])
        ->assertOk();

    expect(Hash::check('Another#Pass1', $this->admin->fresh()->password))->toBeTrue();
});

it('marks messages as read and deletes them', function () {
    $message = Message::query()->create(['name' => 'A', 'email' => 'a@example.com', 'subject' => 'Hi', 'message' => 'Hello there!']);
    $this->actingAs($this->admin, 'admin');

    $this->patchJson("/admin/messages/{$message->id}", ['read' => true])->assertOk()->assertJsonPath('unread', 0);
    $this->deleteJson("/admin/messages/{$message->id}")->assertOk();

    expect(Message::count())->toBe(0);
});
