<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ActivityController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\AdminProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\FaqsController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\AmenityController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ListingController;
use App\Http\Controllers\Admin\HostUserController;
use App\Http\Controllers\Admin\GuestBookingController;

// Admin login routes
Route::get('/admin', [AuthController::class, 'showAdminLoginForm'])
    ->middleware(['authenticated-user', 'throttle:10,1'])
    ->name('admin.login');

Route::post('/admin', [AuthController::class, 'adminLoginSubmit'])
    ->name('admin.login.submit');

// Group all admin routes
Route::prefix('admin')->middleware(['auth:admin'])->name('admin.')->group(function () {

    Route::post('/logout', [AuthController::class, 'adminLogout'])->name('logout');
    Route::delete('/account/delete', [AuthController::class, 'deleteAccount'])->name('account.delete');

    Route::match(['get', 'post'], '/profile', [AdminProfileController::class, 'updateProfile'])->name('profile.update');
    Route::match(['get', 'post'], '/password', [AdminProfileController::class, 'changePassword'])->name('password.update');


    // Log Activity Route
    Route::post('/log-activity', [ActivityController::class, 'storeActivity']);
    Route::get('/activities', [ActivityController::class, 'index'])->name('users.activities');
    Route::post('activity/all/delete', [ActivityController::class,'activityAllDelete'])->name('activity.all.delete');


    Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');

    Route::resource('users', AdminController::class)->parameters(['users' => 'admin']);
    Route::post('status/users', [AdminController::class, 'adminStatus'])->name('status.users');

    Route::resource('permission', PermissionController::class);

    Route::resource('banner', BannerController::class);
    Route::post('banner/status', [BannerController::class, 'bannerStatus'])->name('banner.status');
    Route::post('banner/order-level', [BannerController::class, 'updateOrderLevel'])->name('banner.order-level');

    Route::resource('faqs', FaqsController::class);
    Route::post('faqs/status', [FaqsController::class, 'faqsStatus'])->name('faqs.status');
    Route::post('faqs/order-level', [FaqsController::class, 'updateOrderLevel'])->name('faqs.order-level');
    Route::post('faqs/type/update', [FaqsController::class, 'updateFaqsType'])->name('faqs.type');


    Route::resource('gallery', GalleryController::class);
    Route::post('gallery/status', [GalleryController::class, 'galleryStatus'])->name('gallery.status');
    Route::post('gallery/order-level', [GalleryController::class, 'updateOrderLevel'])->name('gallery.order-level');
    Route::post('gallery/type/update', [GalleryController::class, 'updateGalleryType'])->name('gallery.type');


    Route::resource('review', ReviewController::class);
    Route::post('review/status', [ReviewController::class, 'reviewStatus'])->name('review.status');
    Route::post('review/order-level', [ReviewController::class, 'updateOrderLevel'])->name('review.order-level');
    Route::post('review/type/update', [ReviewController::class, 'updateReviewType'])->name('review.type');


    Route::resource('page', PageController::class);
    Route::post('page/status', [PageController::class, 'pageStatus'])->name('page.status');
    Route::post('page/order-level', [PageController::class, 'updateOrderLevel'])->name('page.order-level');
    Route::post('page/type/update', [PageController::class, 'updatePageType'])->name('page.type');
    Route::post('page/update-slug', [PageController::class, 'updateSlugs'])->name('page.update-slugs');



    Route::resource('amenities', AmenityController::class);
    Route::post('amenities/status',  [AmenityController::class, 'amenitiesStatus'])->name('amenities.status');
    Route::post('amenities/order-level',  [AmenityController::class, 'updateOrderLevel'])->name('amenities.order-level');



    Route::resource('category', CategoryController::class);
    Route::post('category/status', [CategoryController::class, 'categoryStatus'])->name('category.status');
    Route::post('category/order-level', [CategoryController::class, 'updateOrderLevel'])->name('category.order-level');
    Route::post('category/type/update', [CategoryController::class, 'updateCategoryType'])->name('category.type');


   
   Route::resource('listing', ListingController::class);
   Route::post('listing/status', [ListingController::class, 'listingStatus'])->name('listing.status');
   Route::post('/listing/{listing}/delete-gallery', [ListingController::class, 'deleteGalleryImage'])
    ->name('listing.delete-gallery');
    Route::match(['get', 'post'], '/listing/{listing}/availabilities', [ListingController::class, 'availabilitiesListing'])
        ->name('listing.availabilities');
    Route::match(['get', 'post'], '/listing/{listing}/pricing-rules', [ListingController::class, 'pricingRulesListing'])
        ->name('listing.pricing-rules');




    Route::resource('host', HostUserController::class)->except(['show']);
    Route::post('host/status', [HostUserController::class, 'hostStatus'])->name('host.status');


    Route::resource('booking',GuestBookingController::class);
    Route::post('/booking/status', [GuestBookingController::class, 'updateStatus'])->name('booking.status-type');

        



    

});
