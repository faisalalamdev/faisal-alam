<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ServiceRequest;
use App\Models\Service;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServiceController extends Controller
{
    /**
     * Services table.
     */
    public function index(): View
    {
        return view('admin.modules.services.service_list', [
            'adminData' => ['services' => $this->all()],
        ]);
    }

    /**
     * Add service form.
     */
    public function create(): View
    {
        return view('admin.modules.services.service_add', [
            'adminData' => ['services' => $this->all(), 'item' => null],
        ]);
    }

    /**
     * Edit service form.
     */
    public function edit(Service $service): View
    {
        return view('admin.modules.services.service_edit', [
            'service' => $service,
            'adminData' => ['services' => $this->all(), 'item' => $service->toAdminArray()],
        ]);
    }

    /**
     * Save a new service.
     */
    public function store(ServiceRequest $request): JsonResponse
    {
        $service = Service::query()->create($request->serviceData());

        return response()->json(['message' => 'Service created', 'item' => $service->toAdminArray()], 201);
    }

    /**
     * Update an existing service.
     */
    public function update(ServiceRequest $request, Service $service): JsonResponse
    {
        $service->update($request->serviceData());

        return response()->json(['message' => 'Service updated', 'item' => $service->toAdminArray()]);
    }

    /**
     * Toggle the "visible" switch from the table.
     */
    public function toggle(Request $request, Service $service): JsonResponse
    {
        $data = $request->validate(['visible' => ['required', 'boolean']]);
        $service->update(['visible' => $data['visible']]);

        return response()->json(['message' => $service->visible ? 'Service is now visible' : 'Service hidden', 'item' => $service->toAdminArray()]);
    }

    /**
     * Delete a service.
     */
    public function destroy(Service $service): JsonResponse
    {
        $service->delete();

        return response()->json(['message' => 'Service deleted']);
    }

    /**
     * @return \Illuminate\Support\Collection<int, array<string, mixed>>
     */
    private function all()
    {
        return Service::query()->orderBy('sort_order')->orderBy('id')->get()->map->toAdminArray();
    }
}
