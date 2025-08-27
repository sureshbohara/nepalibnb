<?php

namespace App\Providers;

use App\Models\Admin;
use App\Models\Booking;
use App\Policies\PermissionPolicy;
use Carbon\Carbon;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
class AppServiceProvider extends ServiceProvider
{
    protected $policies = [
        Admin::class => PermissionPolicy::class,
    ];

    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();
        App::setLocale(Session::get('locale', config('app.locale')));
        $this->registerPolicies();


        $actions = [
            'user' => ['read', 'create', 'update', 'delete'],
            'role' => ['read', 'create', 'update', 'delete'],
            'permission' => ['read', 'create', 'update', 'delete'],
            'setting' => ['read', 'create', 'update', 'delete'],
            'host' => ['read', 'create', 'update', 'delete'],
            'banner' => ['read', 'create', 'update', 'delete'],
            'faqs' => ['read', 'create', 'update', 'delete'],
            'gallery' => ['read', 'create', 'update', 'delete'],
            'review' => ['read', 'create', 'update', 'delete'],
            'page' => ['read', 'create', 'update', 'delete'],
            'category' => ['read', 'create', 'update', 'delete'],
            'amenities' => ['read', 'create', 'update', 'delete'],
            'listing' => ['read', 'create', 'update', 'delete'],
            'booking' => ['read', 'create', 'update', 'delete'],
        ];

        foreach ($actions as $entity => $permissions) {
            foreach ($permissions as $permission) {
                Gate::define("{$permission}-{$entity}", function ($admin) use ($entity, $permission) {
                    return $admin->role && $admin->role->hasPermission("{$entity}.{$permission}");
                });
            }
        }


        View::composer(['layouts.main', 'layouts.*'], function ($view) {
            $todayBookings = collect();
            if (Auth::guard('admin')->check() && Auth::guard('admin')->user()->can('read-booking')) {
                $today = Carbon::today();
                $todayBookings = Booking::with(['user', 'listing'])
                    ->whereDate('created_at', $today)
                    ->orWhereDate('updated_at', $today)
                    ->take(5) 
                    ->get();
            }
            $view->with('todayBookings', $todayBookings);
        });
    }
}