@extends('admin.layouts.app')

@section('title', 'Reservations')
@section('page', 'Reservations')

@section('content')

<link rel="stylesheet" href="{{ asset('css/reservations.css') }}">

<div class="page-heading">
    <div>
        <span class="eyebrow">BOOKING MANAGEMENT</span>
        <h1>Reservations</h1>
        <p class="page-description">
            Manage guest bookings and upcoming stays.
        </p>
    </div>

    <a href="{{ route('admin.reservations.create') }}"
       class="rv-primary-btn">
        <i data-lucide="plus"></i>
        Add Reservation
    </a>
</div>

@if(session('success'))
    <div class="rv-alert rv-alert-success">
        <i data-lucide="check-circle"></i>
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="rv-alert rv-alert-error">
        <i data-lucide="alert-circle"></i>
        {{ session('error') }}
    </div>
@endif

@if($errors->any())
    <div class="rv-alert rv-alert-error">
        <i data-lucide="alert-circle"></i>
        {{ $errors->first() }}
    </div>
@endif

@if(($unreadReservations ?? collect())->isNotEmpty())

    <div class="rv-new-banner" role="status">

        <div class="rv-new-banner-header">

            <div class="rv-new-banner-title">

                <div class="rv-new-banner-icon">
                    <i data-lucide="bell-ring"></i>
                </div>

                <div>
                    <strong>
                        {{ count($unreadReservationIds ?? []) }} New Online Reservation{{ count($unreadReservationIds ?? []) === 1 ? '' : 's' }} Received
                    </strong>
                    <p>Review newly submitted guest bookings below or click View to inspect details.</p>
                </div>

            </div>

            <form action="{{ route('admin.notifications.reservations.read-all') }}"
                  method="POST">
                @csrf
                <button type="submit" class="rv-secondary-btn rv-banner-dismiss">
                    <i data-lucide="check-check"></i>
                    Mark All as Read
                </button>
            </form>

        </div>

        <div class="rv-new-banner-list">

            @foreach($unreadReservations as $unreadReservation)

                <a href="{{ route('admin.reservations.show', $unreadReservation) }}"
                   class="rv-new-banner-item">

                    <span class="rv-new-pill">NEW</span>

                    <strong>{{ $unreadReservation->guest?->full_name ?? 'Guest' }}</strong>

                    <span>{{ $unreadReservation->booking_code }}</span>

                    <span>
                        Room {{ $unreadReservation->room?->room_name ?? '-' }}
                        &middot;
                        {{ $unreadReservation->check_in?->format('d M') }}
                        &ndash;
                        {{ $unreadReservation->check_out?->format('d M Y') }}
                    </span>

                    <span class="rv-new-banner-time">
                        {{ $unreadReservation->created_at?->diffForHumans() }}
                    </span>

                    <i data-lucide="arrow-up-right"></i>

                </a>

            @endforeach

        </div>

    </div>

@endif

{{-- Reservation Statistics --}}

<div class="rv-stats-grid">

    <div class="rv-stat-card">
        <div>
            <p>Total Reservations</p>
            <h2>{{ $totalReservations }}</h2>
        </div>

        <div class="rv-stat-icon">
            <i data-lucide="calendar-days"></i>
        </div>
    </div>


    <div class="rv-stat-card">
        <div>
            <p>Confirmed</p>
            <h2>{{ $confirmedReservations }}</h2>
        </div>

        <div class="rv-stat-icon rv-icon-confirmed">
            <i data-lucide="calendar-check"></i>
        </div>
    </div>


    <div class="rv-stat-card">
        <div>
            <p>Checked In</p>
            <h2>{{ $checkedInReservations }}</h2>
        </div>

        <div class="rv-stat-icon rv-icon-checked-in">
            <i data-lucide="bed-double"></i>
        </div>
    </div>


    <div class="rv-stat-card">
        <div>
            <p>Checked Out</p>
            <h2>{{ $checkedOutReservations }}</h2>
        </div>

        <div class="rv-stat-icon rv-icon-checked-out">
            <i data-lucide="log-out"></i>
        </div>
    </div>

</div>

{{-- Reservation List --}}

<div class="rv-panel">

    <div class="rv-panel-heading">
        <div>
            <h2>Reservation List</h2>
            <p>View and manage all guest reservations.</p>
        </div>

        <span class="rv-result-count">
            {{ $reservations->total() }} Reservations
        </span>
    </div>

    {{-- Search and Filter --}}

    <form action="{{ route('admin.reservations.index') }}"
          method="GET"
          class="rv-filter-form">

        <div class="rv-search">
            <i data-lucide="search"></i>

            <input type="text"
                   name="search"
                   value="{{ $search }}"
                   placeholder="Search guest or booking code...">
        </div>

        <select name="status" class="rv-select">
            <option value="">All Status</option>

            @foreach([
                'confirmed' => 'Confirmed',
                'checked_in' => 'Checked In',
                'checked_out' => 'Checked Out',
                'cancelled' => 'Cancelled'
            ] as $value => $label)

                <option value="{{ $value }}"
                    @selected($status === $value)>
                    {{ $label }}
                </option>

            @endforeach
        </select>

        <select name="room_id" class="rv-select">
            <option value="">All Rooms</option>

            @foreach($rooms as $room)
                <option value="{{ $room->id }}"
                    @selected($roomId == $room->id)>
                    {{ $room->room_name }}
                </option>
            @endforeach

        </select>

        <button type="submit" class="rv-primary-btn">
            <i data-lucide="list-filter"></i>
            Filter
        </button>

        @if($search || $status || $roomId)
            <a href="{{ route('admin.reservations.index') }}"
               class="rv-secondary-btn">
                Reset
            </a>
        @endif

    </form>

    {{-- Reservation Table --}}

    @if($reservations->count())

        <div class="rv-table-wrapper">

            <table class="rv-table">

                <thead>
                    <tr>
                        <th>Booking Code</th>
                        <th>Guest</th>
                        <th>Room</th>
                        <th>Stay Period</th>
                        <th>Total Amount</th>
                        <th>Status</th>
                        <th>Payment</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($reservations as $reservation)

                        @php
                            $isUnreadReservation = in_array(
                                $reservation->id,
                                $unreadReservationIds ?? []
                            );
                        @endphp

                        <tr class="{{ $isUnreadReservation ? 'rv-row-unread' : '' }}">

                            <td>
                                <span class="rv-booking-code">
                                    {{ $reservation->booking_code }}
                                    @if($isUnreadReservation)
                                        <span class="rv-new-pill">NEW</span>
                                    @endif
                                </span>

                                <span class="rv-subtext">
                                    {{ $reservation->created_at->format('d M Y') }}
                                </span>
                            </td>

                            <td>
                                <div class="rv-guest">

                                    <div class="rv-guest-avatar">
                                        {{ strtoupper(mb_substr($reservation->guest->full_name, 0, 1)) }}
                                    </div>

                                    <div>
                                        <span class="rv-guest-name">
                                            {{ $reservation->guest->full_name }}
                                        </span>

                                        <span class="rv-subtext">
                                            {{ $reservation->guest->email }}
                                        </span>
                                    </div>

                                </div>
                            </td>

                            <td>
                                <span class="rv-room-name">
                                    {{ $reservation->room->room_name }}
                                </span>

                                <span class="rv-subtext">
                                    {{ $reservation->number_of_guests }}
                                    Guest(s)
                                </span>
                            </td>

                            <td>
                                <div class="rv-stay-period">

                                    <span>
                                        {{ $reservation->check_in->format('d M Y') }}
                                    </span>

                                    <span class="rv-date-arrow">
                                        <i data-lucide="arrow-down"></i>
                                    </span>

                                    <span>
                                        {{ $reservation->check_out->format('d M Y') }}
                                    </span>

                                </div>

                                <span class="rv-subtext">
                                    {{ (int) $reservation->check_in->diffInDays($reservation->check_out) }}
                                    Night(s)
                                </span>
                            </td>

                            <td>
                                <span class="rv-amount">
                                    IDR {{ number_format($reservation->total_price, 0, ',', '.') }}
                                </span>
                            </td>

                            <td>
                                <span class="rv-status rv-status-{{ $reservation->status }}">
                                    <span class="rv-status-dot"></span>

                                    {{ ucwords(str_replace('_', ' ', $reservation->status)) }}
                                </span>
                            </td>

                            <td>

                        @if($reservation->payment)

    @php
        $payment = $reservation->payment;

        $remainingBalance = max(
            0,
            round(
                $reservation->total_price - $payment->amount,
                2
            )
        );
    @endphp

    <span class="rv-status rv-payment-{{ $payment->payment_status }}">

        <span class="rv-status-dot"></span>

        {{ $payment->status_label }}

    </span>

    <span class="rv-subtext">

        Paid: IDR {{ number_format(
            $payment->amount, 2, ',', '.'
        ) }}

    </span>

    @if($reservation->status !== 'cancelled')

        @if($remainingBalance > 0)

            <span class="rv-payment-balance">

                Due: IDR {{ number_format(
                    $remainingBalance, 2, ',', '.'
                ) }}

            </span>

        @endif

        <a href="{{ route('admin.payments.show', $payment) }}"
           class="rv-payment-link">

            View Payment

        </a>

    @else

        <span class="rv-subtext">
            Cancelled booking
        </span>

    @endif

@else

    <span class="rv-subtext">
        Not Recorded
    </span>

@endif

                            </td>

                            <td>
                                <div class="rv-actions">

                                    <a href="{{ route('admin.reservations.show', $reservation) }}"
                                       class="rv-action-btn"
                                       title="View Reservation"
                                       aria-label="View Reservation">

                                        <i data-lucide="eye"></i>
                                    </a>

                                    <a href="{{ route('admin.reservations.edit', $reservation) }}"
                                       class="rv-action-btn"
                                       title="Edit Reservation"
                                       aria-label="Edit Reservation">

                                        <i data-lucide="pencil"></i>
                                    </a>

                                    @if($reservation->status === 'confirmed')

                                        <form action="{{ route('admin.reservations.status', $reservation) }}"
                                              method="POST"
                                              data-confirm="Mark {{ $reservation->guest->full_name }} as Checked In?"
                                              onsubmit="return confirm(this.dataset.confirm)">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="checked_in">
                                            <button type="submit"
                                                    class="rv-action-btn rv-action-checkin"
                                                    title="Check In Guest"
                                                    aria-label="Check In Guest">
                                                <i data-lucide="log-in"></i>
                                            </button>
                                        </form>

                                    @elseif($reservation->status === 'checked_in')

                                        <form action="{{ route('admin.reservations.status', $reservation) }}"
                                              method="POST"
                                              data-confirm="Mark {{ $reservation->guest->full_name }} as Checked Out?"
                                              onsubmit="return confirm(this.dataset.confirm)">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="checked_out">
                                            <button type="submit"
                                                    class="rv-action-btn rv-action-checkout"
                                                    title="Check Out Guest"
                                                    aria-label="Check Out Guest">
                                                <i data-lucide="log-out"></i>
                                            </button>
                                        </form>

                                    @endif

                                </div>
                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}

        <div class="rv-pagination">

            <p>
                Showing {{ $reservations->firstItem() }}
                to {{ $reservations->lastItem() }}
                of {{ $reservations->total() }} reservations
            </p>

            <div class="rv-pagination-buttons">

                @if($reservations->onFirstPage())
                    <span class="rv-page-btn rv-disabled">
                        <i data-lucide="chevron-left"></i>
                    </span>
                @else
                    <a href="{{ $reservations->previousPageUrl() }}"
                       class="rv-page-btn"
                       aria-label="Previous page">
                        <i data-lucide="chevron-left"></i>
                    </a>
                @endif

                <span class="rv-page-number">
                    {{ $reservations->currentPage() }}
                    /
                    {{ $reservations->lastPage() }}
                </span>

                @if($reservations->hasMorePages())
                    <a href="{{ $reservations->nextPageUrl() }}"
                       class="rv-page-btn"
                       aria-label="Next page">
                        <i data-lucide="chevron-right"></i>
                    </a>
                @else
                    <span class="rv-page-btn rv-disabled">
                        <i data-lucide="chevron-right"></i>
                    </span>
                @endif

            </div>

        </div>

    @else

        {{-- Empty State --}}

        <div class="rv-empty">

            <div class="rv-empty-icon">
                <i data-lucide="calendar-days"></i>
            </div>

            @if($search || $status || $roomId)

                <h3>No Reservations Found</h3>

                <p>
                    Try adjusting your search or filter.
                </p>

                <a href="{{ route('admin.reservations.index') }}"
                   class="rv-secondary-btn">
                    Clear Filters
                </a>

            @else

                <h3>No Reservations Yet</h3>

                <p>
                    Your guest reservations will appear here.
                    Start by adding your first reservation.
                </p>

                <a href="{{ route('admin.reservations.create') }}"
                   class="rv-primary-btn">
                    <i data-lucide="plus"></i>
                    Add Reservation
                </a>

            @endif

        </div>

    @endif

</div>

@endsection
