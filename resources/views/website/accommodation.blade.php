
@extends('website.layouts.app')

@section('title', 'Accommodation | Krish Villa Ubud')

@section('content')

@php
    $today = now('Asia/Makassar')->toDateString();
    $tomorrow = now('Asia/Makassar')->addDay()->toDateString();
@endphp

<section class="accommodation-page">

    <div class="about-pattern"></div>

    <div class="website-container">

        {{-- ========================================
             ACCOMMODATION SEARCH FORM
        ======================================== --}}

        <form class="availability-summary accommodation-search-form"
              id="accommodationSearchForm"
              action="{{ route('website.accommodation') }}"
              method="GET">


{{-- Check-in --}}

<div class="summary-item">

    <i data-lucide="calendar-days"></i>

    <div class="summary-field">

        <label for="accommodationCheckIn">
            CHECK-IN
        </label>

        <input type="date"
               id="accommodationCheckIn"
               name="check_in"
               value="{{ old('check_in', $today) }}"
               min="{{ $today }}"
               required>

    </div>

</div>

{{-- Check-out --}}

<div class="summary-item">

    <i data-lucide="calendar-days"></i>

    <div class="summary-field">

        <label for="accommodationCheckOut">
            CHECK-OUT
        </label>

        <input type="date"
               id="accommodationCheckOut"
               name="check_out"
               value="{{ old('check_out', $tomorrow) }}"
               min="{{ $tomorrow }}"
               max="{{ now('Asia/Makassar')->addDays(30)->toDateString() }}"
               required>

    </div>

</div>

            {{-- Guests --}}

            <div class="summary-item">

                <i data-lucide="users"></i>

                <div class="summary-field">

                    <label for="accommodationGuests">
                        GUESTS
                    </label>

                    <select name="guests"
                            id="accommodationGuests"
                            required>

                        <option value="1"
                            @selected(old('guests', 2) == 1)>
                            1 Guest
                        </option>

                        <option value="2"
                            @selected(old('guests', 2) == 2)>
                            2 Guests
                        </option>

                    </select>

                </div>

            </div>

            {{-- Length of Stay --}}

            <div class="summary-item">

                <i data-lucide="moon"></i>

                <div class="summary-field">

                    <span>LENGTH OF STAY</span>

                    <strong id="accommodationNightCount">
                        1 Night
                    </strong>

                </div>

            </div>

            {{-- Search Button --}}

            <button type="submit"
                    class="modify-search">

                Check Availability

                <i data-lucide="arrow-up-right"></i>

            </button>

        </form>

        {{-- Validation Errors --}}

        @if($errors->any())

            <div class="availability-search-errors"
                 role="alert">

                @foreach($errors->all() as $error)

                    <p>{{ $error }}</p>

                @endforeach

            </div>

        @endif


        {{-- ========================================
             ROOM TYPES
        ======================================== --}}

        @forelse($roomTypes as $roomType)

            @php

                $primaryImage = $roomType->images->first();

                $facilities = $roomType->rooms
                    ->flatMap(fn($room) => $room->facilities)
                    ->unique('id')
                    ->values();

                $roomFacilities = $facilities
                    ->whereIn('category', ['property', 'amenity']);

            @endphp

            <article
                class="accommodation-row"
                id="room-type-{{ $roomType->id }}">

                {{-- Room Image --}}

                <div class="accommodation-image">

                    @if($primaryImage)

                        <img
                            src="{{ asset('storage/' . $primaryImage->image_path) }}"
                            alt="{{ $roomType->name }}"
                            loading="lazy">

                    @else

                        <div class="accommodation-no-image">

                            <i data-lucide="image"></i>

                            <span>No image available</span>

                        </div>

                    @endif

                </div>

                {{-- Room Information --}}

                <div class="accommodation-content">

                    <h2>{{ $roomType->name }}</h2>

                    <div class="accommodation-content-divider"></div>

                    <div class="accommodation-meta">

                        <span>

                            <i data-lucide="users"></i>

                            Up to {{ $roomType->capacity }} guests

                        </span>

                        <span>

                            <i data-lucide="bed-double"></i>

                            Room {{ $roomType->rooms->pluck('room_name')->implode(', ') }}

                        </span>

                    </div>

                    {{-- Description --}}

                    @if($roomType->description)

                        <div class="accommodation-description">

                            @foreach(preg_split('/\R+/', trim($roomType->description), -1, PREG_SPLIT_NO_EMPTY) as $paragraph)

                                <p>{{ $paragraph }}</p>

                            @endforeach

                        </div>

                    @endif

                    {{-- Facilities --}}

                    @if($roomFacilities->isNotEmpty())

                        <div class="accommodation-facilities">

                            <h3>Room Facilities & Amenities</h3>

                            <div class="accommodation-facility-grid">

                                @foreach($roomFacilities as $facility)

                                    <div class="accommodation-facility-item">

                                        <i data-lucide="check"></i>

                                        <span>{{ $facility->name }}</span>

                                    </div>

                                @endforeach

                            </div>

                        </div>

                    @endif

                    {{-- Room Price --}}

                    <div class="accommodation-bottom">

                        <div class="accommodation-price">

                            <span class="accommodation-rate-label">
                                ROOM ONLY
                            </span>

                            <div>

                                <strong>

                                    IDR {{ number_format($roomType->price, 0, ',', '.') }}

                                </strong>

                                <span>/ night</span>

                            </div>

                        </div>

                    </div>

                </div>

            </article>

        @empty

            <div class="accommodation-empty">

                <i data-lucide="bed-double"></i>

                <h2>No Accommodation Available</h2>

                <p>Please check back later.</p>

            </div>

        @endforelse

    </div>

</section>

@endsection


@push('scripts')

<script>

document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById(
        'accommodationSearchForm'
    );

    const checkIn = document.getElementById(
        'accommodationCheckIn'
    );

    const checkOut = document.getElementById(
        'accommodationCheckOut'
    );

    const nightCount = document.getElementById(
        'accommodationNightCount'
    );

    if (!form || !checkIn || !checkOut || !nightCount) return;

    const MAX_STAY_NIGHTS = 30;


    // Add days without timezone differences

    function addDays(date, days) {

        const result = new Date(date + 'T00:00:00Z');

        result.setUTCDate(
            result.getUTCDate() + days
        );

        return result.toISOString().slice(0, 10);

    }


    // Update checkout limits and length of stay

    function updateStayDates() {

        if (!checkIn.value) {

            nightCount.textContent = 'Select dates';

            return;

        }

        const minimumCheckout = addDays(
            checkIn.value,
            1
        );

        const maximumCheckout = addDays(
            checkIn.value,
            MAX_STAY_NIGHTS
        );

        checkOut.min = minimumCheckout;
        checkOut.max = maximumCheckout;

        if (
            !checkOut.value ||
            checkOut.value < minimumCheckout
        ) {

            checkOut.value = minimumCheckout;

        } else if (
            checkOut.value > maximumCheckout
        ) {

            checkOut.value = maximumCheckout;

        }

        const nights = Math.round(
            (
                Date.parse(checkOut.value + 'T00:00:00Z') -
                Date.parse(checkIn.value + 'T00:00:00Z')
            ) / 86400000
        );

        nightCount.textContent =
            `${nights} ${nights === 1 ? 'Night' : 'Nights'}`;

    }


    // Listen for date changes

    checkIn.addEventListener(
        'change',
        updateStayDates
    );

    checkOut.addEventListener(
        'change',
        updateStayDates
    );


    // Open date picker

    [checkIn, checkOut].forEach(function (input) {

        input.addEventListener('click', function () {

            if (typeof input.showPicker === 'function') {

                try {

                    input.showPicker();

                } catch (error) {

                    // Keep browser default date picker.

                }

            }

        });

    });


    // Initialize date limits

    updateStayDates();

});

</script>

@endpush


