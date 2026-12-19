<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Carbon\CarbonPeriod;

class AvailabilityController extends Controller
{
    public function index(Request $request)
    {
        // Validate selected month
        $request->validate([
            'month' => 'nullable|date_format:Y-m',
        ]);

        // Current date in Bali
        $today = Carbon::today('Asia/Makassar');

        // Selected calendar month
        $selectedMonth = $request->filled('month')
            ? Carbon::createFromFormat(
                '!Y-m',
                $request->month,
                'Asia/Makassar'
            )
            : $today->copy()->startOfMonth();

        $startOfMonth = $selectedMonth->copy()->startOfMonth();
        $endOfMonth = $selectedMonth->copy()->endOfMonth();

        $nextMonthStart = $startOfMonth->copy()->addMonth();

        // Calendar dates
        $dates = collect(
            CarbonPeriod::create(
                $startOfMonth->copy(),
                $endOfMonth->copy()->startOfDay()
            )
        );

        // Reservations that block room availability
        $blockingStatuses = [
            'confirmed',
            'checked_in',
        ];

        // Reservations displayed on the availability calendar
        $calendarStatuses = [
            'confirmed',
            'checked_in',
            'checked_out',
        ];

        // Get all room units
        $rooms = Room::with('roomType')
            ->orderBy('room_name')
            ->get();

        // Get reservations within selected month
        $reservations = Reservation::with([
                'guest',
                'room.roomType',
            ])
            ->whereIn('status', $calendarStatuses)
            ->where(
                'check_in',
                '<',
                $nextMonthStart->toDateString()
            )
            ->where(
                'check_out',
                '>',
                $startOfMonth->toDateString()
            )
            ->orderByRaw("CASE WHEN status IN ('confirmed', 'checked_in') THEN 0 ELSE 1 END")
            ->orderBy('check_in')
            ->get()
            ->groupBy('room_id');

        // Prepare calendar data
        $calendar = [];

        foreach ($rooms as $room) {

            $roomReservations = $reservations->get(
                $room->id,
                collect()
            );

            foreach ($dates as $date) {

    /** @var \Carbon\Carbon $date */
    $dateString = $date->toDateString();

                $reservation = $roomReservations->first(
                    function ($booking) use ($dateString) {

                        return
                            $booking->check_in->toDateString()
                                <= $dateString

                            &&

                            $booking->check_out->toDateString()
                                > $dateString;
                    }
                );

                if ($reservation) {

                    $calendar[$room->id][$dateString] = [
                        'status' => $reservation->status,
                        'reservation' => $reservation,
                    ];

                } elseif ($room->status !== 'active') {

                    $calendar[$room->id][$dateString] = [
                        'status' => $room->status,
                        'reservation' => null,
                    ];

                } else {

                    $calendar[$room->id][$dateString] = [
                        'status' => 'available',
                        'reservation' => null,
                    ];

                }
            }
        }

        // Dashboard statistics
        $totalRooms = $rooms->count();

        $activeRooms = $rooms->where('status', 'active');

        $bookedRoomIds = Reservation::whereIn(
                'status',
                $blockingStatuses
            )
            ->where(
                'check_in',
                '<=',
                $today->toDateString()
            )
            ->where(
                'check_out',
                '>',
                $today->toDateString()
            )
            ->distinct()
            ->pluck('room_id');

        $bookedToday = $activeRooms
            ->whereIn('id', $bookedRoomIds)
            ->count();

        $availableToday = $activeRooms->count() - $bookedToday;

        $unavailableRooms = $rooms
            ->where('status', '!=', 'active')
            ->count();

        // Calendar navigation
        $previousMonth = $selectedMonth
            ->copy()
            ->subMonthNoOverflow()
            ->format('Y-m');

        $nextMonth = $selectedMonth
            ->copy()
            ->addMonthNoOverflow()
            ->format('Y-m');

        return view('admin.availability.index', compact(
            'rooms',
            'dates',
            'calendar',
            'today',
            'selectedMonth',
            'previousMonth',
            'nextMonth',
            'totalRooms',
            'bookedToday',
            'availableToday',
            'unavailableRooms'
        ));
    }
}
