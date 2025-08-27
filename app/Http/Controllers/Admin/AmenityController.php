<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AmenityRequest;
use App\Models\Amenity;
use App\Repositories\AmenityRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class AmenityController extends Controller
{
    protected $repository;

    public function __construct(AmenityRepository $repository)
    {
        $this->repository = $repository;
        $this->middleware('auth:admin');
        $this->middleware('can:read-amenities')->only('index');
        $this->middleware('can:create-amenities')->only(['create', 'store']);
        $this->middleware('can:update-amenities')->only(['edit', 'update', 'amenitiesStatus', 'updateOrderLevel']);
        $this->middleware('can:delete-amenities')->only('destroy');
    }

    public function index(Request $request): View
    {
        $data['amenities'] = $this->repository->all();
        return view('admin.amenities.index', $data);
    }

    public function create(): View
    {
        return view('admin.amenities.form');
    }

    public function store(AmenityRequest $request): JsonResponse
    {
        try {
            $amenity = $this->repository->store($request);
            return response()->json([
                'status' => 201,
                'message' => __('Amenity created successfully'),
                'data' => $amenity,
            ], 201);
        } catch (\Exception $e) {
            Log::error('Failed to create amenity', ['error' => $e->getMessage()]);
            return response()->json([
                'status' => 500,
                'message' => __('Failed to create amenity'),
            ], 500);
        }
    }

    public function edit(int $id): View
    {
        try {
            $amenity = $this->repository->find($id);
            return view('admin.amenities.form', compact('amenity'));
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->route('admin.amenities.index')->with('error', __('Amenity not found'));
        }
    }

    public function update(AmenityRequest $request, Amenity $amenity): JsonResponse
    {
        try {
            $amenity = $this->repository->update($amenity, $request);
            return response()->json([
                'status' => 200,
                'message' => __('Amenity updated successfully'),
                'data' => $amenity,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to update amenity', ['error' => $e->getMessage(), 'amenity_id' => $amenity->id]);
            return response()->json([
                'status' => 500,
                'message' => __('Failed to update amenity'),
            ], 500);
        }
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            $amenity = $this->repository->find($id);
            $this->repository->delete($amenity);
            return redirect()->route('admin.amenities.index')->with('success', __('Amenity deleted successfully'));
        } catch (\Exception $e) {
            Log::error('Failed to delete amenity', ['error' => $e->getMessage(), 'amenity_id' => $id]);
            return redirect()->route('admin.amenities.index')->with('error', __('Failed to delete amenity'));
        }
    }

    public function amenitiesStatus(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'status_id' => 'required|integer|exists:amenities,id',
            ]);
            $amenity = $this->repository->find($validated['status_id']);
            $newStatus = $amenity->toggleStatus();
            return response()->json([
                'status' => 200,
                'message' => __('Amenity status updated successfully'),
                'new_status' => $newStatus,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to update amenity status', ['error' => $e->getMessage(), 'amenity_id' => $request->status_id]);
            return response()->json([
                'status' => 500,
                'message' => __('Failed to update amenity status'),
            ], 500);
        }
    }

    public function updateOrderLevel(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'id' => 'required|integer|exists:brands,id',
                'order_level' => 'nullable|integer|min:0',
            ]);
            $amenity = $this->repository->find($validated['id']);
            $amenity->order_level = $validated['order_level'] ?? $amenity->order_level;
            $amenity->save();
            return response()->json([
                'status' => 200,
                'message' => __('Amenity order level updated successfully'),
                'order_level' => $amenity->order_level,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to update amenity order level', [
                'error' => $e->getMessage(),
                'amenity_id' => $request->id
            ]);
            return response()->json([
                'status' => 500,
                'message' => __('Failed to update amenity order level'),
            ], 500);
        }
    }
}
?>