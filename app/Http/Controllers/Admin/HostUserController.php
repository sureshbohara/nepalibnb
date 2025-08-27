<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Requests\UserRequest;
use App\Services\ImageUploadService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class HostUserController extends Controller
{
    protected $imageUploadService;

    public function __construct(ImageUploadService $imageUploadService)
    {
        $this->imageUploadService = $imageUploadService;
    }

    public function index(): View
    {
        $host = User::where('role', 'host')->paginate(15);
        return view('admin.host.index', compact('host'));
    }

    public function create(): View
    {
        return view('admin.host.create');
    }

    public function store(UserRequest $request): JsonResponse
    {
        try {
            $validated = $request->validated();

            if ($request->hasFile('image')) {
                $validated['image'] = $this->imageUploadService->uploadImage($request->file('image'));
            }

            if (isset($validated['password'])) {
                $validated['password'] = Hash::make($validated['password']);
            }

            $validated['email_verified_at'] = now();

            $user = User::create($validated);

            return response()->json([
                'status' => 201,
                'message' => __('Data created successfully'),
                'data' => $user,
            ], 201);
        } catch (\Exception $e) {
            Log::error('Failed to create user', ['error' => $e->getMessage()]);
            return response()->json([
                'status' => 500,
                'message' => __('Failed to create data'),
            ], 500);
        }
    }

    public function edit(int $id): View
    {
        try {
            $host = User::where('role', 'host')->findOrFail($id);
            return view('admin.host.create', compact('host'));
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->route('admin.host.index')->with('error', __('Data not found'));
        }
    }

     public function update(UserRequest $request, int $id): JsonResponse
    {
        try {
            $user = User::where('role', 'host')->findOrFail($id);
            $validated = $request->validated();

            if ($request->hasFile('image')) {
                $validated['image'] = $this->imageUploadService->updateImage($request->file('image'), $user->image);
            }

            if (isset($validated['password']) && $validated['password']) {
                $validated['password'] = Hash::make($validated['password']);
            } else {
                unset($validated['password']);
            }


            $validated['email_verified_at'] = isset($validated['is_verified']) && $validated['is_verified'] ? now() : null;

            $user->update($validated);

            $user->refresh();

            return response()->json([
                'status' => 200,
                'message' => __('Data updated successfully'),
                'data' => $user,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to update user', ['error' => $e->getMessage()]);
            return response()->json([
                'status' => 500,
                'message' => __('Failed to update data'),
            ], 500);
        }
    }

    public function destroy($id){
        try {
            $host = User::findOrFail($id);
            $host->delete();
            return redirect()->back()->with('success', 'User deleted successfully.');
        } catch (\Exception $e) {
            Log::error("Failed to delete data: " . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to delete data.');
        }
    }

    public function hostStatus(Request $request){
        $request->validate([
            'status_id' => 'required|integer|exists:users,id',
            'status' => 'required|boolean',
        ]);

        $user = User::findOrFail($request->status_id);
        $user->status = $request->status;

        if ($user->save()) {
            return response()->json(['status' => 200, 'message' => 'Status updated successfully']);
        }

        return response()->json(['status' => 500, 'message' => 'Failed to update status'], 500);
    }
}