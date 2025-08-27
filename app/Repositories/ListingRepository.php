<?php

namespace App\Repositories;

use App\Http\Requests\ListingRequest;
use App\Models\Listing;
use App\Services\ImageUploadService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class ListingRepository
{
    protected ImageUploadService $imageUploadService;

    public function __construct(ImageUploadService $imageUploadService)
    {
        $this->imageUploadService = $imageUploadService;
    }

    public function all(){
        return Listing::getRecords();
    }

    public function find($id)
    {
        return Listing::with(['user', 'category', 'amenities'])->findOrFail($id);
    }

    public function store(ListingRequest $request): Listing
    {
        return DB::transaction(function () use ($request) {
            $data = $request->validated();
            $data['user_id'] = $data['user_id'] ?? auth()->id();

            // Handle main image
            $data['image'] = $request->hasFile('image')
                ? $this->imageUploadService->uploadImage($request->file('image'))
                : null;


 

            // Handle gallery images
            $data['gallery'] = $request->hasFile('gallery')
                ? collect($request->file('gallery'))->map(fn($file) => $this->imageUploadService->uploadImage($file))->toArray()
                : null;

            // JSON fields
            $data['house_rules'] = isset($data['house_rules']) ? json_encode(array_filter($data['house_rules'])) : null;


            $data['accommodate'] = !empty($data['accommodate']) && is_array($data['accommodate'])
            ? array_values(array_filter($data['accommodate'], fn($spec) => !empty($spec['label']) && !empty($spec['value'])))
            : null;

             $this->setDefaultMetaFields($data);

            $listing = Listing::create($data);

            if (!empty($data['amenities_id'])) {
                $listing->amenities()->sync($data['amenities_id']);
            }

            return $listing;
        });
    }

    public function update(Listing $listing, ListingRequest $request): Listing
    {
        return DB::transaction(function () use ($listing, $request) {
            $data = $request->validated();

            // Update main image
            if ($request->hasFile('image')) {
                $data['image'] = $this->imageUploadService->updateImage($request->file('image'), $listing->image);
            }


            // Merge old + new gallery images
            if ($request->hasFile('gallery')) {
                $newImages = [];
                foreach ($request->file('gallery') as $image) {
                    $newImages[] = $this->imageUploadService->uploadImage($image);
                }
                $existingImages = $listing->gallery ?? [];
                $data['gallery'] = array_merge($existingImages, $newImages);
            }

            $data['house_rules'] = isset($data['house_rules']) ? json_encode(array_filter($data['house_rules'])) : null;


            $data['accommodate'] = !empty($data['accommodate']) && is_array($data['accommodate'])
            ? array_values(array_filter($data['accommodate'], fn($spec) => !empty($spec['label']) && !empty($spec['value'])))
            : null;
            
            $this->setDefaultMetaFields($data);
            $listing->update($data);

            if (isset($data['amenities_id'])) {
                $listing->amenities()->sync($data['amenities_id']);
            }

            return $listing;
        });
    }

    public function delete(Listing $listing): void
    {
        DB::transaction(function () use ($listing) {
            // Delete main image
            if ($listing->image) {
                $this->imageUploadService->deleteImage($listing->image);
            }

        
            
            foreach ($listing->gallery ?? [] as $image) {
                $this->imageUploadService->deleteImage($image);
            }

            $listing->amenities()->detach();
            $listing->availabilities()->delete();
            $listing->pricingRules()->delete();
            $listing->delete();
        });
    }



       public function deleteGallery(Request $request, int $productId): void
    {
        DB::transaction(function () use ($request, $productId) {
            $listing = Listing::findOrFail($productId);
            $imageName = $request->input('image');
            if (!in_array($imageName, $listing->gallery ?? [])) {
                throw new \Exception('Image not found in gallery.', 404);
            }
            $updatedGallery = array_values(array_filter($listing->gallery, fn($img) => $img !== $imageName));
            $this->imageUploadService->deleteImage($imageName);
            $listing->update(['gallery' => $updatedGallery]);
        });
    }


    private function setDefaultMetaFields(array &$data){
        $data['meta_title'] = $data['meta_title'] ?? $data['title'];
        $data['meta_description'] = $data['meta_description'] ?? $data['description'];
    }

}
