<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Front\HomeController;
use App\Http\Controllers\Front\UsersController;
use App\Http\Controllers\Front\HostDashboardController;
use App\Http\Controllers\Front\GuestDashboardController;
use App\Http\Controllers\Front\BookingController;
use App\Http\Controllers\Front\HostListtingController;
use App\Http\Controllers\Front\ChatController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Organized routes for public, guest, and authenticated users.
| Route names remain unchanged to maintain compatibility.
|
*/


// Public Routes (Accessible to all users)
Route::controller(HomeController::class)->group(function () {
    Route::get('/', 'index')->name('front.home');
    Route::get('/search', 'listingFilter')->name('search');
    Route::get('/rooms/{slug}', 'roomDetails')->name('room.details');
    Route::post('/newsletter/subscribe', 'subscribe')->name('newsletter.subscribe');
    Route::post('/guest/review', 'guestReview')->name('front.review');
    Route::get('/page/{slug}', 'cmsPage')->name('front.cms');
    Route::get('/about-us', 'aboutUs')->name('front.about-us');
    Route::get('/faqs', 'faqs')->name('front.faqs');
    Route::get('/host', 'hostInfo')->name('front.host');
});

// Booking Process (Public)
Route::get('/booking/process', [BookingController::class, 'bookingProcess'])->name('booking.process');

/*
|--------------------------------------------------------------------------
| Guest Routes (Unauthenticated Users)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->prefix('user')->group(function () {
    Route::controller(UsersController::class)->group(function () {
        Route::get('/login', 'userLogin')->name('front.login');
        Route::post('/login', 'login')->name('front.login.post');
        Route::get('/register', 'userRegister')->name('front.register');
        Route::post('/register', 'register')->name('front.register');
    });
});

/*
|--------------------------------------------------------------------------
| Authenticated & Verified User Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {



    Route::get('/chat/messages/{userId}', [ChatController::class, 'getMessages']);
    Route::post('/chat/send', [ChatController::class, 'sendMessage']);




    // Host Dashboard (Role: Host)
    Route::middleware('role:host')->group(function () {
        Route::get('/host/dashboard', [HostDashboardController::class, 'hostDashboard'])->name('host.dashboard');

        // Host Listing Resource Routes
        Route::prefix('host/listing')->controller(HostListtingController::class)->group(function () {
            Route::get('/', 'index')->name('host.listing.index');
            Route::get('/create', 'create')->name('host.listing.create');
            Route::post('/', 'store')->name('host.listing.store');
            Route::get('/{listing}/edit', 'edit')->name('host.listing.edit');
            Route::put('/{listing}', 'update')->name('host.listing.update');
            Route::get('/{listing}', 'show')->name('host.listing.show');
            Route::delete('/{listing}', 'destroy')->name('host.listing.destroy');
            Route::post('/{listing}/delete-gallery', 'deleteGalleryImage')->name('host.listing.delete-gallery');
        });
    });

    // Guest Dashboard (Role: Guest)
    Route::middleware('role:guest')->group(function () {
        Route::get('/guest/dashboard', [GuestDashboardController::class, 'guestDashboard'])->name('guest.dashboard');
        Route::post('/favorite/toggle/{listing}', [GuestDashboardController::class, 'toggleFavorite'])->name('favorite.toggle');
        Route::post('/booking', [BookingController::class, 'bookingGuest'])->name('bookings.store.guest');
    });

    // Guest to Host Conversion
    Route::post('/guest/become-host', [GuestDashboardController::class, 'becomeHost'])->name('guest.become.host');

    // User Profile Management
    Route::controller(UsersController::class)->prefix('profile')->group(function () {
        Route::post('/', 'updateProfile')->name('profile.update');
        Route::post('/change/password', 'updateProfilePassword')->name('profile.change.password');
    });
});

/*
|--------------------------------------------------------------------------
| Additional Route Files
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';
require __DIR__.'/admin.php';
require __DIR__.'/setting.php';