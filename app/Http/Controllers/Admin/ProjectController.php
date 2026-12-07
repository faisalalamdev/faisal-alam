<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProjectRequest;
use App\Models\Project;
use App\Services\MediaUploader;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function __construct(private readonly MediaUploader $uploader)
    {
    }

    /**
     * Projects table.
     */
    public function index(): View
    {
        return view('admin.modules.projects.project_list', [
            'adminData' => ['projects' => $this->all()],
        ]);
    }

    /**
     * Add project form.
     */
    public function create(): View
    {
        return view('admin.modules.projects.project_add', [
            'adminData' => ['projects' => $this->categoriesOnly(), 'item' => null],
        ]);
    }

    /**
     * Edit project form.
     */
    public function edit(Project $project): View
    {
        return view('admin.modules.projects.project_edit', [
            'project' => $project,
            'adminData' => ['projects' => $this->categoriesOnly(), 'item' => $project->toAdminArray()],
        ]);
    }

    /**
     * Save a new project.
     */
    public function store(ProjectRequest $request): JsonResponse
    {
        $data = $request->projectData();
        $data['image'] = $this->uploader->image($request->input('image'), null, 'projects');

        $project = Project::query()->create($data);

        return response()->json(['message' => 'Project created', 'item' => $project->toAdminArray()], 201);
    }

    /**
     * Update an existing project.
     */
    public function update(ProjectRequest $request, Project $project): JsonResponse
    {
        $data = $request->projectData();
        $data['image'] = $this->uploader->image($request->input('image'), $project->image, 'projects');

        $project->update($data);

        return response()->json(['message' => 'Project updated', 'item' => $project->fresh()->toAdminArray()]);
    }

    /**
     * Toggle the "featured" or "visible" switch from the table.
     */
    public function toggle(Request $request, Project $project): JsonResponse
    {
        $data = $request->validate([
            'featured' => ['required_without:visible', 'boolean'],
            'visible' => ['required_without:featured', 'boolean'],
        ]);

        $project->update($data);

        $message = array_key_exists('visible', $data)
            ? ($project->isVisible() ? 'Project is now visible on the website' : 'Project hidden from the website')
            : ($project->featured ? 'Marked as featured' : 'Removed from featured');

        return response()->json(['message' => $message, 'item' => $project->toAdminArray()]);
    }

    /**
     * Delete a project and its uploaded screenshot.
     */
    public function destroy(Project $project): JsonResponse
    {
        $this->uploader->delete($project->image);
        $project->delete();

        return response()->json(['message' => 'Project deleted']);
    }

    /**
     * Delete several projects at once.
     */
    public function bulkDestroy(Request $request): JsonResponse
    {
        $data = $request->validate(['ids' => ['required', 'array', 'min:1'], 'ids.*' => ['integer']]);

        $projects = Project::query()->whereIn('id', $data['ids'])->get();
        $projects->each(function (Project $project) {
            $this->uploader->delete($project->image);
            $project->delete();
        });

        return response()->json(['message' => $projects->count().' project(s) deleted']);
    }

    /**
     * @return \Illuminate\Support\Collection<int, array<string, mixed>>
     */
    private function all()
    {
        return Project::query()->ordered()->get()->map->toAdminArray();
    }

    /**
     * Only what the form needs for the category suggestions.
     *
     * @return \Illuminate\Support\Collection<int, array<string, mixed>>
     */
    private function categoriesOnly()
    {
        return Project::query()->select(['id', 'slug', 'category'])->get()
            ->map(fn (Project $project) => ['id' => $project->id, 'slug' => $project->slug, 'category' => $project->category]);
    }
}
