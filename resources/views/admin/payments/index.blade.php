@extends('admin.layouts.app')

@section('title', 'Payment Management')
@section('page', 'Payments')

@section('content')

<link rel="stylesheet" href="{{ asset('css/payments.css') }}">

<div class="page-heading">
    <div>
        <span class="eyebrow">BOOKING MANAGEMENT</span>

        <h1>Payment Management</h1>

        <p class="page-description">
            Manage reservation payments and transaction records.
        </p>
    </div>
</div>

{{-- Success Message --}}

@if(session('success'))

    <div class="py-alert py-alert-success">
        <i data-lucide="check-circle"></i>
        {{ session('success') }}
    </div>

@endif

{{-- Payment Statistics --}}

<div class="py-stats-grid">

    <div class="py-stat-card">

        <div class="py-stat-icon">
            <i data-lucide="wallet"></i>
        </div>

        <div>
            <p>Total Payments</p>
            <h2>{{ $totalPayments }}</h2>
            <small>All payment records</small>
        </div>

    </div>

    <div class="py-stat-card">

        <div class="py-stat-icon py-icon-green">
            <i data-lucide="circle-check"></i>
        </div>

        <div>
            <p>Paid Reservations</p>
            <h2>{{ $paidPayments }}</h2>
            <small>Completed payments</small>
        </div>

    </div>

    <div class="py-stat-card">

        <div class="py-stat-icon py-icon-gold">
            <i data-lucide="circle-half"></i>
        </div>

        <div>
            <p>Partially Paid</p>
            <h2>{{ $partiallyPaidPayments }}</h2>
            <small>Payments in progress</small>
        </div>

    </div>

    <div class="py-stat-card">

        <div class="py-stat-icon py-icon-gold">
            <i data-lucide="clock"></i>
        </div>

        <div>
            <p>Unpaid Reservations</p>
            <h2>{{ $unpaidPayments }}</h2>
            <small>Excluding cancelled bookings</small>
        </div>

    </div>

    <div class="py-stat-card">

        <div class="py-stat-icon">
            <i data-lucide="banknote"></i>
        </div>

        <div>
            <p>Total Amount Received</p>

            <h2 class="py-stat-amount">
                IDR {{ number_format(
                    $totalReceived, 2, ',', '.'
                ) }}
            </h2>

            <small>All recorded payments</small>
        </div>

    </div>

</div>

{{-- Payment Records --}}

<section class="py-panel">

    <div class="py-panel-heading">

        <div>
            <h2>Payment Records</h2>

            <p>
                Monitor payment progress and record transactions.
            </p>
        </div>

        <span class="py-result-count">
            {{ $payments->total() }} Payment Records
        </span>

    </div>

    {{-- Search and Filters --}}

    <form action="{{ route('admin.payments.index') }}"
          method="GET"
          class="py-filter-form">

        <div class="py-search">

            <i data-lucide="search"></i>

            <input type="text"
                   name="search"
                   value="{{ $search }}"
                   placeholder="Search booking code or guest...">

        </div>

        <select name="status"
                class="py-select"
                aria-label="Payment status">

            <option value="">All Status</option>

            <option value="paid"
                @selected($status === 'paid')>
                Paid
            </option>

            <option value="partially_paid"
                @selected($status === 'partially_paid')>
                Partially Paid
            </option>

            <option value="unpaid"
                @selected($status === 'unpaid')>
                Unpaid
            </option>

        </select>

        <select name="method"
                class="py-select"
                aria-label="Payment method">

            <option value="">All Methods</option>

            <option value="cash"
                @selected($method === 'cash')>
                Cash
            </option>

            <option value="bank_transfer"
                @selected($method === 'bank_transfer')>
                Bank Transfer
            </option>

        </select>

        <button type="submit"
                class="py-primary-btn">

            <i data-lucide="search"></i>
            Search

        </button>

        @if($search || $status || $method)

            <a href="{{ route('admin.payments.index') }}"
               class="py-secondary-btn">

                <i data-lucide="rotate-ccw"></i>
                Reset

            </a>

        @endif

    </form>

    @if($payments->count() > 0)

        <div class="py-table-wrapper">

            <table class="py-table">

                <thead>
                    <tr>
                        <th>Guest / Booking</th>
                        <th>Room</th>
                        <th>Payment Method</th>
                        <th>Total Amount</th>
                        <th>Amount Paid</th>
                        <th>Remaining Balance</th>
                        <th>Payment Status</th>
                        <th>Last Payment</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($payments as $payment)

                        @php

                            $reservation = $payment->reservation;

                            $isCancelled =
                                $reservation->status === 'cancelled';

                            $isPaid =
                                $payment->payment_status === 'paid';

                            $totalAmount =
                                (float) $reservation->total_price;

                            $amountPaid =
                                (float) $payment->amount;

                            $remainingAmount = max(
                                0,
                                round($totalAmount - $amountPaid, 2)
                            );

                            $paymentProgress = $totalAmount > 0
                                ? min(100, max(0,
                                    ($amountPaid / $totalAmount) * 100
                                ))
                                : 0;

                            $transactionMethods = $payment
                                ->transactions
                                ->pluck('payment_method')
                                ->unique()
                                ->values();

                            $isMixed =
                                $transactionMethods->count() > 1;

                            $displayMethod =
                                $transactionMethods->first()
                                ?? $payment->payment_method;

                        @endphp

                        <tr>

                            {{-- Guest and Booking --}}

                            <td>

                                <div class="py-guest">

                                    <div class="py-avatar">

                                        {{ mb_strtoupper(mb_substr(
                                            $reservation->guest->full_name,
                                            0,
                                            1
                                        )) }}

                                    </div>

                                    <div>

                                        <strong class="py-guest-name">
                                            {{ $reservation->guest->full_name }}
                                        </strong>

                                        <a href="{{ route(
                                            'admin.reservations.show',
                                            $reservation
                                        ) }}"
                                           class="py-booking-code">

                                            {{ $reservation->booking_code }}

                                        </a>

                                        @if($isCancelled)

                                            <span class="py-cancelled-label">
                                                Cancelled Reservation
                                            </span>

                                        @endif

                                    </div>

                                </div>

                            </td>

                            {{-- Room --}}

                            <td>

                                <strong class="py-room-name">
                                    {{ $reservation->room->room_name }}
                                </strong>

                                <small class="py-subtext">
                                    {{ $reservation->room->roomType->name }}
                                </small>

                            </td>

                            {{-- Payment Method --}}

                            <td>

                                @if($isMixed)

                                    <div class="py-method">

                                        <i data-lucide="arrow-left-right"></i>

                                        <span>Mixed Payment</span>

                                    </div>

                                    <small class="py-subtext">
                                        Cash + Bank Transfer
                                    </small>

                                @else

                                    <div class="py-method">

                                        <i data-lucide="{{ $displayMethod === 'cash'
                                            ? 'banknote'
                                            : 'landmark' }}"></i>

                                        <span>

                                            {{ $displayMethod === 'cash'
                                                ? 'Cash'
                                                : 'Bank Transfer' }}

                                        </span>

                                    </div>

                                    @if($transactionMethods->isEmpty())

                                        <small class="py-subtext">
                                            Preferred method
                                        </small>

                                    @endif

                                @endif

                            </td>

                            {{-- Total Reservation Amount --}}

                            <td>

                                <strong class="py-amount">

                                    IDR {{ number_format(
                                        $totalAmount,
                                        2,
                                        ',',
                                        '.'
                                    ) }}

                                </strong>

                                @if($isCancelled)

                                    <small class="py-subtext">
                                        Cancelled booking
                                    </small>

                                @endif

                            </td>

                            {{-- Amount Paid --}}

                            <td>

                                <strong class="py-amount">

                                    IDR {{ number_format(
                                        $amountPaid,
                                        2,
                                        ',',
                                        '.'
                                    ) }}

                                </strong>

                                @if(!$isCancelled)

                                    <div class="py-payment-progress">

                                        <div class="py-progress-track">

                                            <div
    class="py-progress-fill {{ $isPaid ? 'py-progress-complete' : '' }}"
    data-progress="{{ $paymentProgress }}">
</div>

                                        </div>

                                        <small class="py-progress-label">

                                            {{ number_format(
                                                $paymentProgress,
                                                1
                                            ) }}% paid

                                        </small>

                                    </div>

                                @endif

                            </td>

                            {{-- Remaining Balance --}}

                            <td>

                                @if($isCancelled)

                                    <span class="py-subtext">
                                        Not applicable
                                    </span>

                                @else

                                    <strong class="py-amount {{ $remainingAmount > 0
                                        ? 'py-balance-due'
                                        : 'py-balance-complete' }}">

                                        IDR {{ number_format(
                                            $remainingAmount,
                                            2,
                                            ',',
                                            '.'
                                        ) }}

                                    </strong>

                                @endif

                            </td>

                            {{-- Payment Status --}}

                            <td>

                                <span class="py-status py-status-{{ $payment->payment_status }}">

                                    <span class="py-status-dot"></span>

                                    {{ $payment->status_label }}

                                </span>

                            </td>

                          {{-- Last Payment Date --}}

<td>

    @if($payment->payment_date)

        @php
            $localPaymentDate = $payment->payment_date
                ->copy()
                ->setTimezone('Asia/Makassar');
        @endphp

        <span class="py-date">

            {{ $localPaymentDate->format('d M Y') }}

        </span>

        <small class="py-subtext">

            {{ $localPaymentDate->format('H:i') }} WITA

        </small>

    @else

        <span class="py-subtext">
            Not recorded
        </span>

    @endif

</td>

                            {{-- Actions --}}

                            <td>

                                <div class="py-actions">

                                    <a href="{{ route(
                                        'admin.payments.show',
                                        $payment
                                    ) }}"
                                       class="py-action-btn"
                                       title="View Payment Details"
                                       aria-label="View Payment Details">

                                        <i data-lucide="eye"></i>

                                    </a>

                                    @if(!$isCancelled && !$isPaid && $remainingAmount > 0)

                                        <a href="{{ route(
                                            'admin.payments.edit',
                                            $payment
                                        ) }}"
                                           class="py-action-btn"
                                           title="Record Payment"
                                           aria-label="Record Payment">

                                            <i data-lucide="wallet"></i>

                                        </a>

                                    @else

                                        <span class="py-action-btn py-action-disabled"
                                              title="{{ $isCancelled
                                                  ? 'Cancelled reservation'
                                                  : 'No outstanding balance' }}">

                                            <i data-lucide="{{ $isCancelled
                                                ? 'lock'
                                                : 'check-circle' }}"></i>

                                        </span>

                                    @endif

                                </div>

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}

        <div class="py-pagination">

            <p>

                Showing {{ $payments->firstItem() }}

                to {{ $payments->lastItem() }}

                of {{ $payments->total() }} payment records

            </p>

            <div class="py-pagination-buttons">

                @if($payments->onFirstPage())

                    <span class="py-page-btn py-page-disabled">

                        <i data-lucide="chevron-left"></i>
                        Previous

                    </span>

                @else

                    <a href="{{ $payments->previousPageUrl() }}"
                       class="py-page-btn">

                        <i data-lucide="chevron-left"></i>
                        Previous

                    </a>

                @endif

                <span class="py-page-number">

                    {{ $payments->currentPage() }}

                    /

                    {{ $payments->lastPage() }}

                </span>

                @if($payments->hasMorePages())

                    <a href="{{ $payments->nextPageUrl() }}"
                       class="py-page-btn">

                        Next
                        <i data-lucide="chevron-right"></i>

                    </a>

                @else

                    <span class="py-page-btn py-page-disabled">

                        Next
                        <i data-lucide="chevron-right"></i>

                    </span>

                @endif

            </div>

        </div>

    @else

        {{-- Empty State --}}

        <div class="py-empty">

            <div class="py-empty-icon">
                <i data-lucide="wallet"></i>
            </div>

            @if($search || $status || $method)

                <h3>No Payments Found</h3>

                <p>
                    No payment records match your search.
                    Try changing the search or filters.
                </p>

                <a href="{{ route('admin.payments.index') }}"
                   class="py-secondary-btn">

                    Clear Filters

                </a>

            @else

                <h3>No Payment Records Yet</h3>

                <p>
                    Payment records are automatically created
                    when a reservation is submitted.
                </p>

                <a href="{{ route('admin.reservations.index') }}"
                   class="py-primary-btn">

                    <i data-lucide="calendar-days"></i>
                    View Reservations

                </a>

            @endif

        </div>

    @endif

</section>

{{-- Manual Payment Information --}}

<div class="py-information">

    <div class="py-information-icon">
        <i data-lucide="shield-check"></i>
    </div>

    <div>

        <h3>Manual Payment Verification</h3>

        <p>
            Payments are accepted through cash or bank transfer.
            The administrator records each transaction after
            verifying that the payment has been received.
        </p>

        <p>
            Payment status is automatically calculated based on
            the total amount received. Partial payments and
            multiple payment methods are supported.
        </p>

        <p>
            Cancelled reservation payment records are retained
            for historical purposes. Total Amount Received includes
            all recorded receipts, including cancelled reservations.
        </p>

    </div>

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
