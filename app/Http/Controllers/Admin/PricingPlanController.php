<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PricingPlanRequest;
use App\Models\PricingPlan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class PricingPlanController extends Controller
{
    /**
     * Pricing packages table.
     */
    public function index(): View
    {
        return view('admin.modules.pricing.pricing_list', [
            'adminData' => ['plans' => $this->all()],
        ]);
    }

    /**
     * Add package form.
     */
    public function create(): View
    {
        return view('admin.modules.pricing.pricing_add', [
            'adminData' => ['plans' => $this->all(), 'item' => null, 'planOptions' => $this->options()],
        ]);
    }

    /**
     * Edit package form.
     */
    public function edit(PricingPlan $plan): View
    {
        return view('admin.modules.pricing.pricing_edit', [
            'plan' => $plan,
            'adminData' => ['plans' => $this->all(), 'item' => $plan->toAdminArray(), 'planOptions' => $this->options()],
        ]);
    }

    /**
     * Save a new package.
     */
    public function store(PricingPlanRequest $request): JsonResponse
    {
        $plan = PricingPlan::query()->create($request->planData());

        return response()->json(['message' => 'Package created', 'item' => $plan->toAdminArray()], 201);
    }

    /**
     * Update an existing package.
     */
    public function update(PricingPlanRequest $request, PricingPlan $plan): JsonResponse
    {
        $plan->update($request->planData());

        return response()->json(['message' => 'Package updated', 'item' => $plan->toAdminArray()]);
    }

    /**
     * Toggle the "visible" switch from the table.
     */
    public function toggle(Request $request, PricingPlan $plan): JsonResponse
    {
        $data = $request->validate(['visible' => ['required', 'boolean']]);
        $plan->update(['visible' => $data['visible']]);

        return response()->json(['message' => $plan->visible ? 'Package is now visible' : 'Package hidden', 'item' => $plan->toAdminArray()]);
    }

    /**
     * Delete a package.
     */
    public function destroy(PricingPlan $plan): JsonResponse
    {
        $plan->delete();

        return response()->json(['message' => 'Package deleted']);
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    private function all(): Collection
    {
        return PricingPlan::query()->ordered()->get()->map->toAdminArray();
    }

    /**
     * Choices for the category and type selects.
     *
     * @return array{categories: list<string>, types: array<string, string>}
     */
    private function options(): array
    {
        return ['categories' => PricingPlan::CATEGORIES, 'types' => PricingPlan::TYPES];
    }
}
