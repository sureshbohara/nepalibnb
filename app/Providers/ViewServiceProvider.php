<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Setting;

class ViewServiceProvider extends ServiceProvider
{
    
    public function boot(): void
    {
        View::composer('*', function ($view) {
            $setting = Setting::find(1); 
            $view->with('setting', $setting);
        });
    }

    public function register(): void
    {
        //
    }
}
