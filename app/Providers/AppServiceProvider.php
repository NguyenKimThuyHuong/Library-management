<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use App\Models\ThongBao;
use App\Models\DanhMuc;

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
        if (env('APP_ENV') === 'production') {
            URL::forceScheme('https');
        }

        // View Composer for notifications - Issue #1 fix
        // Share notifications to all user layout headers
        View::composer('user.layouts.*', function ($view) {
            $thongBaos = collect();
            $soThongBao = 0;

            if (Auth::check()) {
                $userId = Auth::id();
                // Cache per user for 60 seconds
                $thongBaos = Cache::remember("user.notifications.{$userId}", 60, function () use ($userId) {
                    return ThongBao::where('idNguoiDung', $userId)
                        ->with('sach')
                        ->latest()
                        ->take(5)
                        ->get();
                });
                $soThongBao = $thongBaos->where('trangThai', 'unread')->count();
            }

            $view->with('thongBaos', $thongBaos);
            $view->with('soThongBao', $soThongBao);
        });

        // Share categories globally for search forms - Issue #2 fix
        View::composer(['user.search-book-user', 'user.layouts.header-search-book-user'], function ($view) {
            $categories = Cache::remember('categories.all', 3600, function () {
                return DanhMuc::all();
            });
            $view->with('categories', $categories);
        });
    }
}
