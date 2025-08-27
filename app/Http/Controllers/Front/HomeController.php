<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Listing;
use App\Models\Availability;
use App\Models\Review;
use Carbon\Carbon;
use Illuminate\Support\Str;
use App\Models\NewsletterSubscription;
use Illuminate\Support\Facades\Validator;
use App\Http\Requests\ReviewRequest;
use App\Models\Page;
use App\Models\Faqs;
class HomeController extends Controller
{
    public function index(){
        $category = Category::find(1);
        if (! $category) {
            abort(404, 'Category not found');
        }
        // Get subcategories of category ID 1
        $subcategories = $category->children()
            ->select('id', 'name', 'slug', 'image')
            ->active()
            ->ordered()
            ->get();
            
       $ktmListing = Listing::select('id', 'title', 'slug', 'image', 'new_price', 'minimum_nights', 'category_id')
       ->whereIn('city', ['kathmandu', 'lalitpur', 'bhaktapur'])
       ->withCount('reviews')
      ->withAvg('reviews', 'rating')
      ->active()
      ->get();

     $pokharaListing = Listing::select('id', 'title', 'slug', 'image', 'new_price', 'minimum_nights', 'category_id')
      ->where('city', 'pokhara')
      ->withCount('reviews')
      ->withAvg('reviews', 'rating')
      ->active()
      ->get();


        $municipalities = json_decode(file_get_contents(resource_path('data/nepal_municipalities.json')), true);
        return view('pages.home', compact('subcategories', 'ktmListing', 'pokharaListing','municipalities'));
    }


public function listingFilter(Request $request){
    $request->validate([
        'category_slug' => 'nullable|string',
        'city'          => 'nullable|string',
        'listing_type'  => 'nullable|string|in:entire_home,private_room,shared_room',
        'check_in'      => 'nullable|date',
        'check_out'     => 'nullable|date|after_or_equal:check_in',
    ]);

    $query = Listing::query()->where('status', true);
    $category = null;

    if ($request->filled('category_slug')) {
        $category = Category::where('slug', $request->category_slug)->first();
        if (!$category) {
            return redirect()->route('search')->with('error', 'Category not found.');
        }
        if (is_null($category->parent_id)) {
            $childIds = $category->children()->pluck('id')->toArray();
            $ids = array_merge([$category->id], $childIds);
            $query->whereIn('category_id', $ids);
        } else {
            $query->where('category_id', $category->id);
        }
    }

    if ($request->filled('city')) {
        $query->where('city', $request->city);
    }


    if ($request->filled('listing_type')) {
        $query->where('listing_type', $request->listing_type);
    }


    if ($request->filled('check_in')) {
        $checkIn = Carbon::parse($request->check_in)->format('Y-m-d');
        $query->whereHas('availabilities', function ($q) use ($checkIn) {
            $q->where('date', '>=', $checkIn)
              ->where('status', 'available');
        });
    }

    if ($request->filled('check_out')) {
        $checkOut = Carbon::parse($request->check_out)->format('Y-m-d');
        $query->whereHas('availabilities', function ($q) use ($checkOut) {
            $q->where('date', '<=', $checkOut)
              ->where('status', 'available');
        });
    }

    $listings = $query->orderByDesc('id')->paginate(15);
    $listingsCount = $listings->total();
    $categories = Category::with('children')->active()->ordered()->get();


  // Map Locations
    $mapLocationSidebar = $listings->isNotEmpty()
        ? $listings->map(function ($listing) {
            return [
                'id' => $listing->id,
                'name' => $listing->title,
                'lat' => $listing->latitude,
                'lng' => $listing->longitude,
            ];
        })
        : collect([]);
    return view('pages.listings', compact('listings', 'categories', 'category', 'listingsCount','mapLocationSidebar'));
}




public function roomDetails(Request $request, $slug){
    $listing = Listing::with(['category', 'availabilities', 'amenities'])->where('slug', $slug)->firstOrFail();
    // Increment views count
    $listing->increment('views');
    // SEO meta info
    $metaTitle = "{$listing->title} | Nepali BNB";
    $metaDescription = Str::limit($listing->description ?? 'Experience this wonderful place!', 150);
    $metaKeywords = implode(', ', [$listing->title, $listing->city, 'Nepali BNB']);
    $category = $listing->category;
    $city = ucfirst($listing->city);
    $calendarEvents = $listing->availabilities->map(function ($availability) {
        $status = $availability->status ?? 'available'; 
        return [
            'title' => match($status) {
                'available' => 'Available',
                'booked' => 'Booked',
                default => 'Blocked',
            },
            'start' => $availability->date,
            'color' => match($status) {
                'available' => '#28a745',
                'booked' => '#dc3545',
                default => '#6c757d',
            },
        ];
    });
    $reviews = $listing->reviews()->where('status', 1)->latest()->get();
    $mapLocation = [
        'id' => $listing->id,
        'name' => $listing->title,
        'lat' => $listing->latitude,
        'lng' => $listing->longitude,
    ];

    return view('pages.room_details', compact(
        'listing',
        'metaTitle',
        'metaDescription',
        'metaKeywords',
        'city',
        'category',
        'calendarEvents',
        'reviews',
        'mapLocation'
    ));
}




public function subscribe(Request $request){
    $validator = Validator::make($request->all(), [
        'email' => 'required|email|unique:newsletter_subscriptions,email',
    ]);
    if ($validator->fails()) {
        return response()->json([
            'errors' => $validator->errors(),
        ], 422);
    }
    NewsletterSubscription::create([
        'email' => $request->email,
    ]);
    return response()->json([
        'message' => 'Thank you for subscribing to our newsletter!',
    ]);
}





public function guestReview(ReviewRequest $request){
    $data = $request->validated();
    Review::create($data);
    return response()->json([
        'message' => 'Thank you for your review!',
    ]);
}



public function cmsPage($slug){
    $page = Page::where('slug', $slug)
                ->where('status', true)
                ->firstOrFail();
    return view('pages.cms_page', [
        'page' => $page,
        'metaTitle' => $page->name ?? 'Page',
        'metaDescription' => $page->meta_description ?? '',
        'metaKeywords' => $page->meta_keywords ?? '',
    ]);
}




  public function aboutUs(){
    return view('pages.about_us');
 }



  public function faqs(){
    $faqs = Faqs::active()->ordered()->get();
    return view('pages.faqs',compact('faqs'));
 }


  public function hostInfo(){
    return view('pages.host_info');
 }





}


