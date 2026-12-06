<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Setting;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     * ✅ GLOBAL RESORT BRANDING SHARE: Awtomatikong nagba-bago ang Resort Name at Logo sa buong website!
     */
    public function boot(): void
    {
        try {
            View::composer('*', function ($view) {
                $resortName = Setting::get('resort_name', 'Otirasor Beach and Resort');
                $resortLogo = Setting::get('resort_logo');
                $resortLogoUrl = $resortLogo ? asset('storage/' . $resortLogo) : asset('images/otirasor-logo.png');

                $view->with('resortName', $resortName);
                $view->with('resortLogoUrl', $resortLogoUrl);
            });
        } catch (\Throwable $e) {
            // Safe fallback kapag bago pa ang database
        }
    }
}