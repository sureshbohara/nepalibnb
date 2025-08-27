<?php
namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use App\Models\Booking;
use App\Models\Favorite;
use App\Models\Review;
use Illuminate\Support\Facades\Auth;

class HostDashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:host');
    }

   public function hostDashboard(){
    $user = Auth::user();
    $listings = $user->listings()->with('category')->get();
    $listingsIds = $listings->pluck('id');
    
    $bookings = Booking::whereIn('listing_id', $listingsIds)
                       ->with(['listing', 'user']) 
                       ->orderByDesc('created_at')
                       ->get();

    $getUser = $bookings->pluck('user')->unique('id');
    
    $reviews = Review::whereIn('listing_id', $listingsIds)
                     ->with('listing')
                     ->orderByDesc('created_at')
                     ->get();

    $favoritedListings = Listing::where('user_id', $user->id)
                                ->whereHas('favoritedByUsers', function ($query) use ($user) {
                                    $query->where('user_id', '!=', $user->id);
                                })
                                ->with(['favoritedByUsers' => function ($query) use ($user) {
                                    $query->where('user_id', '!=', $user->id);
                                }])
                                ->get();

    return view('layouts.host_dashboard', compact('listings', 'bookings', 'favoritedListings', 'reviews','getUser'));
}



}