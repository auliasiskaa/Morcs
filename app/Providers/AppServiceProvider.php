<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use App\Models\Chat; // Pastikan model Chat sudah ada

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
        // Notifikasi hanya untuk view tertentu
        View::composer(['layouts.app', 'kerangka.master'], function ($view) {
            if (Auth::check()) {
                $notifications = Auth::user()->notifications()->whereNull('read_at')->get();
                $view->with('notifications', $notifications);
            }
        });

        // Jumlah chat unread untuk semua view
        View::composer('*', function ($view) {
            $chatUnread = 0;
            if (Auth::check()) {
                $chatUnread = Chat::where('to_id', Auth::id())
                    ->where('is_read', false)
                    ->count();
            }
            $view->with('chatUnread', $chatUnread);
        });

        View::composer('*', function ($view) {
        $user = Auth::user();
        $notifications = collect(); // default kosong

        if ($user) {
            $notifications = $user->notifications()->whereNull('read_at')->get();
        }

        $view->with('notifications', $notifications);
    });
    }
}
