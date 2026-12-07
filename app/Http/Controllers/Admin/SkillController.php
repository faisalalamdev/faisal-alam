<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SkillRequest;
use App\Models\Skill;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class SkillController extends Controller
{
    /**
     * Skills table with add/edit modal.
     */
    public function index(): View
    {
        return view('admin.modules.skills.skill_list', [
            'adminData' => ['skills' => Skill::query()->orderByDesc('level')->orderBy('id')->get()->map->toAdminArray()],
        ]);
    }

    /**
     * Save a new skill.
     */
    public function store(SkillRequest $request): JsonResponse
    {
        $skill = Skill::query()->create($request->validated());

        return response()->json(['message' => 'Skill added', 'item' => $skill->toAdminArray()], 201);
    }

    /**
     * Update an existing skill.
     */
    public function update(SkillRequest $request, Skill $skill): JsonResponse
    {
        $skill->update($request->validated());

        return response()->json(['message' => 'Skill updated', 'item' => $skill->toAdminArray()]);
    }

    /**
     * Delete a skill.
     */
    public function destroy(Skill $skill): JsonResponse
    {
        $skill->delete();

        return response()->json(['message' => 'Skill deleted']);
    }
}
