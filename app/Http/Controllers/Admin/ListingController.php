<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ListingRequest;
use App\Models\User;
use App\Models\Listing;
use App\Models\Category;
use App\Models\Amenity;
use App\Repositories\ListingRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Illuminate\Http\Request;
use App\Models\Availability;
use Illuminate\Support\Facades\Http;
class ListingController extends Controller
{
    protected ListingRepository $repository;

    public function __construct(ListingRepository $repository){
        $this->repository = $repository;
        $this->middleware('can:read-listing')->only('index');
        $this->middleware('can:create-listing')->only(['create', 'store']);
        $this->middleware('can:update-listing')->only(['edit', 'update', 'availabilityStatus', 'deleteGalleryImage']);
        $this->middleware('can:delete-listing')->only('destroy');
    }

    public function index(Request $request): View
    {
        $hosts = User::where('role', 'host')->pluck('name', 'id');
        return view('admin.listings.index', [
            'listings' => $this->repository->all(),
            'hosts' => $hosts,
        ]);
    }


    public function create(): View
    {
        $municipalities = json_decode(file_get_contents(resource_path('data/nepal_municipalities.json')), true);
        return view('admin.listings.create', [
            'categories' => Category::getCategories(),
            'amenities' => Amenity::all(),
            'municipalities' => $municipalities, 
        ]);
    }

    public function store(ListingRequest $request): JsonResponse
    {
        try {
            $listing = $this->repository->store($request);
            return response()->json([
                'message' => __('Listing created successfully'),
                'data' => $listing
            ], 201);
        } catch (\Exception $e) {
            Log::error('Failed to create listing', ['error' => $e->getMessage()]);
            return response()->json([
                'message' => __('Failed to create listing'),
                'error' => $e->getMessage()
            ], $e->getCode() ?: 500);
        }
    }

    public function edit(Listing $listing): View
    {
        $municipalities = json_decode(file_get_contents(resource_path('data/nepal_municipalities.json')), true);
        return view('admin.listings.create', [
            'listing' => $listing,
            'categories' => Category::getCategories(),
            'amenities' => Amenity::all(),
            'municipalities' => $municipalities,
        ]);
    }

     public function update(ListingRequest $request, Listing $listing): JsonResponse
    {
        try {
            $listing = $this->repository->update($listing, $request);
            return response()->json([
                'message' => __('Listing updated successfully'),
                'data' => $listing
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to update listing', ['error' => $e->getMessage()]);
            return response()->json([
                'message' => __('Failed to update listing'),
                'error' => $e->getMessage()
            ], $e->getCode() ?: 500);
        }
    }



    public function destroy(int $id)
    {
        try {
            $listing = $this->repository->find($id);
            $this->repository->delete($listing);
            return redirect()->back()->with('success', 'data deleted successfully.');
        } catch (\Exception $e) {
             Log::error("Failed to delete data: " . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to delete daat.');
        }
    }




    public function listingStatus(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'status_id' => 'required|integer|exists:listings,id',
            ]);
            $listing = $this->repository->find($validated['status_id']);
            $newStatus = $listing->toggleStatus();
            return response()->json([
                'status' => 200,
                'message' => __('Data status updated successfully'),
                'new_status' => $newStatus,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to update data status', ['error' => $e->getMessage(), 'listing_id' => $request->status_id]);
            return response()->json([
                'status' => 500,
                'message' => __('Failed to update data status'),
            ], 500);
        }
    }


   


public function deleteGalleryImage(Request $request, int $listingId): JsonResponse
    {
        try {
            $this->repository->deleteGallery($request, $listingId);
            return response()->json([
                'status' => 200,
                'message' => __('Image deleted successfully'),
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to delete gallery image', ['error' => $e->getMessage()]);
            return response()->json([
                'status' => 500,
                'message' => __('Failed to delete image'),
                'error' => $e->getMessage(),
            ]);
        }
    }


  public function availabilitiesListing(Request $request, Listing $listing){
    if ($request->isMethod('post')) {
        $data = $request->input('availabilities', []);
        $listing->availabilities()->delete();
        foreach ($data as $availability) {
            if (!empty($availability['date']) && !empty($availability['status'])) {
                $listing->availabilities()->create([
                    'date' => $availability['date'],
                    'status' => $availability['status'],
                ]);
            }
        }

         return response()->json([
                'message' => __('Availabilities saved successfully'),
            ], 201);

    }
    $availabilities = $listing->availabilities()->orderBy('date', 'asc')->get();
    return view('admin.listings.availabilities', compact('listing', 'availabilities'));
}


public function pricingRulesListing(Request $request, Listing $listing){
    if ($request->isMethod('post')) {
        $data = $request->input('pricing_rules', []);
        $listing->pricingRules()->delete();

        foreach ($data as $rule) {
            if (!empty($rule['price_per_night'])) {
                $listing->pricingRules()->create([
                    'start_date' => $rule['start_date'] ?? null,
                    'end_date' => $rule['end_date'] ?? null,
                    'price_per_night' => $rule['price_per_night'],
                ]);
            }
        }
        return response()->json([
            'message' => __('Pricing rules saved successfully'),
        ], 201);
    }
    $pricingRules = $listing->pricingRules()->orderBy('start_date', 'asc')->get();
    return view('admin.listings.pricing_rules', compact('listing', 'pricingRules'));
}



}
