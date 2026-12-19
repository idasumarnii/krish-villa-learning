<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\Guest;
use App\Models\Reservation;
use App\Models\Payment;

class DashboardController extends Controller
{
    public function index()
    {
        // Property Statistics

        $totalRooms = Room::count();

        $totalGuests = Guest::count();

        $totalReservations = Reservation::count();

        $confirmedReservations = Reservation::where(
            'status', 'confirmed'
        )->count();

        // Active Reservation Payments

        $activePayments = Payment::whereHas(
            'reservation',
            function ($query) {
                $query->where('status', '!=', 'cancelled');
            }
        );

        // Paid Reservations

        $paidPayments = (clone $activePayments)
            ->where('payment_status', 'paid')
            ->count();

        // Partially Paid Reservations

        $partiallyPaidPayments = (clone $activePayments)
            ->where('payment_status', 'partially_paid')
            ->count();

        // Unpaid Reservations

        $unpaidPayments = (clone $activePayments)
            ->where('payment_status', 'unpaid')
            ->count();

        // Total Amount Received

        $totalReceived = Payment::sum('amount');

        // Outstanding Balance

        $outstandingBalance = Reservation::query()
            ->leftJoin(
                'payments',
                'reservations.id',
                '=',
                'payments.reservation_id'
            )
            ->where('reservations.status', '!=', 'cancelled')
            ->selectRaw(
                'COALESCE(SUM(GREATEST(
                    reservations.total_price -
                    COALESCE(payments.amount, 0),
                    0
                )), 0) AS outstanding_balance'
            )
            ->value('outstanding_balance');

        return view('admin.dashboard', compact(
            'totalRooms',
            'totalGuests',
            'totalReservations',
            'confirmedReservations',
            'paidPayments',
            'partiallyPaidPayments',
            'unpaidPayments',
            'totalReceived',
            'outstandingBalance'
        ));
    }
}
