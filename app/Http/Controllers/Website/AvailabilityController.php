<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Room;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Validation\ValidationException;

class AvailabilityController extends Controller
{
    public function index(Request $request)
    {
        // Bali Local Date
        $today = now('Asia/Makassar')->toDateString();

        // Validate Booking Search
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
                'max:2',
            ],
        ]);

        $checkIn = $validated['check_in'];
        $checkOut = $validated['check_out'];
        $guests = (int) $validated['guests'];

        // Calculate Length of Stay
        $nights = (int) Carbon::parse($checkIn)
            ->diffInDays(Carbon::parse($checkOut));

        // Validate Maximum Length of Stay
        if ($nights > 30) {
            throw ValidationException::withMessages([
                'check_out' => 'The maximum length of stay is 30 nights.',
    ]);
}

        // Reservation Statuses That Block Availability
        $blockingStatuses = [
            'confirmed',
            'checked_in',
        ];

        // Find Available Rooms
        $availableRooms = Room::with([
            'roomType.images',
            'facilities' => function ($query) {
                $query->where('is_active', true);
            },
        ])

        // Only Active Rooms
        ->where('status', 'active')

        // Check Room Capacity
        ->whereHas('roomType', function ($query) use ($guests) {

            $query->where('capacity', '>=', $guests);

        })

        // Exclude Overlapping Reservations
        ->whereDoesntHave('reservations', function ($query) use (
            $checkIn,
            $checkOut,
            $blockingStatuses
        ) {

            $query->whereIn('status', $blockingStatuses)
                ->where('check_in', '<', $checkOut)
                ->where('check_out', '>', $checkIn);

        })

        ->orderBy('room_name')
        ->get();

        return view('website.availability', compact(
            'availableRooms',
            'checkIn',
            'checkOut',
            'guests',
            'nights'
        ));
    }

        public function calendar(Request $request, Room $room)
    {
        // Only Active Rooms
        abort_unless($room->status === 'active', 404);

        // Validate Selected Month
        $validated = $request->validate([
            'month' => [
                'required',
                'date_format:Y-m',
            ],
        ]);

        // Selected Month
        $monthStart = Carbon::createFromFormat(
            '!Y-m',
            $validated['month'],
            'Asia/Makassar'
        )->startOfMonth();

        $monthEnd = $monthStart->copy()->addMonth();

        // Get Reservations
        $reservations = $room->reservations()
            ->whereIn('status', [
                'confirmed',
                'checked_in',
            ])
            ->where('check_in', '<', $monthEnd->toDateString())
            ->where('check_out', '>', $monthStart->toDateString())
            ->get(['check_in', 'check_out']);

        $unavailableDates = [];

        // Generate Unavailable Dates
        foreach ($reservations as $reservation) {

            $start = Carbon::parse(
                $reservation->check_in->toDateString(),
                'Asia/Makassar'
            )->startOfDay();

            $end = Carbon::parse(
                $reservation->check_out->toDateString(),
                'Asia/Makassar'
            )->startOfDay();

            if ($start->lt($monthStart)) {
                $start = $monthStart->copy();
            }

            if ($end->gt($monthEnd)) {
                $end = $monthEnd->copy();
            }

            while ($start->lt($end)) {

                $unavailableDates[] = $start->toDateString();

                $start->addDay();

            }
        }

        // Remove Duplicate Dates
        $unavailableDates = array_values(
            array_unique($unavailableDates)
        );

        sort($unavailableDates);

        return response()->json([
            'room_id' => $room->id,
            'room_name' => $room->room_name,
            'month' => $validated['month'],
            'today' => now('Asia/Makassar')->toDateString(),
            'unavailable_dates' => $unavailableDates,
        ]);
    }
}

