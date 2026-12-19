@extends('admin.layouts.app')

@section('title', 'Payment Details')
@section('page', 'Payments / Details')

@section('content')

<link rel="stylesheet" href="{{ asset('css/payments.css') }}">

@php
    $reservation = $payment->reservation;

    $isCancelled = $reservation->status === 'cancelled';

    $isPaid = $payment->payment_status === 'paid';

    $totalAmount = (float) $reservation->total_price;

    $amountPaid = (float) $payment->amount;

    $remainingAmount = max(
        0,
        round($totalAmount - $amountPaid, 2)
    );

    $paymentProgress = $totalAmount > 0
        ? min(100, max(0, ($amountPaid / $totalAmount) * 100))
        : 0;

    $transactionMethods = $payment->transactions
        ->pluck('payment_method')
        ->unique()
        ->values();

    $totalTransactions = $payment->transactions->count();

    $transactionTotal = $payment->transactions->sum('amount');
@endphp

<div class="page-heading">

    <div>

        <span class="eyebrow">BOOKING MANAGEMENT</span>

        <h1>Payment Details</h1>

        <p class="page-description">
            View payment information for {{ $reservation->booking_code }}.
        </p>

    </div>

    <div class="py-detail-actions">

        <a href="{{ route('admin.payments.index') }}"
           class="py-secondary-btn">

            <i data-lucide="arrow-left"></i>
            Back to Payments

        </a>

        @if(!$isCancelled && !$isPaid && $remainingAmount > 0)

            <a href="{{ route('admin.payments.edit', $payment) }}"
               class="py-primary-btn">

                <i data-lucide="plus"></i>
                Record Payment

            </a>

        @endif

    </div>

</div>

{{-- Notifications --}}

@if(session('success'))

    <div class="py-alert py-alert-success">

        <i data-lucide="check-circle"></i>

        {{ session('success') }}

    </div>

@endif

@if(session('error'))

    <div class="py-alert py-alert-error">

        <i data-lucide="alert-circle"></i>

        {{ session('error') }}

    </div>

@endif

@if($isCancelled)

    <div class="py-alert py-alert-error">

        <i data-lucide="lock"></i>

        This reservation has been cancelled.
        Payment information is retained for historical purposes
        and cannot be modified.

    </div>

@elseif($isPaid)

    <div class="py-alert py-alert-success">

        <i data-lucide="check-circle"></i>

        This reservation has been fully paid.
        No outstanding balance remains.

    </div>

@endif

{{-- Payment Summary --}}

<div class="py-detail-stats">

    <div class="py-detail-stat">

        <div class="py-stat-icon">
            <i data-lucide="receipt"></i>
        </div>

        <div>

            <span>Total Reservation</span>

            <h2>
                IDR {{ number_format(
                    $totalAmount, 2, ',', '.'
                ) }}
            </h2>

        </div>

    </div>

    <div class="py-detail-stat">

        <div class="py-stat-icon py-icon-green">
            <i data-lucide="banknote"></i>
        </div>

        <div>

            <span>Amount Paid</span>

            <h2>
                IDR {{ number_format(
                    $amountPaid, 2, ',', '.'
                ) }}
            </h2>

        </div>

    </div>

    <div class="py-detail-stat">

        <div class="py-stat-icon py-icon-gold">
            <i data-lucide="wallet"></i>
        </div>

        <div>

            <span>Remaining Balance</span>

            @if($isCancelled)

                <h2>—</h2>

                <small>Not an active balance</small>

            @else

                <h2>
                    IDR {{ number_format(
                        $remainingAmount, 2, ',', '.'
                    ) }}
                </h2>

            @endif

        </div>

    </div>

</div>

{{-- Payment Progress --}}

@if(!$isCancelled)

    <section class="py-detail-section py-progress-section">

        <div class="py-progress-header">

            <div class="py-detail-heading">

                <div class="py-stat-icon py-icon-gold">
                    <i data-lucide="chart-no-axes-column-increasing"></i>
                </div>

                <div>

                    <h2>Payment Progress</h2>

                    <p>Track the reservation payment completion.</p>

                </div>

            </div>

            <span class="py-status py-status-{{ $payment->payment_status }}">

                <span class="py-status-dot"></span>

                {{ $payment->status_label }}

            </span>

        </div>

        <div class="py-detail-progress-track">

            <div
                class="py-progress-fill {{ $isPaid ? 'py-progress-complete' : '' }}"
                data-progress="{{ $paymentProgress }}">
            </div>

        </div>

        <div class="py-progress-caption">

            <span>

                {{ number_format($paymentProgress, 1) }}%
                of total reservation paid

            </span>

            <strong>

                IDR {{ number_format(
                    $amountPaid, 2, ',', '.'
                ) }}

                /

                IDR {{ number_format(
                    $totalAmount, 2, ',', '.'
                ) }}

            </strong>

        </div>

    </section>

@endif

<div class="py-detail-grid">

    {{-- Guest Information --}}

    <section class="py-detail-section">

        <div class="py-detail-heading">

            <div class="py-stat-icon">
                <i data-lucide="user-round"></i>
            </div>

            <div>

                <h2>Guest Information</h2>

                <p>Guest identity and contact details.</p>

            </div>

        </div>

        <div class="py-detail-fields">

            <div class="py-detail-field">

                <span>Full Name</span>

                <strong>
                    {{ $reservation->guest->full_name }}
                </strong>

            </div>

            <div class="py-detail-field">

                <span>Country</span>

                <strong>
                    {{ $reservation->guest->country ?: 'Not specified' }}
                </strong>

            </div>

            <div class="py-detail-field">

                <span>Email Address</span>

                <strong>
                    {{ $reservation->guest->email }}
                </strong>

            </div>

            <div class="py-detail-field">

                <span>Phone Number</span>

                <strong>
                    {{ $reservation->guest->phone }}
                </strong>

            </div>

        </div>

    </section>

    {{-- Reservation Information --}}

    <section class="py-detail-section">

        <div class="py-detail-heading">

            <div class="py-stat-icon">
                <i data-lucide="calendar-days"></i>
            </div>

            <div>

                <h2>Reservation Information</h2>

                <p>Associated booking and stay details.</p>

            </div>

        </div>

        <div class="py-detail-fields">

            <div class="py-detail-field">

                <span>Booking Code</span>

                <a href="{{ route('admin.reservations.show', $reservation) }}"
                   class="py-detail-link">

                    {{ $reservation->booking_code }}

                </a>

            </div>

            <div class="py-detail-field">

                <span>Room Unit</span>

                <strong>

                    {{ $reservation->room->room_name }}

                    — {{ $reservation->room->roomType->name }}

                </strong>

            </div>

            <div class="py-detail-field">

                <span>Check-in</span>

                <strong>
                    {{ $reservation->check_in->format('d M Y') }}
                </strong>

            </div>

            <div class="py-detail-field">

                <span>Check-out</span>

                <strong>
                    {{ $reservation->check_out->format('d M Y') }}
                </strong>

            </div>

            <div class="py-detail-field">

                <span>Reservation Status</span>

                <strong>

                    {{ ucwords(str_replace(
                        '_', ' ', $reservation->status
                    )) }}

                </strong>

            </div>

            <div class="py-detail-field">

                <span>Number of Guests</span>

                <strong>
                    {{ $reservation->number_of_guests }}
                </strong>

            </div>

        </div>

    </section>

    {{-- Payment Information --}}

    <section class="py-detail-section">

        <div class="py-detail-heading">

            <div class="py-stat-icon">
                <i data-lucide="wallet"></i>
            </div>

            <div>

                <h2>Payment Information</h2>

                <p>Recorded payment methods and status.</p>

            </div>

        </div>

        <div class="py-detail-fields">

            <div class="py-detail-field">

                <span>Preferred Payment Method</span>

                <strong class="py-detail-method">

                    <i data-lucide="{{ $payment->payment_method === 'cash'
                        ? 'banknote'
                        : 'landmark' }}"></i>

                    {{ $payment->payment_method === 'cash'
                        ? 'Cash'
                        : 'Bank Transfer' }}

                </strong>

            </div>

            <div class="py-detail-field">

                <span>Actual Payment Methods</span>

                <strong>

                    @if($transactionMethods->isEmpty())

                        Not recorded

                    @elseif($transactionMethods->count() > 1)

                        Cash + Bank Transfer

                    @else

                        {{ $transactionMethods->first() === 'cash'
                            ? 'Cash'
                            : 'Bank Transfer' }}

                    @endif

                </strong>

            </div>

            <div class="py-detail-field">

                <span>Payment Status</span>

                <div>

                    <span class="py-status py-status-{{ $payment->payment_status }}">

                        <span class="py-status-dot"></span>

                        {{ $payment->status_label }}

                    </span>

                </div>

            </div>

            <div class="py-detail-field">

                <span>Last Payment</span>

                <strong>

                    {{ $payment->payment_date
    ? $payment->payment_date->copy()
        ->setTimezone('Asia/Makassar')
        ->format('d M Y, H:i') . ' WITA'
    : 'Not recorded' }}

                </strong>

            </div>

            <div class="py-detail-field">

                <span>Total Transactions</span>

                <strong>
                    {{ $totalTransactions }} Transaction(s)
                </strong>

            </div>

            <div class="py-detail-field">

                <span>Verification</span>

                <strong>Manual Verification</strong>

            </div>

        </div>

    </section>

    {{-- Payment Breakdown --}}

    <section class="py-detail-section">

        <div class="py-detail-heading">

            <div class="py-stat-icon">
                <i data-lucide="receipt"></i>
            </div>

            <div>

                <h2>Payment Breakdown</h2>

                <p>Reservation charges and payment balance.</p>

            </div>

        </div>

        <div class="py-summary-row">

            <span>Price per Night</span>

            <strong>

                IDR {{ number_format(
                    $reservation->price_per_night, 2, ',', '.'
                ) }}

            </strong>

        </div>

        <div class="py-summary-row">

            <span>Total Nights</span>

            <strong>

                {{ (int) $reservation->check_in->diffInDays(
                    $reservation->check_out
                ) }} Nights

            </strong>

        </div>

        <div class="py-summary-row">

            <span>Total Reservation</span>

            <strong>

                IDR {{ number_format(
                    $totalAmount, 2, ',', '.'
                ) }}

            </strong>

        </div>

        <div class="py-summary-row">

            <span>Amount Paid</span>

            <strong class="py-balance-complete">

                IDR {{ number_format(
                    $amountPaid, 2, ',', '.'
                ) }}

            </strong>

        </div>

        <div class="py-summary-total">

            <span>Remaining Balance</span>

            @if($isCancelled)

                <h2>Not applicable</h2>

            @else

                <h2>

                    IDR {{ number_format(
                        $remainingAmount, 2, ',', '.'
                    ) }}

                </h2>

            @endif

        </div>

    </section>

    {{-- Payment History --}}

    <section class="py-detail-section py-detail-full">

        <div class="py-history-header">

            <div class="py-detail-heading">

                <div class="py-stat-icon">
                    <i data-lucide="history"></i>
                </div>

                <div>

                    <h2>Payment History</h2>

                    <p>
                        All recorded payment transactions
                        for this reservation.
                    </p>

                </div>

            </div>

            <span class="py-result-count">

                {{ $totalTransactions }} Transaction(s)

            </span>

        </div>

        @if(round((float) $transactionTotal * 100) !== round($amountPaid * 100))

            <div class="py-alert py-alert-error">

                <i data-lucide="alert-circle"></i>

                The transaction history does not match the payment
                summary. Please review the payment records.

            </div>

        @endif

        @if($payment->transactions->isNotEmpty())

            <div class="py-history-list">

                @foreach($payment->transactions as $transaction)

                    <div class="py-history-item">

                        <div class="py-history-icon">

                            <i data-lucide="{{ $transaction->payment_method === 'cash'
                                ? 'banknote'
                                : 'landmark' }}"></i>

                        </div>

                        <div class="py-history-content">

                            <strong>

                                {{ $transaction->payment_method === 'cash'
                                    ? 'Cash'
                                    : 'Bank Transfer' }}

                            </strong>

                            <span class="py-history-reference">

                                Transaction #{{ str_pad(
                                    $transaction->id,
                                    5,
                                    '0',
                                    STR_PAD_LEFT
                                ) }}

                            </span>

                            <div class="py-history-date">

                                <i data-lucide="calendar-days"></i>

                                {{ $transaction->payment_date
    ? $transaction->payment_date->copy()
        ->setTimezone('Asia/Makassar')
        ->format('d M Y, H:i') . ' WITA'
    : 'Date not recorded' }}

                            </div>

                            @if($transaction->notes)

                                <p class="py-history-notes">

                                    {{ $transaction->notes }}

                                </p>

                            @endif

                        </div>

                        <div class="py-history-amount">

                            <strong>

                                + IDR {{ number_format(
                                    $transaction->amount,
                                    2,
                                    ',',
                                    '.'
                                ) }}

                            </strong>

                            <span class="py-status py-status-paid">

                                <span class="py-status-dot"></span>

                                Received

                            </span>

                        </div>

                    </div>

                @endforeach

            </div>

            <div class="py-history-total">

                <div>

                    <strong>Total Received</strong>

                    <small>
                        Sum of all recorded transactions
                    </small>

                </div>

                <h2>

                    IDR {{ number_format(
                        $transactionTotal,
                        2,
                        ',',
                        '.'
                    ) }}

                </h2>

            </div>

        @else

            <div class="py-history-empty">

                <div class="py-empty-icon">
                    <i data-lucide="receipt"></i>
                </div>

                <h3>No Payment Transactions Yet</h3>

                <p>
                    Payment transactions will appear here
                    once a payment has been recorded.
                </p>

                @if(!$isCancelled && !$isPaid && $remainingAmount > 0)

                    <a href="{{ route('admin.payments.edit', $payment) }}"
                       class="py-primary-btn">

                        <i data-lucide="plus"></i>

                        Record First Payment

                    </a>

                @endif

            </div>

        @endif

    </section>

    {{-- Previous Payment Notes --}}

    @if($payment->notes)

        <section class="py-detail-section py-detail-full">

            <div class="py-detail-heading">

                <div class="py-stat-icon">
                    <i data-lucide="notebook-pen"></i>
                </div>

                <div>

                    <h2>Previous Payment Notes</h2>

                    <p>
                        Notes retained from the original payment record.
                    </p>

                </div>

            </div>

            <div class="py-notes">

                {{ $payment->notes }}

            </div>

        </section>

    @endif

</div>

{{-- Manual Payment Information --}}

<div class="py-information">

    <div class="py-information-icon">
        <i data-lucide="shield-check"></i>
    </div>

    <div>

        <h3>Manual Payment Verification</h3>

        <p>
            Each payment transaction is recorded by the administrator
            after confirming that the payment has been received.
        </p>

        <p>
            Payment status is automatically calculated based on
            the total amount received. This system does not use
            an automatic payment gateway.
        </p>

    </div>

</div>

<div class="py-detail-footer">

    <i data-lucide="clock"></i>

    Last updated:

    {{ $payment->updated_at->copy()
    ->setTimezone('Asia/Makassar')
    ->format('d M Y, H:i') }} WITA
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {

        document.querySelectorAll('.py-progress-fill')
            .forEach(function (bar) {

                const progress = Number(bar.dataset.progress) || 0;

                bar.style.width =
                    Math.min(100, Math.max(0, progress)) + '%';

            });

    });
</script>

@endsection
