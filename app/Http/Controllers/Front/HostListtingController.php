<?php

namespace App\Http\Controllers\Front;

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
class HostListtingController extends Controller
{
    protected ListingRepository $repository;

    public function __construct(ListingRepository $repository){
        $this->repository = $repository;

    }

  


    public function create(): View
    {
        $municipalities = json_decode(file_get_contents(resource_path('data/nepal_municipalities.json')), true);
        return view('pages.host_listings_create', [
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
        return view('pages.host_listings_create', [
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






}
