
<?php

use Illuminate\Support\Facades\Route;

// Website Controllers
use App\Http\Controllers\Website\HomeController;
use App\Http\Controllers\Website\BookingController as WebsiteBookingController;
use App\Http\Controllers\Website\AvailabilityController as WebsiteAvailabilityController;

// Admin Controllers
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\VillaProfileController;
use App\Http\Controllers\Admin\RoomTypeController;
use App\Http\Controllers\Admin\RoomImageController;
use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\ReservationController;
use App\Http\Controllers\Admin\AvailabilityController;
use App\Http\Controllers\Admin\GuestController;
use App\Http\Controllers\Admin\PaymentController;


/*
|--------------------------------------------------------------------------
| PUBLIC WEBSITE
|--------------------------------------------------------------------------
*/

// Home
Route::get('/', [HomeController::class, 'index'])
    ->name('home');

// About Us
Route::get('/about', [HomeController::class, 'about'])
    ->name('website.about');

// Accommodation
Route::get('/accommodation', [HomeController::class, 'accommodation'])
    ->name('website.accommodation');

// Gallery
Route::get('/gallery', [HomeController::class, 'gallery'])
    ->name('website.gallery');

// Contact
Route::get('/contact', [HomeController::class, 'contact'])
    ->name('website.contact');


/*
|--------------------------------------------------------------------------
| ROOM AVAILABILITY
|--------------------------------------------------------------------------
*/

Route::get('/availability', [
    WebsiteAvailabilityController::class,
    'index'
])->name('website.availability');

Route::get('/availability/{room}/calendar', [
    WebsiteAvailabilityController::class,
    'calendar'
])->middleware('throttle:60,1')
  ->name('website.availability.calendar');


/*
|--------------------------------------------------------------------------
| ONLINE BOOKING
|--------------------------------------------------------------------------
*/

Route::get('/booking/confirmation', [
    WebsiteBookingController::class,
    'confirmation'
])->name('website.booking.confirmation');

Route::get('/booking/{room}', [
    WebsiteBookingController::class,
    'create'
])->name('website.booking.create');

Route::post('/booking', [
    WebsiteBookingController::class,
    'store'
])->middleware('throttle:5,1')
  ->name('website.booking.store');


/*
|--------------------------------------------------------------------------
| ADMINISTRATOR
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Admin Authentication
    |--------------------------------------------------------------------------
    */

    Route::middleware('guest')->group(function () {

        Route::get('/login', [
            AuthController::class,
            'showLogin'
        ])->name('login');

        Route::post('/login', [
            AuthController::class,
            'login'
        ])->middleware('throttle:5,1')
          ->name('login.submit');

    });


    /*
    |--------------------------------------------------------------------------
    | Protected Admin Pages
    |--------------------------------------------------------------------------
    */

    Route::middleware('auth')->group(function () {

        // Dashboard
        Route::get('/dashboard', [
            DashboardController::class,
            'index'
        ])->name('dashboard');

        // Logout
        Route::post('/logout', [
            AuthController::class,
            'logout'
        ])->name('logout');


        // Villa Profile
        Route::get('/villa-profile', [
            VillaProfileController::class,
            'index'
        ])->name('villa-profile.index');

        Route::put('/villa-profile', [
            VillaProfileController::class,
            'update'
        ])->name('villa-profile.update');

        Route::patch(
            '/villa-profile/photos/{villaImage}/primary',
            [VillaProfileController::class, 'setPrimaryPhoto']
        )->name('villa-profile.photos.primary');

        Route::delete(
            '/villa-profile/photos/{villaImage}',
            [VillaProfileController::class, 'destroyPhoto']
        )->name('villa-profile.photos.destroy');


        // Room Types
        Route::resource('room-types', RoomTypeController::class)
            ->except(['show'])
            ->parameters([
                'room-types' => 'roomType'
            ]);


        // Room Images
        Route::patch(
            '/room-types/{roomType}/images/{roomImage}/primary',
            [RoomImageController::class, 'setPrimary']
        )->name('room-types.images.primary');

        Route::delete(
            '/room-types/{roomType}/images/{roomImage}',
            [RoomImageController::class, 'destroy']
        )->name('room-types.images.destroy');


        // Rooms Management
        Route::resource('rooms', RoomController::class)
            ->except(['show']);


        // Facilities Management
        Route::resource('facilities', FacilityController::class)
            ->except(['show']);


        // Reservation Management
        Route::resource('reservations', ReservationController::class)
            ->except(['destroy']);

        Route::patch(
            '/reservations/{reservation}/status',
            [ReservationController::class, 'updateStatus']
        )->name('reservations.status');

        Route::get(
            '/notifications/reservations',
            [ReservationController::class, 'pollNotifications']
        )->name('notifications.reservations.poll');

        Route::post(
            '/notifications/reservations/read-all',
            [ReservationController::class, 'markAllNotificationsRead']
        )->name('notifications.reservations.read-all');


        // Room Availability
        Route::get('/availability', [
            AvailabilityController::class,
            'index'
        ])->name('availability.index');


        // Guest Management
        Route::resource('guests', GuestController::class)
            ->only(['index', 'show', 'edit', 'update']);


        // Payment Management
        Route::resource('payments', PaymentController::class)
            ->only(['index', 'show', 'edit', 'update']);

    });

});


/*
|--------------------------------------------------------------------------
| DEFAULT LOGIN REDIRECT
|--------------------------------------------------------------------------
*/

Route::get('/login', function () {

    return redirect()->route('admin.login');

})->name('login');
