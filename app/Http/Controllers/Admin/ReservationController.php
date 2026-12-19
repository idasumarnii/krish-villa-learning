<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\Room;
use App\Models\Guest;
use App\Support\ReservationNotificationStore;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

class ReservationController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');
        $roomId = $request->input('room_id');

        $reservations = Reservation::with([
            'guest',
            'room.roomType',
            'payment'
        ])
        ->when($search, function ($query) use ($search) {
            $query->where(function ($query) use ($search) {
                $query->where('booking_code', 'like', '%' . $search . '%')
                    ->orWhereHas('guest', function ($query) use ($search) {
                        $query->where('full_name', 'like', '%' . $search . '%')
                            ->orWhere('email', 'like', '%' . $search . '%');
                    });
            });
        })
        ->when($status, function ($query) use ($status) {
            $query->where('status', $status);
        })
        ->when($roomId, function ($query) use ($roomId) {
            $query->where('room_id', $roomId);
        })
        ->latest()
        ->paginate(10)
        ->withQueryString();

        $totalReservations = Reservation::count();

        $checkedOutReservations = Reservation::where(
            'status', 'checked_out'
        )->count();

        $confirmedReservations = Reservation::where(
            'status', 'confirmed'
        )->count();

        $checkedInReservations = Reservation::where(
            'status', 'checked_in'
        )->count();

        $rooms = Room::orderBy('room_name')->get();

        $unreadReservationIds = ReservationNotificationStore::getUnreadIds();
        $unreadReservations = ReservationNotificationStore::getUnreadReservations(5);

        return view('admin.reservations.index', compact(
            'reservations',
            'totalReservations',
            'checkedOutReservations',
            'confirmedReservations',
            'checkedInReservations',
            'rooms',
            'search',
            'status',
            'roomId',
            'unreadReservationIds',
            'unreadReservations'
        ));
    }

    public function create()
    {
        $rooms = Room::with('roomType')
            ->where('status', 'active')
            ->orderBy('room_name')
            ->get();

        return view('admin.reservations.create', compact('rooms'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateReservation($request);

        DB::transaction(function () use ($validated) {

            $room = Room::with('roomType')
                ->lockForUpdate()
                ->findOrFail($validated['room_id']);

            $this->checkRoomAvailability($room, $validated);

            $checkIn = Carbon::parse($validated['check_in']);
            $checkOut = Carbon::parse($validated['check_out']);

            $nights = (int) $checkIn->diffInDays($checkOut);

            $pricePerNight = $room->roomType->price;
            $totalPrice = round($pricePerNight * $nights, 2);

            $guest = Guest::create([
                'full_name' => $validated['full_name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'country' => $validated['country'] ?? null,
            ]);

            $reservation = Reservation::create([
                'booking_code' => $this->generateBookingCode(),
                'guest_id' => $guest->id,
                'room_id' => $room->id,
                'check_in' => $validated['check_in'],
                'check_out' => $validated['check_out'],
                'number_of_guests' => $validated['number_of_guests'],
                'price_per_night' => $pricePerNight,
                'total_price' => $totalPrice,
                'status' => $validated['status'],
                'special_request' => $validated['special_request'] ?? null,
            ]);

            $reservation->payment()->create([
                'payment_method' => $validated['payment_method'],
                'amount' => 0,
                'payment_status' => 'unpaid',
            ]);

        }, 3);

        return redirect()
            ->route('admin.reservations.index')
            ->with('success', 'Reservation added successfully.');
    }

    public function show(Reservation $reservation)
    {
        ReservationNotificationStore::markRead($reservation->id);

        $reservation->load([
            'guest',
            'room.roomType',
            'payment.transactions'
        ]);

        return view(
            'admin.reservations.show',
            compact('reservation')
        );
    }

    public function edit(Reservation $reservation)
    {
        ReservationNotificationStore::markRead($reservation->id);

        $reservation->load([
            'guest',
            'room.roomType',
            'payment'
        ]);

        $rooms = Room::with('roomType')
            ->where(function ($query) use ($reservation) {
                $query->where('status', 'active')
                    ->orWhere('id', $reservation->room_id);
            })
            ->orderBy('room_name')
            ->get();

        return view('admin.reservations.edit', compact(
            'reservation',
            'rooms'
        ));
    }

    public function update(
        Request $request,
        Reservation $reservation
    ) {
        $validated = $this->validateReservation($request);

        DB::transaction(function () use ($validated, $reservation) {

            $reservation = Reservation::whereKey($reservation->id)
                ->lockForUpdate()
                ->firstOrFail();

            $room = Room::with('roomType')
                ->lockForUpdate()
                ->findOrFail($validated['room_id']);

            $this->checkRoomAvailability(
                $room,
                $validated,
                $reservation->id
            );

            $checkIn = Carbon::parse($validated['check_in']);
            $checkOut = Carbon::parse($validated['check_out']);

            $nights = (int) $checkIn->diffInDays($checkOut);

            $pricePerNight = $reservation->room_id == $room->id
                ? $reservation->price_per_night
                : $room->roomType->price;

            $totalPrice = round($pricePerNight * $nights, 2);

            $payment = $reservation->payment()
                ->lockForUpdate()
                ->first();

            // Protect reservations with received payments

            $hasReceivedPayment = $payment && (
                (float) $payment->amount > 0 ||
                in_array($payment->payment_status, [
                    'partially_paid',
                    'paid'
                ])
            );

            if ($hasReceivedPayment) {

                // Prevent changes to the reservation total

                $oldTotal = (int) round(
                    (float) $reservation->total_price * 100
                );

                $newTotal = (int) round(
                    (float) $totalPrice * 100
                );

                if ($oldTotal !== $newTotal) {

                    throw ValidationException::withMessages([
                        'room_id' =>
                            'The total price cannot be changed because a payment has already been received.',
                    ]);

                }

                // Protect the original payment preference

                if (
                    $validated['payment_method']
                    !== $payment->payment_method
                ) {

                    throw ValidationException::withMessages([
                        'payment_method' =>
                            'The original payment method cannot be changed after a payment has been received.',
                    ]);

                }

                // Prevent cancellation before refund handling

                if (
                    $validated['status'] === 'cancelled' &&
                    $reservation->status !== 'cancelled'
                ) {

                    throw ValidationException::withMessages([
                        'status' =>
                            'This reservation cannot be cancelled because a payment has already been received. Refund handling is not available yet.',
                    ]);

                }

            }

            // Update guest information

            $reservation->guest()->update([
                'full_name' => $validated['full_name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'country' => $validated['country'] ?? null,
            ]);

            // Update reservation information

            $reservation->update([
                'room_id' => $room->id,
                'check_in' => $validated['check_in'],
                'check_out' => $validated['check_out'],
                'number_of_guests' => $validated['number_of_guests'],
                'price_per_night' => $pricePerNight,
                'total_price' => $totalPrice,
                'status' => $validated['status'],
                'special_request' => $validated['special_request'] ?? null,
            ]);

            // Update payment preference only before payment

            if ($payment) {

                if (!$hasReceivedPayment) {

                    $payment->update([
                        'payment_method' => $validated['payment_method'],
                    ]);

                }

            } else {

                $reservation->payment()->create([
                    'payment_method' => $validated['payment_method'],
                    'amount' => 0,
                    'payment_status' => 'unpaid',
                ]);

            }

        }, 3);

        return redirect()
            ->route('admin.reservations.index')
            ->with('success', 'Reservation updated successfully.');
    }

    public function updateStatus(Request $request, Reservation $reservation)
    {
        $validated = $request->validate([
            'status' => 'required|in:checked_in,checked_out',
        ]);

        $targetStatus = $validated['status'];

        DB::transaction(function () use ($reservation, $targetStatus) {
            $locked = Reservation::whereKey($reservation->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($targetStatus === 'checked_in' && $locked->status !== 'confirmed') {
                throw ValidationException::withMessages([
                    'status' => 'Only confirmed reservations can be marked as checked in.',
                ]);
            }

            if ($targetStatus === 'checked_out' && !in_array($locked->status, ['confirmed', 'checked_in'])) {
                throw ValidationException::withMessages([
                    'status' => 'Only confirmed or checked-in reservations can be marked as checked out.',
                ]);
            }

            $locked->update([
                'status' => $targetStatus,
            ]);
        });

        ReservationNotificationStore::markRead($reservation->id);

        $message = $targetStatus === 'checked_in'
            ? 'Guest marked as Checked In. Availability calendar updated.'
            : 'Guest marked as Checked Out. Availability calendar updated.';

        return back()->with('success', $message);
    }

    public function pollNotifications()
    {
        $count = ReservationNotificationStore::getUnreadCount();
        $items = ReservationNotificationStore::getUnreadReservations(8)
            ->map(function (Reservation $reservation) {
                return [
                    'id' => $reservation->id,
                    'booking_code' => $reservation->booking_code,
                    'guest_name' => $reservation->guest?->full_name ?? 'Guest',
                    'room_name' => $reservation->room?->room_name ?? '-',
                    'check_in' => $reservation->check_in?->format('d M Y'),
                    'check_out' => $reservation->check_out?->format('d M Y'),
                    'created_human' => $reservation->created_at?->diffForHumans(),
                    'url' => route('admin.reservations.show', $reservation),
                ];
            })
            ->values();

        return response()->json([
            'count' => $count,
            'items' => $items,
        ]);
    }

    public function markAllNotificationsRead(Request $request)
    {
        ReservationNotificationStore::markAllRead();

        if ($request->expectsJson()) {
            return response()->json(['ok' => true]);
        }

        return back()->with('success', 'All reservation notifications marked as read.');
    }

    private function validateReservation(Request $request): array
    {
        return $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:30',
            'country' => 'nullable|string|max:100',

            'room_id' => 'required|exists:rooms,id',

            'check_in' => 'required|date_format:Y-m-d',
            'check_out' => 'required|date_format:Y-m-d|after:check_in',

            'number_of_guests' => 'required|integer|min:1',

            'status' => 'required|in:confirmed,cancelled,checked_in,checked_out',

            'payment_method' => 'required|in:cash,bank_transfer',

            'special_request' => 'nullable|string|max:2000',
        ]);
    }

    private function checkRoomAvailability(
        Room $room,
        array $data,
        ?int $reservationId = null
    ): void {

        $blockingStatuses = [
            'confirmed',
            'checked_in'
        ];

        if (in_array($data['status'], $blockingStatuses)) {

            if ($room->status !== 'active') {

                throw ValidationException::withMessages([
                    'room_id' => 'This room is currently unavailable.',
                ]);

            }

        }

        if ($data['number_of_guests'] > $room->roomType->capacity) {

            throw ValidationException::withMessages([
                'number_of_guests' =>
                    'The number of guests exceeds room capacity.',
            ]);

        }

        if (!in_array($data['status'], $blockingStatuses)) {
            return;
        }

        $isBooked = Reservation::where('room_id', $room->id)
            ->whereIn('status', $blockingStatuses)
            ->where('check_in', '<', $data['check_out'])
            ->where('check_out', '>', $data['check_in'])
            ->when($reservationId, function ($query) use ($reservationId) {
                $query->where('id', '!=', $reservationId);
            })
            ->exists();

        if ($isBooked) {

            throw ValidationException::withMessages([
                'room_id' =>
                    'This room is already booked for the selected dates.',
            ]);

        }
    }

    private function generateBookingCode(): string
    {
        do {

            $code = 'KV-' . now()->format('Ymd')
                . '-' . Str::upper(Str::random(6));

        } while (
            Reservation::where('booking_code', $code)->exists()
        );

        return $code;
    }
}
