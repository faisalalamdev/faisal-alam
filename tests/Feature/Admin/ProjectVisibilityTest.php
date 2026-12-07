<?php

use App\Models\Admin;
use App\Models\Project;

beforeEach(function () {
    $this->seed();
    $this->admin = Admin::query()->where('email', 'admin@admin.com')->firstOrFail();
    $this->project = Project::query()->where('slug', 'euro-link')->firstOrFail();
});

it('keeps existing projects visible by default', function () {
    expect(Project::query()->where('visible', false)->count())->toBe(0)
        ->and($this->project->toAdminArray()['visible'])->toBeTrue();
});

it('hides and shows a project from the admin table', function () {
    $this->actingAs($this->admin, 'admin')
        ->patchJson("/admin/projects/{$this->project->id}/toggle", ['visible' => false])
        ->assertOk()->assertJsonPath('item.visible', false)->assertJsonPath('message', 'Project hidden from the website');

    expect($this->project->fresh()->isVisible())->toBeFalse();

    $this->actingAs($this->admin, 'admin')
        ->patchJson("/admin/projects/{$this->project->id}/toggle", ['visible' => true])
        ->assertOk()->assertJsonPath('item.visible', true);
});

it('still toggles featured on its own', function () {
    $this->actingAs($this->admin, 'admin')
        ->patchJson("/admin/projects/{$this->project->id}/toggle", ['featured' => false])
        ->assertOk()->assertJsonPath('item.featured', false)->assertJsonPath('item.visible', true);

    $this->actingAs($this->admin, 'admin')
        ->patchJson("/admin/projects/{$this->project->id}/toggle", [])
        ->assertUnprocessable();
});

it('saves visibility from the project form', function () {
    $payload = [
        'title' => 'Hidden Demo', 'category' => 'Laravel', 'url' => 'https://example.com',
        'summary' => 'A project kept out of the public portfolio.', 'visible' => false,
    ];

    $this->actingAs($this->admin, 'admin')->postJson('/admin/projects', $payload)
        ->assertCreated()->assertJsonPath('item.visible', false);

    $withoutFlag = array_diff_key(['title' => 'Default Demo'] + $payload, ['visible' => true]);

    $this->actingAs($this->admin, 'admin')->postJson('/admin/projects', $withoutFlag)
        ->assertCreated()->assertJsonPath('item.visible', true);

    $hidden = Project::query()->where('slug', 'hidden-demo')->firstOrFail();

    $this->actingAs($this->admin, 'admin')->putJson("/admin/projects/{$hidden->id}", ['visible' => true] + $payload)
        ->assertOk()->assertJsonPath('item.visible', true);
});

it('removes hidden projects from every public page', function () {
    $this->project->update(['visible' => false, 'featured' => true]);

    $this->get('/projects')->assertOk()->assertDontSee('href="'.$this->project->url.'"', false);
    $this->get('/projects/euro-link')->assertNotFound();
    $this->get('/')->assertOk()->assertDontSee('/projects/euro-link', false);
    $this->get('/sitemap.xml')->assertOk()->assertDontSee('/projects/euro-link', false);

    $neighbour = Project::query()->visible()->ordered()->firstOrFail();
    $this->get('/projects/'.$neighbour->slug)->assertOk()->assertDontSee('/projects/euro-link', false);

    $this->actingAs($this->admin, 'admin')->get('/admin/projects')->assertOk()->assertSee('euro-link');
});

it('shows the project again once it is visible', function () {
    $this->project->update(['visible' => false]);
    $this->project->update(['visible' => true]);

    $this->get('/projects')->assertOk()->assertSee('href="'.$this->project->url.'"', false);
    $this->get('/projects/euro-link')->assertOk();
});
