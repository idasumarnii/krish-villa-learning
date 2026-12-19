@extends('admin.layouts.app')

@section('title', 'Room Availability')
@section('page', 'Availability')

@section('content')

<link rel="stylesheet" href="{{ asset('css/availability.css') }}">

<div class="page-heading">

    <div>
        <span class="eyebrow">BOOKING MANAGEMENT</span>

        <h1>Room Availability</h1>

        <p class="page-description">
            Monitor room availability and upcoming reservations.
        </p>
    </div>

    <a href="{{ route('admin.reservations.create') }}"
       class="av-primary-btn">

        <i data-lucide="plus"></i>
        Add Reservation

    </a>

</div>

{{-- Availability Statistics --}}

<div class="av-stats-grid">

    <div class="av-stat-card">

        <div class="av-stat-icon">
            <i data-lucide="bed-double"></i>
        </div>

        <div>
            <p>Total Rooms</p>
            <h2>{{ $totalRooms }}</h2>
            <small>All room units</small>
        </div>

    </div>

    <div class="av-stat-card">

        <div class="av-stat-icon av-icon-green">
            <i data-lucide="calendar-check"></i>
        </div>

        <div>
            <p>Available Today</p>
            <h2>{{ $availableToday }}</h2>
            <small>Ready for reservation</small>
        </div>

    </div>

    <div class="av-stat-card">

        <div class="av-stat-icon av-icon-gold">
            <i data-lucide="calendar-days"></i>
        </div>

        <div>
            <p>Booked Today</p>
            <h2>{{ $bookedToday }}</h2>
            <small>Active room reservations</small>
        </div>

    </div>

    <div class="av-stat-card">

        <div class="av-stat-icon av-icon-gray">
            <i data-lucide="wrench"></i>
        </div>

        <div>
            <p>Unavailable Rooms</p>
            <h2>{{ $unavailableRooms }}</h2>
            <small>Maintenance or inactive</small>
        </div>

    </div>

</div>

{{-- Calendar Panel --}}

<section class="av-calendar-panel">

    <div class="av-calendar-header">

        <div>

            <h2>Availability Calendar</h2>

            <p>
                View room reservations by date.
            </p>

        </div>

        <div class="av-calendar-navigation">

            <a href="{{ route('admin.availability.index', ['month' => $previousMonth]) }}"
               class="av-nav-btn"
               title="Previous month">

                <i data-lucide="chevron-left"></i>

            </a>

            <form action="{{ route('admin.availability.index') }}"
                  method="GET"
                  class="av-month-form">

                <input type="month"
                       name="month"
                       aria-label="Select calendar month"
                       value="{{ $selectedMonth->format('Y-m') }}"
                       onchange="this.form.submit()">

            </form>

            <a href="{{ route('admin.availability.index', ['month' => $nextMonth]) }}"
               class="av-nav-btn"
               title="Next month">

                <i data-lucide="chevron-right"></i>

            </a>

            <a href="{{ route('admin.availability.index') }}"
               class="av-today-btn">

                Today

            </a>

        </div>

    </div>

    <div class="av-month-heading">

        <div>
            <i data-lucide="calendar"></i>

            <h3>
                {{ $selectedMonth->format('F Y') }}
            </h3>
        </div>

        <span>
            {{ $rooms->count() }} Room Units
        </span>

    </div>

    {{-- Calendar Table --}}

    <div class="av-calendar-scroll">

        <table class="av-calendar-table">

            <thead>

                <tr>

                    <th class="av-room-column">
                        Room Unit
                    </th>

                    @foreach($dates as $date)

                        <th class="
                            av-date-column
                            {{ $date->isSameDay($today) ? 'av-current-date' : '' }}
                            {{ $date->isWeekend() ? 'av-weekend' : '' }}
                        ">

                            <span class="av-day-name">
                                {{ $date->format('D') }}
                            </span>

                            <strong class="av-day-number">
                                {{ $date->format('d') }}
                            </strong>

                        </th>

                    @endforeach

                </tr>

            </thead>

            <tbody>

                @forelse($rooms as $room)

                    <tr>

                        {{-- Room Information --}}

                        <td class="av-room-column">

                            <div class="av-room-info">

                                <strong>
                                    {{ $room->room_name }}
                                </strong>

                                <span>
                                    {{ $room->roomType->name }}
                                </span>

                                <small class="av-room-status">

                                    <span class="av-room-dot av-dot-{{ $room->status }}"></span>

                                    {{ ucfirst($room->status) }}

                                </small>

                            </div>

                        </td>

                        {{-- Daily Availability --}}

                        @php
                            $dateList = $dates->values();
                        @endphp

                        @for($i = 0; $i < $dateList->count(); $i++)

                            @php

                                $date = $dateList[$i];

                                $cell = $calendar[$room->id][$date->toDateString()];

                                $reservation = $cell['reservation'];

                                $status = $cell['status'];

                                $span = 1;

                                if ($reservation) {

                                    for (
                                        $j = $i + 1;
                                        $j < $dateList->count();
                                        $j++
                                    ) {

                                        $nextCell = $calendar[$room->id][
                                            $dateList[$j]->toDateString()
                                        ];

                                        if (
                                            $nextCell['reservation']?->id
                                            === $reservation->id
                                        ) {

                                            $span++;

                                        } else {

                                            break;

                                        }

                                    }

                                }

                            @endphp

                            <td colspan="{{ $span }}"
                                class="
                                    av-calendar-cell
                                    av-cell-{{ $status }}
                                    {{ $date->isSameDay($today) ? 'av-cell-today' : '' }}
                                ">

                                @if($reservation)

                                    <a href="{{ route('admin.reservations.show', $reservation) }}"
                                       class="av-booking av-booking-{{ $status }}"
                                       title="{{ $reservation->guest->full_name }} | {{ $reservation->booking_code }} | {{ $reservation->check_in->format('d M Y') }} - {{ $reservation->check_out->format('d M Y') }}">

                                        <strong>
                                            {{ $reservation->guest->full_name }}
                                        </strong>

                                        <small>
                                            {{ ucwords(str_replace('_', ' ', $status)) }}
                                        </small>

                                    </a>

                                @elseif($status === 'maintenance')

                                    <div class="av-blocked-cell"
                                         title="Under Maintenance">

                                        <i data-lucide="wrench"></i>

                                    </div>

                                @elseif($status === 'inactive')

                                    <div class="av-blocked-cell"
                                         title="Inactive Room">

                                        <i data-lucide="ban"></i>

                                    </div>

                                @else

                                    <div class="av-available-cell"
                                         title="{{ $room->room_name }} - Available on {{ $date->format('d M Y') }}">

                                        <span></span>

                                    </div>

                                @endif

                            </td>

                            @php
                                $i += $span - 1;
                            @endphp

                        @endfor

                    </tr>

                @empty

                    <tr>

                        <td colspan="{{ $dates->count() + 1 }}"
                            class="av-empty">

                            <i data-lucide="bed-double"></i>

                            <h3>No Rooms Available</h3>

                            <p>
                                Add room units to display
                                the availability calendar.
                            </p>

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{-- Calendar Legend --}}

    <div class="av-calendar-legend">

        <span class="av-legend-title">
            Calendar Legend
        </span>

        <div class="av-legend-item">

            <span class="av-legend-color av-legend-available"></span>

            Available

        </div>

        <div class="av-legend-item">

            <span class="av-legend-color av-legend-confirmed"></span>

            Confirmed

        </div>

        <div class="av-legend-item">

            <span class="av-legend-color av-legend-checked-in"></span>

            Checked In

        </div>

        <div class="av-legend-item">

            <span class="av-legend-color av-legend-checked-out"></span>

            Checked Out

        </div>

        <div class="av-legend-item">

            <span class="av-legend-color av-legend-maintenance"></span>

            Maintenance

        </div>

        <div class="av-legend-item">

            <span class="av-legend-color av-legend-inactive"></span>

            Inactive

        </div>

    </div>

</section>

{{-- Calendar Information --}}

<div class="av-information">

    <div class="av-information-icon">
        <i data-lucide="info"></i>
    </div>

    <div>

        <h3>About Room Availability</h3>

        <p>
            Room availability is automatically updated based on
            reservation dates, reservation status, and room status.
            Confirmed, checked-in, and checked-out reservations are
            shown on the calendar with distinct colors, while only
            confirmed and checked-in reservations block room availability.
        </p>

        <p>
            Click a reservation on the calendar to view
            its booking details.
        </p>

    </div>

</div>

@endsection
