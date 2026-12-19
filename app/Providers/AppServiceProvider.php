<?php

namespace App\Providers;

use App\Support\ReservationNotificationStore;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;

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
        Paginator::defaultView('vendor.pagination.krish');

        View::composer('admin.layouts.app', function ($view) {
            $unreadHeaderReservations = ReservationNotificationStore::getUnreadReservations(8);
            $unreadReservationCount = ReservationNotificationStore::getUnreadCount();

            $view->with([
                'unreadReservationCount' => $unreadReservationCount,
                'unreadHeaderReservations' => $unreadHeaderReservations,
            ]);
        });
    }
}
