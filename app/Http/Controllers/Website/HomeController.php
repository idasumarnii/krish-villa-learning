<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\VillaProfile;
use App\Models\RoomType;
use App\Models\Facility;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | HOME PAGE
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        // Villa Profile
        $profile = VillaProfile::with('images')->first();

        // Villa Gallery & Hero
        $villaImages = $profile
            ? $profile->images()
                ->orderByDesc('is_primary')
                ->orderBy('id')
                ->get()
            : collect();

        $heroImages = $villaImages->take(5);

        // Room Types
        $roomTypes = RoomType::with([
            'images',
            'rooms' => function ($query) {
                $query->where('status', 'active');
            }
        ])
        ->whereHas('rooms', function ($query) {
            $query->where('status', 'active');
        })
        ->orderBy('id')
        ->get();

        // Active Facilities & Assigned Rooms
        $facilities = Facility::with([
            'rooms' => function ($query) {
                $query->where('status', 'active')
                    ->orderBy('room_name');
            }
        ])
        ->where('is_active', true)
        ->orderBy('id')
        ->get();

        return view('website.home', compact(
            'profile',
            'villaImages',
            'heroImages',
            'roomTypes',
            'facilities'
        ));
    }


    /*
    |--------------------------------------------------------------------------
    | ABOUT US PAGE
    |--------------------------------------------------------------------------
    */

    public function about()
    {
        $profile = VillaProfile::with([
            'images',
            'aboutImage'
        ])->first();

        $villaImages = $profile
            ? $profile->images()
                ->orderByDesc('is_primary')
                ->orderBy('id')
                ->get()
            : collect();

        // Main Villa Cover Image
        $heroImage = $villaImages->first();

        // Selected About Us Image
        $aboutImage = $profile?->aboutImage;

        return view('website.about', compact(
            'profile',
            'villaImages',
            'heroImage',
            'aboutImage'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | ACCOMMODATION PAGE
    |--------------------------------------------------------------------------
    */

public function accommodation(Request $request)
{
    // Process Room Availability Search
    if ($request->hasAny([
        'check_in',
        'check_out',
        'guests'
    ])) {
        return app(AvailabilityController::class)
            ->index($request);
    }

    // Villa Profile
    $profile = VillaProfile::first();

    // Get All Active Room Types
    $roomTypes = RoomType::with([
        'images' => function ($query) {
            $query->orderByDesc('is_primary')
                ->orderBy('id');
        },

        'rooms' => function ($query) {
            $query->where('status', 'active')
                ->orderBy('room_name');
        },

        'rooms.facilities' => function ($query) {
            $query->where('is_active', true)
                ->orderBy('name');
        }
    ])
    ->whereHas('rooms', function ($query) {
        $query->where('status', 'active');
    })
    ->orderBy('id')
    ->get();

    return view('website.accommodation', compact(
        'profile',
        'roomTypes'
    ));
}

    /*
    |--------------------------------------------------------------------------
    | GALLERY PAGE
    |--------------------------------------------------------------------------
    */

    public function gallery()
{
    // Room Type Images
    $roomTypes = RoomType::with([
        'images' => function ($query) {
            $query->orderByDesc('is_primary')
                ->orderBy('id');
        }
    ])
    ->whereHas('rooms', function ($query) {
        $query->where('status', 'active');
    })
    ->orderBy('id')
    ->get();

    // Facilities & Services Images
    $facilities = Facility::where('is_active', true)
        ->whereIn('category', ['property', 'service'])
        ->whereNotNull('image_path')
        ->orderByRaw("CASE WHEN category = 'property' THEN 0 ELSE 1 END")
        ->orderBy('id')
        ->get();

    return view('website.gallery', compact(
        'roomTypes',
        'facilities'
    ));
}

    /*
    |--------------------------------------------------------------------------
    | CONTACT PAGE
    |--------------------------------------------------------------------------
    */

  public function contact()
{
    $profile = VillaProfile::with('images')->first();

    $contactImage = $profile
        ? $profile->images()
            ->orderByDesc('is_primary')
            ->orderBy('id')
            ->first()
        : null;

    return view('website.contact', compact(
        'profile',
        'contactImage'
    ));
}
}
