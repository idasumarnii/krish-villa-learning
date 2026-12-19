@extends('admin.layouts.app')

@section('title', 'Guest Details')
@section('page', 'Guests / Details')

@section('content')

<link rel="stylesheet" href="{{ asset('css/guests.css') }}">

<div class="page-heading">

    <div>
        <span class="eyebrow">BOOKING MANAGEMENT</span>

        <h1>Guest Details</h1>

        <p class="page-description">
            View guest information and reservation history.
        </p>
    </div>

    <div class="gs-detail-actions">

        <a href="{{ route('admin.guests.index') }}"
           class="gs-secondary-btn">

            <i data-lucide="arrow-left"></i>
            Back to Guests

        </a>

        <a href="{{ route('admin.guests.edit', $guest) }}"
           class="gs-primary-btn">

            <i data-lucide="pencil"></i>
            Edit Guest

        </a>

    </div>

</div>

@if(session('success'))

    <div class="gs-alert gs-alert-success">

        <i data-lucide="check-circle"></i>

        {{ session('success') }}

    </div>

@endif

{{-- Guest Profile --}}

<section class="gs-profile-card">

    <div class="gs-profile-avatar">

        {{ mb_strtoupper(mb_substr($guest->full_name, 0, 1)) }}

    </div>

    <div class="gs-profile-name">

        <span class="eyebrow">GUEST PROFILE</span>

        <h2>{{ $guest->full_name }}</h2>

        <p>
            Guest #{{ str_pad($guest->id, 4, '0', STR_PAD_LEFT) }}
        </p>

    </div>

    <div class="gs-profile-registered">

        <i data-lucide="calendar"></i>

        <div>

            <small>Registered Since</small>

            <strong>
               {{ $guest->created_at->copy()
    ->setTimezone('Asia/Makassar')
    ->format('d M Y, H:i') }} WITA
            </strong>

        </div>

    </div>

</section>

{{-- Guest Information --}}

<div class="gs-detail-grid">

    <section class="gs-detail-section">

        <div class="gs-detail-heading">

            <div class="gs-detail-icon">

                <i data-lucide="user-round"></i>

            </div>

            <div>

                <h2>Personal Information</h2>

                <p>Guest identity and contact details.</p>

            </div>

        </div>

        <div class="gs-detail-fields">

            <div class="gs-detail-field">

                <span>Full Name</span>

                <strong>{{ $guest->full_name }}</strong>

            </div>

            <div class="gs-detail-field">

                <span>Country</span>

                <strong>
                    {{ $guest->country ?: 'Not specified' }}
                </strong>

            </div>

            <div class="gs-detail-field">

                <span>Email Address</span>

                <strong>{{ $guest->email }}</strong>

            </div>

            <div class="gs-detail-field">

                <span>Phone Number</span>

                <strong>{{ $guest->phone }}</strong>

            </div>

        </div>

    </section>

    {{-- Reservation Summary --}}

    <section class="gs-detail-section">

        <div class="gs-detail-heading">

            <div class="gs-detail-icon">

                <i data-lucide="calendar-check"></i>

            </div>

            <div>

                <h2>Reservation Summary</h2>

                <p>Overview of guest booking activity.</p>

            </div>

        </div>

        <div class="gs-summary-row">

            <span>Total Reservations</span>

            <strong>
                {{ $guest->reservations->count() }}
            </strong>

        </div>

        <div class="gs-summary-row">

            <span>Active Reservations</span>

            <strong>
                {{ $guest->reservations->whereIn('status', [
                    'confirmed',
                    'checked_in'
                ])->count() }}
            </strong>

        </div>

        <div class="gs-summary-row">

            <span>Completed Stays</span>

            <strong>
                {{ $guest->reservations->where('status', 'checked_out')->count() }}
            </strong>

        </div>

        <div class="gs-summary-row">

            <span>Cancelled Reservations</span>

            <strong>
                {{ $guest->reservations->where('status', 'cancelled')->count() }}
            </strong>

        </div>

    </section>

</div>

{{-- Reservation History --}}

<section class="gs-panel">

    <div class="gs-panel-heading">

        <div>

            <h2>Reservation History</h2>

            <p>
                All reservations associated with this guest.
            </p>

        </div>

        <span class="gs-result-count">

            {{ $guest->reservations->count() }} Reservations

        </span>

    </div>

    @if($guest->reservations->isNotEmpty())

        <div class="gs-table-wrapper">

            <table class="gs-table">

                <thead>

                    <tr>

                        <th>Booking Code</th>
                        <th>Room Unit</th>
                        <th>Stay Period</th>
                        <th>Total Amount</th>
                        <th>Reservation Status</th>
                        <th>Payment Status</th>
                        <th>Action</th>

                    </tr>

                </thead>

                <tbody>

                    @foreach($guest->reservations as $reservation)

                        <tr>

                            <td>

                                <strong class="gs-guest-name">

                                    {{ $reservation->booking_code }}

                                </strong>

                                <small class="gs-subtext">

                                 {{ $reservation->created_at->copy()
    ->setTimezone('Asia/Makassar')
    ->format('d M Y, H:i') }} WITA

                                </small>

                            </td>

                            <td>

                                <strong class="gs-guest-name">

                                    {{ $reservation->room->room_name }}

                                </strong>

                                <small class="gs-subtext">

                                    {{ $reservation->room->roomType->name }}

                                </small>

                            </td>

                            <td>

                                <span class="gs-date">

                                    {{ $reservation->check_in->format('d M Y') }}

                                </span>

                                <small class="gs-subtext">

                                    to {{ $reservation->check_out->format('d M Y') }}

                                </small>

                            </td>

                            <td>

                                <strong class="gs-guest-name">

                                    IDR {{ number_format(
                                        $reservation->total_price,
                                        0,
                                        ',',
                                        '.'
                                    ) }}

                                </strong>

                            </td>

                            <td>

                                <span class="gs-status gs-status-{{ $reservation->status }}">

                                    {{ ucwords(str_replace(
                                        '_',
                                        ' ',
                                        $reservation->status
                                    )) }}

                                </span>

                            </td>

                            <td>

                                @php
                                    $paymentStatus = $reservation->payment?->payment_status;
                                @endphp

                                <span class="gs-status gs-payment-{{ $paymentStatus ?? 'unrecorded' }}">

                                  {{ $reservation->payment?->status_label ?? 'Not Recorded' }}

                                </span>

                            </td>

                            <td>

                                <a href="{{ route('admin.reservations.show', $reservation) }}"
                                   class="gs-action-btn"
                                   title="View Reservation"
                                   aria-label="View Reservation">

                                    <i data-lucide="eye"></i>

                                </a>

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    @else

        <div class="gs-empty">

            <div class="gs-empty-icon">

                <i data-lucide="calendar-days"></i>

            </div>

            <h3>No Reservation History</h3>

            <p>
                This guest does not have any reservation records.
            </p>

        </div>

    @endif

</section>

<div class="gs-detail-footer">

    <i data-lucide="clock"></i>

    Last updated:
   {{ $guest->updated_at->copy()
    ->setTimezone('Asia/Makassar')
    ->format('d M Y, H:i') }} WITA

</div>

@endsection
