@extends('admin.layouts.app')

@section('title', 'Guest Management')
@section('page', 'Guests')

@section('content')

<link rel="stylesheet" href="{{ asset('css/guests.css') }}">

<div class="page-heading">

    <div>
        <span class="eyebrow">BOOKING MANAGEMENT</span>

        <h1>Guest Management</h1>

        <p class="page-description">
            Manage guest information and reservation history.
        </p>
    </div>

</div>

{{-- Success Message --}}

@if(session('success'))

    <div class="gs-alert gs-alert-success">
        <i data-lucide="check-circle"></i>
        {{ session('success') }}
    </div>

@endif

{{-- Guest Statistics --}}

<div class="gs-stats-grid">

    <div class="gs-stat-card">

        <div class="gs-stat-icon">
            <i data-lucide="users"></i>
        </div>

        <div>
            <p>Total Guests</p>
            <h2>{{ $totalGuests }}</h2>
            <small>All guest records</small>
        </div>

    </div>

    <div class="gs-stat-card">

        <div class="gs-stat-icon gs-icon-gold">
            <i data-lucide="calendar-check"></i>
        </div>

        <div>
            <p>Guests with Reservations</p>
            <h2>{{ $guestsWithReservations }}</h2>
            <small>Guests with booking history</small>
        </div>

    </div>

    <div class="gs-stat-card">

        <div class="gs-stat-icon gs-icon-green">
            <i data-lucide="bed-double"></i>
        </div>

        <div>
            <p>Currently Staying</p>
            <h2>{{ $currentlyStaying }}</h2>
            <small>Checked-in guests</small>
        </div>

    </div>

</div>

{{-- Guest Directory --}}

<section class="gs-panel">

    <div class="gs-panel-heading">

        <div>

            <h2>Guest Directory</h2>

            <p>
                View and manage guest information.
            </p>

        </div>

        <span class="gs-result-count">
            {{ $guests->total() }} Guest Records
        </span>

    </div>

    {{-- Search Form --}}

    <form action="{{ route('admin.guests.index') }}"
          method="GET"
          class="gs-filter-form">

        <div class="gs-search">

            <i data-lucide="search"></i>

            <input type="text"
                   name="search"
                   value="{{ $search }}"
                   placeholder="Search name, email, phone or country...">

        </div>

        <button type="submit"
                class="gs-primary-btn">

            <i data-lucide="search"></i>
            Search

        </button>

        @if($search)

            <a href="{{ route('admin.guests.index') }}"
               class="gs-secondary-btn">

                <i data-lucide="rotate-ccw"></i>
                Reset

            </a>

        @endif

    </form>

    @if($guests->count() > 0)

        <div class="gs-table-wrapper">

            <table class="gs-table">

                <thead>

                    <tr>
                        <th>Guest Name</th>
                        <th>Contact Information</th>
                        <th>Country</th>
                        <th>Reservations</th>
                        <th>Registered Date</th>
                        <th>Actions</th>
                    </tr>

                </thead>

                <tbody>

                    @foreach($guests as $guest)

                        <tr>

                            {{-- Guest Name --}}

                            <td>

                                <div class="gs-guest">

                                    <div class="gs-avatar">

                                        {{ mb_strtoupper(mb_substr($guest->full_name, 0, 1)) }}

                                    </div>

                                    <div>

                                        <strong class="gs-guest-name">
                                            {{ $guest->full_name }}
                                        </strong>

                                        <small class="gs-subtext">

                                            Guest #{{ str_pad($guest->id, 4, '0', STR_PAD_LEFT) }}

                                        </small>

                                    </div>

                                </div>

                            </td>

                            {{-- Contact Information --}}

                            <td>

                                <div class="gs-contact">

                                    <div>

                                        <i data-lucide="mail"></i>

                                        <span>
                                            {{ $guest->email }}
                                        </span>

                                    </div>

                                    <div>

                                        <i data-lucide="phone"></i>

                                        <span>
                                            {{ $guest->phone }}
                                        </span>

                                    </div>

                                </div>

                            </td>

                            {{-- Country --}}

                            <td>

                                <div class="gs-country">

                                    <i data-lucide="globe"></i>

                                    <span>
                                        {{ $guest->country ?: 'Not specified' }}
                                    </span>

                                </div>

                            </td>

                            {{-- Total Reservations --}}

                            <td>

                                <span class="gs-booking-count">

                                    <i data-lucide="calendar-days"></i>

                                    {{ $guest->reservations_count }}

                                    {{ $guest->reservations_count == 1 ? 'Booking' : 'Bookings' }}

                                </span>

                            </td>

                            {{-- Registered Date --}}

<td>

    @php
        $localRegisteredDate = $guest->created_at
            ->copy()
            ->setTimezone('Asia/Makassar');
    @endphp

    <span class="gs-date">

        {{ $localRegisteredDate->format('d M Y') }}

    </span>

    <small class="gs-subtext">

        {{ $localRegisteredDate->format('H:i') }} WITA

    </small>

</td>

                            {{-- Actions --}}

                            <td>

                                <div class="gs-actions">

                                    <a href="{{ route('admin.guests.show', $guest) }}"
                                       class="gs-action-btn"
                                       title="View Guest"
                                       aria-label="View Guest">

                                        <i data-lucide="eye"></i>

                                    </a>

                                    <a href="{{ route('admin.guests.edit', $guest) }}"
                                       class="gs-action-btn"
                                       title="Edit Guest"
                                       aria-label="Edit Guest">

                                        <i data-lucide="pencil"></i>

                                    </a>

                                </div>

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}

        <div class="gs-pagination">

            <p>

                Showing {{ $guests->firstItem() }}

                to {{ $guests->lastItem() }}

                of {{ $guests->total() }} guests

            </p>

            <div class="gs-pagination-buttons">

                @if($guests->onFirstPage())

                    <span class="gs-page-btn gs-page-disabled">

                        <i data-lucide="chevron-left"></i>

                        Previous

                    </span>

                @else

                    <a href="{{ $guests->previousPageUrl() }}"
                       class="gs-page-btn">

                        <i data-lucide="chevron-left"></i>

                        Previous

                    </a>

                @endif

                <span class="gs-page-number">

                    {{ $guests->currentPage() }}

                    /

                    {{ $guests->lastPage() }}

                </span>

                @if($guests->hasMorePages())

                    <a href="{{ $guests->nextPageUrl() }}"
                       class="gs-page-btn">

                        Next

                        <i data-lucide="chevron-right"></i>

                    </a>

                @else

                    <span class="gs-page-btn gs-page-disabled">

                        Next

                        <i data-lucide="chevron-right"></i>

                    </span>

                @endif

            </div>

        </div>

    @else

        {{-- Empty State --}}

        <div class="gs-empty">

            <div class="gs-empty-icon">

                <i data-lucide="users"></i>

            </div>

            @if($search)

                <h3>No Guests Found</h3>

                <p>
                    No guests match your search.
                    Try using different keywords.
                </p>

                <a href="{{ route('admin.guests.index') }}"
                   class="gs-secondary-btn">

                    Clear Search

                </a>

            @else

                <h3>No Guests Yet</h3>

                <p>
                    Guest information will appear here
                    when a reservation is created.
                </p>

                <a href="{{ route('admin.reservations.create') }}"
                   class="gs-primary-btn">

                    <i data-lucide="plus"></i>

                    Add Reservation

                </a>

            @endif

        </div>

    @endif

</section>

{{-- Guest Information Note --}}

<div class="gs-information">

    <div class="gs-information-icon">

        <i data-lucide="info"></i>

    </div>

    <div>

        <h3>About Guest Management</h3>

        <p>
            Guest records are automatically created when a
            reservation is submitted. You can view and update
            guest information and access their reservation history.
        </p>

        <p>
            Guest records are retained to preserve reservation
            history.
        </p>

    </div>

</div>

@endsection
