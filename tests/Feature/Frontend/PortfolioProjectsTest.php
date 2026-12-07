<?php

use App\Models\Project;
use Database\Seeders\Content\ProjectSeeder;

beforeEach(fn () => $this->seed());

it('lists all 25 Laravel projects with a link to each live site', function () {
    expect(Project::query()->where('category', 'Laravel')->count())->toBe(25);

    $response = $this->get('/projects')->assertOk();

    Project::query()->where('category', 'Laravel')->each(function (Project $project) use ($response) {
        $response->assertSee('href="'.$project->url.'"', false);
    });
});

it('shows a placeholder until a screenshot is uploaded', function () {
    $project = Project::query()->where('slug', 'nebstock')->firstOrFail();
    expect($project->image)->toBeNull();

    $this->get('/projects')->assertOk()->assertSee('Screenshot coming soon');
    $this->get('/projects/'.$project->slug)->assertOk()->assertSee('NE')->assertSee('Screenshot coming soon')->assertSee($project->url, false);
});

it('adds missing projects without overwriting edited ones', function () {
    Project::query()->where('slug', 'euro-link')->update(['summary' => 'Edited in the admin panel']);
    Project::query()->where('slug', 'ponnofly')->delete();

    (new ProjectSeeder)->insertMissing();

    expect(Project::query()->where('slug', 'euro-link')->value('summary'))->toBe('Edited in the admin panel')
        ->and(Project::query()->where('slug', 'ponnofly')->exists())->toBeTrue()
        ->and(Project::query()->ordered()->limit(2)->pluck('slug')->all())->toBe(['ponnofly', 'multiverse-of-jersey']);
});
