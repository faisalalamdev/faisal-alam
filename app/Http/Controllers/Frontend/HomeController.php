<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Experience;
use App\Models\Post;
use App\Models\PricingPlan;
use App\Models\Project;
use App\Models\Service;
use App\Models\Skill;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $featured = Project::query()->visible()->where('featured', true)->ordered()->take(6)->get();

        if ($featured->isEmpty()) {
            $featured = Project::query()->visible()->ordered()->take(4)->get();
        }

        return view('frontend.index', [
            'featuredProjects' => $featured,
            'projectCount' => Project::query()->visible()->count(),
            'services' => Service::query()->visible()->get(),
        ]);
    }

    public function about(): View
    {
        return view('frontend.pages.01_about', [
            'skills' => Skill::query()->orderByDesc('level')->orderBy('id')->get(),
            'degree' => Experience::query()->where('type', 'Education')->ordered()->first(),
        ]);
    }

    public function services(): View
    {
        return view('frontend.pages.02_services', [
            'services' => Service::query()->visible()->get(),
        ]);
    }

    public function pricing(): View
    {
        $plans = PricingPlan::query()->visible()->get();

        return view('frontend.pages.07_pricing', [
            'plansByCategory' => $plans->groupBy('category')->sortBy(function ($group, string $category) {
                $position = array_search($category, PricingPlan::CATEGORIES, true);

                return $position === false ? PHP_INT_MAX : $position;
            }),
            'plans' => $plans,
        ]);
    }

    public function projects(): View
    {
        $projects = Project::query()->visible()->ordered()->get();

        return view('frontend.pages.03_projects', [
            'projects' => $projects,
            'categories' => $projects->countBy('category')->sortKeys(),
        ]);
    }

    public function projectDetails(string $slug): View
    {
        $projects = Project::query()->visible()->ordered()->get(['id', 'slug', 'title']);
        $index = $projects->search(fn ($p) => $p->slug === $slug);

        abort_if($index === false, 404);

        $count = $projects->count();

        return view('frontend.details.project_details', [
            'project' => Project::query()->findOrFail($projects[$index]->id),
            'previousProject' => $projects[($index - 1 + $count) % $count],
            'nextProject' => $projects[($index + 1) % $count],
        ]);
    }

    public function experience(): View
    {
        $items = Experience::query()->ordered()->get()->groupBy('type');

        return view('frontend.pages.04_experience', [
            'jobs' => $items->get('Job', collect()),
            'education' => $items->get('Education', collect()),
            'training' => $items->get('Training', collect()),
        ]);
    }

    public function blog(): View
    {
        return view('frontend.pages.05_blog', [
            'posts' => Post::query()->published()->latestFirst()->get(),
        ]);
    }

    public function blogDetails(string $slug): View
    {
        $post = Post::query()->published()->where('slug', $slug)->firstOrFail();

        return view('frontend.details.blog_details', [
            'post' => $post,
            'otherPosts' => Post::query()->published()->whereKeyNot($post->id)->latestFirst()->take(2)->get(),
        ]);
    }

    public function contact(Request $request): View
    {
        $plan = $request->filled('plan')
            ? PricingPlan::query()->visible()->where('slug', (string) $request->query('plan'))->first()
            : null;

        return view('frontend.pages.06_contact', [
            'selectedPlan' => $plan,
            'budgetOptions' => PricingPlan::budgetOptions(),
        ]);
    }
}
