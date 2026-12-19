@extends('admin.layouts.app')

@section('title', 'Reservation Details')
@section('page', 'Reservations / Details')

@section('content')

<link rel="stylesheet" href="{{ asset('css/reservations.css') }}">

@php
    $nights = (int) $reservation->check_in
        ->diffInDays($reservation->check_out);

    $payment = $reservation->payment;

    $isCancelled = $reservation->status === 'cancelled';

    $totalAmount = (float) $reservation->total_price;

    $amountPaid = $payment
        ? (float) $payment->amount
        : 0;

    $remainingAmount = max(
        0,
        round($totalAmount - $amountPaid, 2)
    );

    $paymentProgress = $totalAmount > 0
        ? min(100, ($amountPaid / $totalAmount) * 100)
        : 0;

    $transactions = $payment
        ? $payment->transactions
        : collect();

    $actualMethods = $transactions
        ->pluck('payment_method')
        ->unique()
        ->map(function ($method) {
            return ucwords(str_replace('_', ' ', $method));
        })
        ->implode(' + ');

    $canRecordPayment = $payment
        && !$isCancelled
        && $payment->payment_status !== 'paid'
        && $remainingAmount > 0;
@endphp

<div class="page-heading">

    <div>
        <span class="eyebrow">BOOKING MANAGEMENT</span>

        <h1>Reservation Details</h1>

        <p class="page-description">
            {{ $reservation->booking_code }}
        </p>
    </div>

    <div class="rv-detail-actions">

        <a href="{{ route('admin.reservations.index') }}"
           class="rv-secondary-btn">

            <i data-lucide="arrow-left"></i>
            Back

        </a>

        @if($reservation->status === 'confirmed')

            <form action="{{ route('admin.reservations.status', $reservation) }}"
                  method="POST"
                  onsubmit="return confirm('Mark this guest as Checked In?')">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status" value="checked_in">
                <button type="submit" class="rv-status-action-btn rv-btn-checkin">
                    <i data-lucide="log-in"></i>
                    Check In Guest
                </button>
            </form>

        @elseif($reservation->status === 'checked_in')

            <form action="{{ route('admin.reservations.status', $reservation) }}"
                  method="POST"
                  onsubmit="return confirm('Mark this guest as Checked Out?')">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status" value="checked_out">
                <button type="submit" class="rv-status-action-btn rv-btn-checkout">
                    <i data-lucide="log-out"></i>
                    Check Out Guest
                </button>
            </form>

        @endif

        <a href="{{ route('admin.reservations.edit', $reservation) }}"
           class="rv-primary-btn">

            <i data-lucide="pencil"></i>
            Edit Reservation

        </a>

    </div>

</div>

@if(session('success'))
    <div class="rv-alert rv-alert-success">
        <i data-lucide="check-circle"></i>
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="rv-alert rv-alert-error">
        <i data-lucide="alert-circle"></i>
        {{ $errors->first() }}
    </div>
@endif

{{-- Reservation Status --}}

<div class="rv-detail-status-bar">

    <div class="rv-detail-status-item">

        <div class="rv-form-icon">
            <i data-lucide="calendar-check"></i>
        </div>

        <div>
            <p>Reservation Status</p>

            <span class="rv-status rv-status-{{ $reservation->status }}">

                <span class="rv-status-dot"></span>

                {{ ucwords(str_replace('_', ' ', $reservation->status)) }}

            </span>
        </div>

    </div>

    <div class="rv-detail-status-item">

        <div class="rv-form-icon">
            <i data-lucide="wallet"></i>
        </div>

        <div>
            <p>Payment Status</p>

            @if($payment)

                <span class="rv-status rv-payment-{{ $payment->payment_status }}">
                   {{ $payment->status_label }}
                </span>

            @else

                <span class="rv-subtext">Not Recorded</span>

            @endif

        </div>

    </div>

    <div class="rv-detail-status-item">

        <div class="rv-form-icon">
            <i data-lucide="clock"></i>
        </div>

        <div>
            <p>Booking Created</p>

            <strong>
               {{ $reservation->created_at->copy()
    ->setTimezone('Asia/Makassar')
    ->format('d M Y, H:i') }} WITA
            </strong>
        </div>

    </div>

</div>

<div class="rv-detail-grid">

    {{-- Guest Information --}}

    <section class="rv-form-section">

        <div class="rv-form-heading">

            <div class="rv-form-icon">
                <i data-lucide="user-round"></i>
            </div>

            <div>
                <h2>Guest Information</h2>
                <p>Personal details of the guest.</p>
            </div>

        </div>

        <div class="rv-detail-fields">

            <div class="rv-detail-field">
                <span>Full Name</span>
                <strong>
                    {{ $reservation->guest->full_name }}
                </strong>
            </div>

            <div class="rv-detail-field">
                <span>Email Address</span>
                <strong>
                    {{ $reservation->guest->email }}
                </strong>
            </div>

            <div class="rv-detail-field">
                <span>Phone Number</span>
                <strong>
                    {{ $reservation->guest->phone }}
                </strong>
            </div>

            <div class="rv-detail-field">
                <span>Country</span>
                <strong>
                    {{ $reservation->guest->country ?: 'Not provided' }}
                </strong>
            </div>

        </div>

    </section>

    {{-- Stay Details --}}

    <section class="rv-form-section">

        <div class="rv-form-heading">

            <div class="rv-form-icon">
                <i data-lucide="bed-double"></i>
            </div>

            <div>
                <h2>Stay Details</h2>
                <p>Room and accommodation information.</p>
            </div>

        </div>

        <div class="rv-detail-fields">

            <div class="rv-detail-field">
                <span>Room Unit</span>
                <strong>
                    {{ $reservation->room->room_name }}
                </strong>
            </div>

            <div class="rv-detail-field">
                <span>Room Type</span>
                <strong>
                    {{ $reservation->room->roomType->name }}
                </strong>
            </div>

            <div class="rv-detail-field">
                <span>Check-in Date</span>
                <strong>
                    {{ $reservation->check_in->format('d M Y') }}
                </strong>
            </div>

            <div class="rv-detail-field">
                <span>Check-out Date</span>
                <strong>
                    {{ $reservation->check_out->format('d M Y') }}
                </strong>
            </div>

            <div class="rv-detail-field">
                <span>Length of Stay</span>
                <strong>
                    {{ $nights }} {{ $nights === 1 ? 'Night' : 'Nights' }}
                </strong>
            </div>

            <div class="rv-detail-field">
                <span>Number of Guests</span>
                <strong>
                    {{ $reservation->number_of_guests }} Guest(s)
                </strong>
            </div>

        </div>

    </section>

   {{-- Payment Information --}}

<section class="rv-form-section">

    <div class="rv-form-heading">

        <div class="rv-form-icon">
            <i data-lucide="wallet"></i>
        </div>

        <div>
            <h2>Payment Information</h2>
            <p>Payment details and outstanding balance.</p>
        </div>

    </div>

    @if($payment)

        <div class="rv-detail-fields">

            <div class="rv-detail-field">

                <span>Preferred Payment Method</span>

                <strong>
                    {{ ucwords(str_replace(
                        '_',
                        ' ',
                        $payment->payment_method
                    )) }}
                </strong>

            </div>

            <div class="rv-detail-field">

                <span>Actual Payment Methods</span>

                <strong>
                    {{ $actualMethods ?: 'Not recorded' }}
                </strong>

            </div>

            <div class="rv-detail-field">

                <span>Payment Status</span>

                <div>

                    <span class="rv-status rv-payment-{{ $payment->payment_status }}">

                        <span class="rv-status-dot"></span>

                        {{ $payment->status_label }}

                    </span>

                </div>

            </div>

            <div class="rv-detail-field">

                <span>Total Transactions</span>

                <strong>
                    {{ $transactions->count() }} Transaction(s)
                </strong>

            </div>

            <div class="rv-detail-field">

                <span>Total Reservation</span>

                <strong>
                    IDR {{ number_format(
                        $totalAmount, 2, ',', '.'
                    ) }}
                </strong>

            </div>

            <div class="rv-detail-field">

                <span>Amount Paid</span>

                <strong class="rv-paid-amount">
                    IDR {{ number_format(
                        $amountPaid, 2, ',', '.'
                    ) }}
                </strong>

            </div>

            <div class="rv-detail-field">

                <span>Last Payment</span>

                <strong>
                    {{ $payment->payment_date
    ? $payment->payment_date->copy()
        ->setTimezone('Asia/Makassar')
        ->format('d M Y, H:i') . ' WITA'
    : 'Not recorded' }}
                </strong>

            </div>

            <div class="rv-detail-field">

                <span>Verification</span>

                <strong>Manual Verification</strong>

            </div>

        </div>

        {{-- Payment Progress --}}

        <div class="rv-detail-payment-progress">

            <div class="rv-progress-heading">

                <span>Payment Progress</span>

                <strong>
                    {{ number_format($paymentProgress, 1) }}%
                </strong>

            </div>

            <progress
                class="rv-payment-progress-bar {{ $payment->payment_status === 'paid' ? 'rv-progress-complete' : '' }}"
                value="{{ $paymentProgress }}"
                max="100">
            </progress>

            <small>
                IDR {{ number_format($amountPaid, 2, ',', '.') }}
                of
                IDR {{ number_format($totalAmount, 2, ',', '.') }}
            </small>

        </div>

        {{-- Remaining Balance --}}

        <div class="rv-payment-remaining">

            <span>Remaining Balance</span>

            <h2>

                @if($isCancelled)

                    Not applicable

                @else

                    IDR {{ number_format(
                        $remainingAmount, 2, ',', '.'
                    ) }}

                @endif

            </h2>

        </div>

        {{-- Payment Notes --}}

        @if($payment->notes)

            <div class="rv-payment-notes">

                <span>Payment Notes</span>

                <p>{{ $payment->notes }}</p>

            </div>

        @endif

        {{-- Payment Actions --}}

        <div class="rv-payment-actions">

            @if($canRecordPayment)

                <a href="{{ route('admin.payments.edit', $payment) }}"
                   class="rv-primary-btn">

                    <i data-lucide="wallet"></i>

                    Record Payment

                </a>

            @endif

            <a href="{{ route('admin.payments.show', $payment) }}"
               class="rv-secondary-btn">

                <i data-lucide="history"></i>

                View Payment History

            </a>

        </div>

        @if($isCancelled)

            <div class="rv-form-note">

                <i data-lucide="lock"></i>

                <p>
                    This reservation has been cancelled.
                    Payment records are retained for
                    historical purposes.
                </p>

            </div>

        @elseif($payment->payment_status === 'paid')

            <div class="rv-form-note">

                <i data-lucide="circle-check"></i>

                <p>
                    This reservation has been fully paid.
                    No outstanding balance remains.
                </p>

            </div>

        @else

            <div class="rv-form-note">

                <i data-lucide="shield-check"></i>

                <p>
                    Payments are recorded and verified
                    manually by the administrator.
                </p>

            </div>

        @endif

    @else

        <div class="rv-form-note">

            <i data-lucide="info"></i>

            <p>
                No payment information has been recorded.
            </p>

        </div>

    @endif

</section>

    {{-- Booking Summary --}}

    <section class="rv-form-section rv-summary">

        <div class="rv-form-heading">

            <div class="rv-form-icon">
                <i data-lucide="clipboard-list"></i>
            </div>

            <div>
                <h2>Booking Summary</h2>
                <p>Reservation price breakdown.</p>
            </div>

        </div>

        <div class="rv-summary-row">
            <span>Room Unit</span>

            <strong>
                {{ $reservation->room->room_name }}
            </strong>
        </div>

        <div class="rv-summary-row">
            <span>Rate per Night</span>

            <strong>
                IDR {{ number_format($reservation->price_per_night, 0, ',', '.') }}
            </strong>
        </div>

        <div class="rv-summary-row">
            <span>Length of Stay</span>

            <strong>
                {{ $nights }} Night(s)
            </strong>
        </div>

        <div class="rv-summary-row">
            <span>Number of Guests</span>

            <strong>
                {{ $reservation->number_of_guests }} Guest(s)
            </strong>
        </div>

        <div class="rv-summary-total">

            <span>Total Amount</span>

            <h2>
                IDR {{ number_format($reservation->total_price, 0, ',', '.') }}
            </h2>

        </div>

    </section>

    {{-- Special Request --}}

    <section class="rv-form-section rv-detail-full">

        <div class="rv-form-heading">

            <div class="rv-form-icon">
                <i data-lucide="message-square"></i>
            </div>

            <div>
                <h2>Special Request</h2>
                <p>Additional requests from the guest.</p>
            </div>

        </div>

        <div class="rv-request-content">

            {{ $reservation->special_request ?: 'No special requests.' }}

        </div>

    </section>

</div>

<div class="rv-detail-footer">

    <span>
        Last updated:
        {{ $reservation->updated_at->copy()
    ->setTimezone('Asia/Makassar')
    ->format('d M Y, H:i') }} WITA
    </span>

    <a href="{{ route('admin.reservations.index') }}"
       class="rv-secondary-btn">

        <i data-lucide="arrow-left"></i>
        Back to Reservations

    </a>

</div>

@endsection
