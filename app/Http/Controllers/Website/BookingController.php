<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\Facility;
use App\Models\Guest;
use App\Models\Reservation;
use App\Models\Payment;
use App\Support\ReservationNotificationStore;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

class BookingController extends Controller
{
    public function create(Request $request, Room $room)
    {
        // Validate Booking Dates

        $today = now('Asia/Makassar')->toDateString();

        $validated = $request->validate([

            'check_in' => [
                'required',
                'date_format:Y-m-d',
                'after_or_equal:' . $today,
            ],

            'check_out' => [
                'required',
                'date_format:Y-m-d',
                'after:check_in',
            ],

            'guests' => [
                'required',
                'integer',
                'min:1',
            ],

        ]);

        // Load Room Information

        $room->load([
            'roomType.images' => function ($query) {
                $query->orderByDesc('is_primary')
                    ->orderBy('id');
            },
            'facilities' => function ($query) {
                $query->where('is_active', true)
                    ->orderByRaw("CASE WHEN category = 'property' THEN 0 ELSE 1 END")
                    ->orderBy('id');
            },
        ]);

        $roomType = $room->roomType;

        // Selected Dates

        $checkIn = $validated['check_in'];

        $checkOut = $validated['check_out'];

        $guests = (int) $validated['guests'];

        // Calculate Length of Stay

        $nights = (int) Carbon::parse($checkIn)
            ->diffInDays(Carbon::parse($checkOut));

        // Check Room Status

        if ($room->status !== 'active') {

            return redirect()
                ->route('website.availability', $validated)
                ->with('error', 'This room is currently unavailable.');

        }

        // Check Room Capacity

        if ($guests > $roomType->capacity) {

            return redirect()
                ->route('website.availability', $validated)
                ->with('error', 'The number of guests exceeds room capacity.');

        }

        // Maximum Stay

        if ($nights > 30) {

            return redirect()
                ->route('home')
                ->with('error', 'Maximum stay is 30 nights.');

        }

        // Check Room Availability

        $isBooked = $room->reservations()

            ->whereIn('status', [
                'confirmed',
                'checked_in',
            ])

            ->where('check_in', '<', $checkOut)

            ->where('check_out', '>', $checkIn)

            ->exists();

        if ($isBooked) {

            return redirect()
                ->route('website.availability', $validated)
                ->with(
                    'error',
                    'This room is no longer available for your selected dates.'
                );

        }

        // Calculate Room Price

        $pricePerNight = $roomType->price;

        $totalPrice = $pricePerNight * $nights;

        // Get Room Images (Primary First, Max 5)

        $roomImages = $roomType->images
            ->filter(fn ($image) => !empty($image->image_path))
            ->sortBy([
                ['is_primary', 'desc'],
                ['id', 'asc'],
            ])
            ->take(5)
            ->values();

        $roomImage = $roomImages->first();

        // Get Included Facility Photos

        $roomFacilityPhotos = $room->facilities
            ->whereIn('category', ['property', 'amenity'])
            ->filter(fn ($facility) => !empty($facility->image_path));

        $generalPropertyFacilities = Facility::where('is_active', true)
            ->where('category', 'property')
            ->whereNotNull('image_path')
            ->where('image_path', '!=', '')
            ->whereDoesntHave('rooms')
            ->orderBy('id')
            ->get();

        $facilityPhotos = $roomFacilityPhotos
            ->concat($generalPropertyFacilities)
            ->unique('id')
            ->values();

        // Check Cash at Villa Eligibility (within 3 days before check-in)

        $todayDate = now('Asia/Makassar')->startOfDay();
        $checkInDate = Carbon::parse($checkIn, 'Asia/Makassar')->startOfDay();
        $daysUntilCheckIn = (int) $todayDate->diffInDays($checkInDate, false);
        $isCashEligible = $daysUntilCheckIn >= 0 && $daysUntilCheckIn <= 3;

        // Show Booking Form

        return view('website.booking.create', compact(

            'room',
            'roomType',
            'roomImage',
            'roomImages',
            'facilityPhotos',
            'checkIn',
            'checkOut',
            'guests',
            'nights',
            'pricePerNight',
            'totalPrice',
            'isCashEligible'

        ));
    }
    // =====================================
    // STORE RESERVATION
    // =====================================

    public function store(Request $request)
    {
        $today = now('Asia/Makassar')->toDateString();

        // Validate Guest and Booking Information

        $validated = $request->validate([

            'room_id' => 'required|exists:rooms,id',

            'full_name' => 'required|string|max:255',

            'email' => 'required|email|max:255',

            'phone' => 'required|string|max:30',

            'country' => 'nullable|string|max:100',

            'check_in' => [
                'required',
                'date_format:Y-m-d',
                'after_or_equal:' . $today,
            ],

            'check_out' => [
                'required',
                'date_format:Y-m-d',
                'after:check_in',
            ],

            'guests' => 'required|integer|min:1',

            'special_request' => 'nullable|string|max:2000',

            'payment_method' => 'required|in:cash,bank_transfer',

        ]);


        // Calculate Length of Stay

        $checkIn = $validated['check_in'];

        $checkOut = $validated['check_out'];

        $nights = (int) Carbon::parse($checkIn)
            ->diffInDays(Carbon::parse($checkOut));

        // Enforce Cash at Villa Eligibility (within 3 days before check-in)

        $todayDate = now('Asia/Makassar')->startOfDay();
        $checkInDate = Carbon::parse($checkIn, 'Asia/Makassar')->startOfDay();
        $daysUntilCheckIn = (int) $todayDate->diffInDays($checkInDate, false);

        if (
            $validated['payment_method'] === 'cash'
            && ($daysUntilCheckIn < 0 || $daysUntilCheckIn > 3)
        ) {
            throw ValidationException::withMessages([
                'payment_method' => 'Cash at Villa is only available for bookings made within 3 days before check-in. Please select Bank Transfer.',
            ]);
        }


        // Maximum Stay Validation

        if ($nights > 30) {

            throw ValidationException::withMessages([
                'check_out' => 'Maximum stay is 30 nights.',
            ]);

        }


        // Database Transaction

        $reservation = DB::transaction(function () use (
            $validated,
            $checkIn,
            $checkOut,
            $nights
        ) {

            // Lock Selected Room

            $room = Room::with('roomType')
                ->lockForUpdate()
                ->findOrFail($validated['room_id']);


            // Check Room Status

            if ($room->status !== 'active') {

                throw ValidationException::withMessages([
                    'room_id' => 'This room is currently unavailable.',
                ]);

            }


            // Check Guest Capacity

            if ($validated['guests'] > $room->roomType->capacity) {

                throw ValidationException::withMessages([
                    'guests' => 'The number of guests exceeds room capacity.',
                ]);

            }


            // Prevent Double Booking

            $isBooked = Reservation::where('room_id', $room->id)

                ->whereIn('status', [
                    'confirmed',
                    'checked_in',
                ])

                ->where('check_in', '<', $checkOut)

                ->where('check_out', '>', $checkIn)

                ->exists();


            if ($isBooked) {

                throw ValidationException::withMessages([
                    'room_id' => 'This room is no longer available for your selected dates. Please select another room or date.',
                ]);

            }


            // Calculate Price from Database

            $pricePerNight = $room->roomType->price;

            $totalPrice = $pricePerNight * $nights;


            // Generate Unique Booking Code

            do {

                $bookingCode = 'KV-'
                    . now('Asia/Makassar')->format('Ymd')
                    . '-'
                    . Str::upper(Str::random(6));

            } while (
                Reservation::where(
                    'booking_code',
                    $bookingCode
                )->exists()
            );


            // Save Guest Information

            $guest = Guest::create([

                'full_name' => $validated['full_name'],

                'email' => $validated['email'],

                'phone' => $validated['phone'],

                'country' => $validated['country'] ?? null,

            ]);


            // Save Reservation

            $reservation = Reservation::create([

                'booking_code' => $bookingCode,

                'guest_id' => $guest->id,

                'room_id' => $room->id,

                'check_in' => $checkIn,

                'check_out' => $checkOut,

                'number_of_guests' => $validated['guests'],

                'price_per_night' => $pricePerNight,

                'total_price' => $totalPrice,

                'status' => 'confirmed',

                'special_request' =>
                    $validated['special_request'] ?? null,

            ]);


            // Create Initial Payment Record

            Payment::create([

                'reservation_id' => $reservation->id,

                'payment_method' => $validated['payment_method'],

                'amount' => 0,

                'payment_status' => 'unpaid',

                'payment_date' => null,

                'notes' => null,

            ]);


            return $reservation;

        }, 3);


        // Save Reservation Notification & Session Reference

        ReservationNotificationStore::recordNew($reservation);

        $request->session()->put(
            'website_booking_id',
            $reservation->id
        );


       // Redirect to Booking Confirmation

return redirect()
    ->route('website.booking.confirmation');
    }
        // =====================================
    // BOOKING CONFIRMATION
    // =====================================

    public function confirmation(Request $request)
    {
        // Get Reservation ID from Session

        $reservationId = $request->session()
            ->get('website_booking_id');


        // Prevent Unauthorized Access

        if (!$reservationId) {

            return redirect()->route('home');

        }


        // Load Reservation Details

        $reservation = Reservation::with([

            'guest',
            'room.roomType.images',
            'payment',

        ])->find($reservationId);


        if (!$reservation) {

            $request->session()
                ->forget('website_booking_id');

            return redirect()->route('home');

        }


        // Room Information

        $room = $reservation->room;

        $roomType = $room->roomType;

        $roomImage = $roomType->images
            ->sortByDesc('is_primary')
            ->first();


        // Calculate Length of Stay

        $nights = (int) Carbon::parse(
            $reservation->check_in
        )->diffInDays(
            Carbon::parse($reservation->check_out)
        );


        // Villa Contact Information

        $profile = \App\Models\VillaProfile::first();


        // Show Confirmation Page

        return response()
            ->view('website.booking.confirmation', compact(

                'reservation',
                'room',
                'roomType',
                'roomImage',
                'nights',
                'profile'

            ))
            ->header('Cache-Control', 'no-store, private');

    }
}
