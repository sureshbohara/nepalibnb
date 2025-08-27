<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AnalyticsData;

use App\Models\User;
use App\Models\Listing;
use App\Models\Category;

class DashboardController extends Controller
{
    
    public function dashboard(Request $request){
        // Fetch analytics data
        $analyticsData = AnalyticsData::getRecords($request);

        // Fetch total counts
        $totalCustomer = User::getTotalCustomer();
        $totalHost = User::getTotalHost();
        $totalListing = Listing::getTotalListing();
        $totalCategory = Category::getTotalCategory();
        

        // Fetch last week's data
        $totalListingLastWeek = Listing::getTotalListingsLastWeek();
        $totalCustomerLastWeek = User::getTotalCustomersLastWeek();
        $totalCategoryLastWeek = Category::getTotalCategoryLastWeek();
        $totalHostLastWeek = User::getTotalHostLastWeek();

        // Fetch top 5 hosts based on number of listings
        $topHosts = User::where('role', 'host')
        ->withCount('listings')
        ->orderBy('listings_count', 'desc')
        ->orderBy('name', 'asc') 
        ->take(5)
        ->get(['id', 'name', 'email', 'is_verified', 'image']);


        $recentListings = Listing::with([
            'user' => function ($query) {
                $query->select('id', 'name');
            },
            'category' => function ($query) {
                $query->select('id', 'name');
            }
        ])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get(['id', 'user_id', 'category_id', 'title', 'created_at']);


        $topCategories = Category::withCount('listings')
            ->orderBy('listings_count', 'desc')
            ->take(5)
            ->get(['id', 'name']);
            
        return view('admin.dashboard', [
            'viewsCount' => $analyticsData['viewsCount'] ?? 0,
            'workSessions' => $analyticsData['workSessions'] ?? 0,
            'visitors' => $analyticsData['visitors'] ?? 0,
            'pageviews' => $analyticsData['pageviews'] ?? 0,
            'bounceRate' => $analyticsData['bounceRate'] ?? 0,
            'topBrowsers' => $analyticsData['topBrowsers'] ?? [],
            'mostVisitedPages' => $analyticsData['mostVisitedPages'] ?? [],
            'totalSessions' => $analyticsData['totalSessions'] ?? 0,
            'hourlyViews' => $analyticsData['hourlyViews'] ?? [],

            'totalCustomer' => $totalCustomer ?? 0,
            'totalHost' => $totalHost ?? 0,
            'totalListing' => $totalListing ?? 0,
            'totalCategory' => $totalCategory ?? 0,

            'totalListingLastWeek' => $totalListingLastWeek ?? 0,
            'totalCustomerLastWeek' => $totalCustomerLastWeek ?? 0,
            'totalCategoryLastWeek' => $totalCategoryLastWeek ?? 0,
            'totalHostLastWeek' => $totalHostLastWeek ?? 0,
            'topHosts' => $topHosts,
            'recentListings' => $recentListings,
            'topCategories' => $topCategories,

        ]);
    }
}
