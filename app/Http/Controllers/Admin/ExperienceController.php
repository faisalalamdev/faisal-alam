<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ExperienceRequest;
use App\Models\Experience;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class ExperienceController extends Controller
{
    /**
     * Experience, education and training table with add/edit modal.
     */
    public function index(): View
    {
        return view('admin.modules.experience.experience_list', [
            'adminData' => ['experience' => Experience::query()->ordered()->get()->map->toAdminArray()],
        ]);
    }

    /**
     * Save a new entry.
     */
    public function store(ExperienceRequest $request): JsonResponse
    {
        $entry = Experience::query()->create($request->experienceData() + [
            'sort_order' => 0,
        ]);

        return response()->json(['message' => 'Entry added', 'item' => $entry->toAdminArray()], 201);
    }

    /**
     * Update an existing entry.
     */
    public function update(ExperienceRequest $request, Experience $experience): JsonResponse
    {
        $experience->update($request->experienceData());

        return response()->json(['message' => 'Entry updated', 'item' => $experience->toAdminArray()]);
    }

    /**
     * Delete an entry.
     */
    public function destroy(Experience $experience): JsonResponse
    {
        $experience->delete();

        return response()->json(['message' => 'Entry deleted']);
    }
}
