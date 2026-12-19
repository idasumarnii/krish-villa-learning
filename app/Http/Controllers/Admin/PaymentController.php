<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

class PaymentController extends Controller
{
    // Display payment records
    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');
        $method = $request->input('method');

        $payments = Payment::with([
            'reservation.guest',
            'reservation.room.roomType',
            'transactions',
        ])
        ->when($search, function ($query) use ($search) {

            $query->whereHas('reservation', function ($q) use ($search) {

                $q->where(function ($booking) use ($search) {

                    $booking->where('booking_code', 'like', "%{$search}%")
                        ->orWhereHas('guest', function ($guest) use ($search) {

                            $guest->where('full_name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");

                        });

                });

            });

        })
        ->when($status, function ($query) use ($status) {

            $query->where('payment_status', $status);

        })
        ->when($method, function ($query) use ($method) {

            $query->where(function ($q) use ($method) {

                $q->whereHas('transactions', function ($transaction) use ($method) {

                    $transaction->where('payment_method', $method);

                })
                ->orWhere(function ($unpaid) use ($method) {

                    $unpaid->whereDoesntHave('transactions')
                        ->where('payment_method', $method);

                });

            });

        })
        ->latest()
        ->paginate(10)
        ->withQueryString();

        // Payment statistics

        $totalPayments = Payment::count();

        $paidPayments = Payment::where(
            'payment_status',
            'paid'
        )->count();

        $partiallyPaidPayments = Payment::where(
            'payment_status',
            'partially_paid'
        )
        ->whereHas('reservation', function ($query) {

            $query->where('status', '!=', 'cancelled');

        })
        ->count();

        $unpaidPayments = Payment::where(
            'payment_status',
            'unpaid'
        )
        ->whereHas('reservation', function ($query) {

            $query->where('status', '!=', 'cancelled');

        })
        ->count();

        $totalReceived = Payment::sum('amount');

        return view('admin.payments.index', compact(
            'payments',
            'search',
            'status',
            'method',
            'totalPayments',
            'paidPayments',
            'partiallyPaidPayments',
            'unpaidPayments',
            'totalReceived'
        ));
    }

    // Display payment details
    public function show(Payment $payment)
    {
        $payment->load([
            'reservation.guest',
            'reservation.room.roomType',
            'transactions' => function ($query) {

                $query->orderByDesc('payment_date')
                    ->orderByDesc('id');

            },
        ]);

        return view(
            'admin.payments.show',
            compact('payment')
        );
    }

    // Display record payment form
    public function edit(Payment $payment)
    {
        $payment->load([
            'reservation.guest',
            'reservation.room.roomType',
            'transactions',
        ]);

        if ($payment->reservation->status === 'cancelled') {

            return redirect()
                ->route('admin.payments.show', $payment)
                ->with('error', 'This reservation has been cancelled.');

        }

        if ($payment->payment_status === 'paid') {

            return redirect()
                ->route('admin.payments.show', $payment)
                ->with('error', 'This reservation has already been fully paid.');

        }

        return view(
            'admin.payments.edit',
            compact('payment')
        );
    }

    // Record a new payment transaction
    public function update(Request $request, Payment $payment)
    {
        $validated = $request->validate([
            'payment_method' => 'required|in:cash,bank_transfer',
            'amount' => 'required|numeric|min:0.01|max:9999999999.99|decimal:0,2',
            'payment_date' => 'required|date_format:Y-m-d\TH:i',
            'notes' => 'nullable|string|max:2000',
        ]);

      // Convert local Bali time (WITA) to UTC

$paymentDate = Carbon::createFromFormat(
    'Y-m-d\TH:i',
    $validated['payment_date'],
    'Asia/Makassar'
)->setTimezone('UTC');

// Prevent future payment dates

if ($paymentDate->isFuture()) {

    throw ValidationException::withMessages([
        'payment_date' =>
            'Payment date cannot be in the future.',
    ]);

}

DB::transaction(function () use (
    $payment,
    $validated,
    $paymentDate
) {

            $reservation = Reservation::lockForUpdate()
                ->findOrFail($payment->reservation_id);

            $payment = Payment::lockForUpdate()
                ->findOrFail($payment->id);

            // Protect cancelled reservations

            if ($reservation->status === 'cancelled') {

                throw ValidationException::withMessages([
                    'amount' =>
                        'Payment cannot be recorded for a cancelled reservation.',
                ]);

            }

            // Convert amounts into integer cents

            $totalPrice = (int) round(
                (float) $reservation->total_price * 100
            );

            $currentAmount = (int) round(
                (float) $payment->amount * 100
            );

            $newAmount = (int) round(
                (float) $validated['amount'] * 100
            );

            $remainingAmount = $totalPrice - $currentAmount;

            // Prevent payments for fully paid reservations

            if ($remainingAmount <= 0) {

                throw ValidationException::withMessages([
                    'amount' =>
                        'This reservation has already been fully paid.',
                ]);

            }

            // Prevent overpayment

            if ($newAmount > $remainingAmount) {

                throw ValidationException::withMessages([
                    'amount' =>
                        'Payment amount cannot exceed the remaining balance of IDR '
                        . number_format(
                            $remainingAmount / 100,
                            2,
                            '.',
                            ','
                        ) . '.',
                ]);

            }

          // Save individual payment transaction

$payment->transactions()->create([
    'payment_method' => $validated['payment_method'],
    'amount' => $newAmount / 100,
    'payment_date' => $paymentDate,
    'notes' => $validated['notes'] ?? null,
]);

            // Calculate cumulative payment

            $totalPaid = $currentAmount + $newAmount;

            // Determine payment status automatically

            $paymentStatus = $totalPaid >= $totalPrice
                ? 'paid'
                : 'partially_paid';

            // Update payment summary

            $payment->update([
                'amount' => $totalPaid / 100,
                'payment_status' => $paymentStatus,
                'payment_date' => $payment->transactions()
                    ->max('payment_date'),
            ]);

        }, 3);

        return redirect()
            ->route('admin.payments.show', $payment)
            ->with(
                'success',
                'Payment transaction recorded successfully.'
            );
    }
}
