<?php
namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserHostRequest;
use App\Models\User;
use App\Models\Listing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class GuestDashboardController extends Controller
{
    public function guestDashboard()
    {
        $user = Auth::user();
        $bookings = $user->bookings()->with('listing.user')->get();
        $favorites = $user->favoriteListings()->get();
        $getUser = $bookings->pluck('listing.user')->unique('id');
       return view('layouts.guest_dashboard', compact('bookings', 'favorites','getUser'));


    }

    public function toggleFavorite(Listing $listing)
    {
        $user = Auth::user();
        if ($user->favoriteListings()->where('listing_id', $listing->id)->exists()) {
            $user->favoriteListings()->detach($listing->id);
            $favorited = false;
            $message = 'Removed from favorites';
        } else {
            $user->favoriteListings()->attach($listing->id);
            $favorited = true;
            $message = 'Added to favorites';
        }
        return response()->json([
            'success' => true,
            'message' => $message,
            'favorited' => $favorited,
        ]);
    }

    public function becomeHost()
    {
        $user = auth()->user();
        if ($user->role === 'host') {
            return redirect()->back()->with('info', 'You are already a host.');
        }
        $user->role = 'host';
        $user->save();
        return redirect()->route('host.dashboard')->with('success', 'You are now a host! Start listing your property.');
    }
}