<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Http\Request;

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
     */
    public function boot(): void
    {
        RateLimiter::for('orders_api', function (Request $request) {
    // السماح بـ 10 طلبات شراء فقط في الدقيقة لكل مستخدم
    // هذا يحمي الموارد من الاستهلاك المفرط (Capacity Control)
    return Limit::perMinute(3)->by($request->user()?->id ?: $request->ip());
        });
    }
}
