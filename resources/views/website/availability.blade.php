@extends('website.layouts.app')

@section('title', 'Available Rooms | Krish Villa Ubud')

@section('content')

{{-- Availability Page Heading --}}

<section class="availability-hero">

    <div class="website-container">

        <span class="section-eyebrow">
            YOUR JOURNEY BEGINS HERE
        </span>

        <h1>Find Your Sanctuary</h1>

        <p>
            Discover your perfect stay at Krish Villa Ubud.
        </p>

    </div>

</section>


{{-- Availability Results --}}

<section class="availability-section">

    <div class="website-container">


{{-- Booking Search Form --}}

<form class="availability-summary availability-search-form"
      id="availabilitySearchForm"
      action="{{ route('website.accommodation') }}"
      method="GET">

    {{-- Check-in --}}

    <div class="summary-item">

        <i data-lucide="calendar-days"></i>

        <div class="summary-field">

            <label for="searchCheckIn">CHECK-IN</label>

            <input type="date"
                   id="searchCheckIn"
                   name="check_in"
                   value="{{ $checkIn }}"
                   min="{{ now('Asia/Makassar')->toDateString() }}"
                   required>

        </div>

    </div>

    {{-- Check-out --}}

    <div class="summary-item">

        <i data-lucide="calendar-days"></i>

        <div class="summary-field">

            <label for="searchCheckOut">CHECK-OUT</label>

            <input type="date"
                id="searchCheckOut"
                name="check_out"
                value="{{ $checkOut }}"
                min="{{ \Carbon\Carbon::parse($checkIn)->addDay()->toDateString() }}"
                max="{{ \Carbon\Carbon::parse($checkIn)->addDays(30)->toDateString() }}"
                required>

        </div>

    </div>

    {{-- Guests --}}

    <div class="summary-item">

        <i data-lucide="users"></i>

        <div class="summary-field">

            <label for="searchGuests">GUESTS</label>

            <select name="guests"
                    id="searchGuests"
                    required>

                <option value="1"
                    @selected($guests == 1)>
                    1 Guest
                </option>

                <option value="2"
                    @selected($guests == 2)>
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

            <strong id="searchNightCount">
                {{ $nights }}
                {{ $nights == 1 ? 'Night' : 'Nights' }}
            </strong>

        </div>

    </div>

    {{-- Search Button --}}

    <button type="submit" class="modify-search">

        Check Availability

        <i data-lucide="arrow-up-right"></i>

    </button>

</form>

@if($errors->any())

    <div class="availability-search-errors" role="alert">

        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach

    </div>

@endif

<p id="searchDatesNotice"
   class="availability-search-notice"
   role="status"
   hidden>

    Click Check Availability to update the room results.

</p>

        {{-- Results Heading --}}

        <div class="availability-results-heading">

            <div>

                <span class="section-eyebrow">
                    YOUR ACCOMMODATION
                </span>

                <h2>Available Rooms</h2>

            </div>

            <p>
                {{ $availableRooms->count() }}
                {{ $availableRooms->count() == 1 ? 'room' : 'rooms' }}
                available
            </p>

        </div>


        {{-- Room Cards --}}

        <div class="available-room-list">

            @forelse($availableRooms as $room)

                @php

                    $roomType = $room->roomType;

                    $primaryImage = $roomType->images
                        ->firstWhere('is_primary', true)
                        ?? $roomType->images->first();

                    $totalPrice = $roomType->price * $nights;

                @endphp

                <article class="available-room-card">

                    {{-- Room Image --}}

                    <div class="available-room-image">

                        @if($primaryImage)

                            <img
                                src="{{ asset('storage/' . $primaryImage->image_path) }}"
                                alt="{{ $room->room_name }}"
                                loading="lazy">

                        @else

                            <div class="room-image-placeholder">

                                <i data-lucide="image"></i>

                                <span>Room photo coming soon</span>

                            </div>

                        @endif

                        <span class="room-available-label">
                            Available
                        </span>

                    </div>


                    {{-- Room Information --}}

                    <div class="available-room-content">

                        <span class="room-type-label">
                            {{ $roomType->name }}
                        </span>

                        <h3>{{ $room->room_name }}</h3>

                        <div class="available-room-capacity">

                            <i data-lucide="users"></i>

                            <span>
                                Up to {{ $roomType->capacity }} guests
                            </span>

                        </div>

                        <p class="available-room-description">

                            {{ $roomType->description }}

                        </p>



                      {{-- Room Facilities & Additional Services --}}

@php

    $includedFacilities = $room->facilities
        ->whereIn('category', ['property', 'amenity']);

    $additionalServices = $room->facilities
        ->where('category', 'service');

@endphp


{{-- Included Facilities --}}

@if($includedFacilities->isNotEmpty())

    <div class="room-feature-group">

        <h4>Room Facilities & Amenities</h4>

        <div class="available-room-facilities">

            @foreach($includedFacilities as $facility)

                <span>

                    <i data-lucide="check"></i>

                    {{ $facility->name }}

                </span>

            @endforeach

        </div>

    </div>

@endif


{{-- Additional Services --}}

@if($additionalServices->isNotEmpty())

    <div class="room-feature-group additional-services">

        <h4>Additional Services</h4>

        <p class="service-note">
            Available upon request at an additional charge.
        </p>

        <div class="available-room-facilities">

            @foreach($additionalServices as $service)

                <span>

                    <i data-lucide="plus"></i>

                    {{ $service->name }}

                </span>

            @endforeach

        </div>

    </div>

@endif


                     {{-- Availability Calendar --}}

        <button type="button"
        class="room-calendar-btn"
        data-calendar-url="{{ route('website.availability.calendar', $room->id) }}"
        data-room-id="{{ $room->id }}"
        data-booking-url="{{ route('website.booking.create', $room->id) }}"
        data-room-name="{{ $room->room_name }}"
        data-price="{{ $roomType->price }}"
        data-guests="{{ $guests }}"
        data-check-in="{{ $checkIn }}"
        data-check-out="{{ $checkOut }}"
        data-month="{{ \Carbon\Carbon::parse($checkIn)->format('Y-m') }}"
        aria-haspopup="dialog"
        aria-controls="roomCalendarModal"
        disabled>

    <i data-lucide="calendar-days"></i>

    View Availability Calendar

</button>

                        {{-- Room Pricing --}}

                        <div class="available-room-bottom">

                            <div class="available-room-pricing">

                            <p class="room-rate-label">ROOM ONLY</p>

                                <div class="room-nightly-price">

                                    IDR {{ number_format($roomType->price, 0, ',', '.') }}

                                    <span>/ night</span>

                                </div>

                                <p class="room-total-price">

                                    IDR {{ number_format($totalPrice, 0, ',', '.') }}

                                    for {{ $nights }}

                                    {{ $nights == 1 ? 'night' : 'nights' }}

                                </p>

                            </div>

                            <a href="{{ route('website.booking.create', [
    'room' => $room->id,
    'check_in' => \Carbon\Carbon::parse($checkIn)->format('Y-m-d'),
    'check_out' => \Carbon\Carbon::parse($checkOut)->format('Y-m-d'),
    'guests' => $guests
]) }}" class="room-book-btn">

    Book Now

    <i data-lucide="arrow-up-right"></i>

</a>

                        </div>

                    </div>

                </article>

            @empty

                {{-- No Available Rooms --}}

                <div class="no-available-rooms">

                    <i data-lucide="calendar-x"></i>

                    <h3>No Rooms Available</h3>

                    <p>
                        Unfortunately, there are no rooms
                        available for your selected dates.
                        Please try different dates or adjust
                        the number of guests.
                    </p>

                    <a href="#availabilitySearchForm"
                         class="website-btn">

                        Choose Different Dates

                        <i data-lucide="arrow-up-right"></i>

                    </a>

                </div>

            @endforelse

        </div>

    </div>

</section>

{{-- ========================================
     ROOM AVAILABILITY CALENDAR MODAL
========================================= --}}

<dialog class="room-calendar-modal"
        id="roomCalendarModal"
        aria-labelledby="calendarRoomName">

    <div class="room-calendar-panel">

        {{-- Calendar Header --}}

        <div class="room-calendar-header">

            <div>

                <span class="section-eyebrow">
                    PLAN YOUR STAY
                </span>

                <h2 id="calendarRoomName">
                    Room Availability
                </h2>

                <p>Availability Calendar</p>

            </div>

            <button type="button"
                    class="calendar-close-btn"
                    id="calendarClose"
                    aria-label="Close calendar">

                <i data-lucide="x"></i>

            </button>

        </div>

{{-- Selected Stay Dates --}}

<div class="calendar-stay-selection">

    <div class="calendar-stay-field">

        <span>CHECK-IN</span>

        <strong id="calendarCheckIn">
            Select date
        </strong>

    </div>

    <div class="calendar-stay-field">

        <span>CHECK-OUT</span>

        <strong id="calendarCheckOut">
            Select date
        </strong>

    </div>

</div>

<p class="calendar-selection-hint"
   id="calendarSelectionHint"
   aria-live="polite">

    Please select your check-in date.

</p>

        {{-- Month Navigation --}}

        <div class="calendar-navigation">

            <button type="button"
                    class="calendar-nav-btn"
                    id="calendarPrev"
                    aria-label="Previous month">

                <i data-lucide="chevron-left"></i>

            </button>

            <h3 id="calendarMonth"
                aria-live="polite"></h3>

            <button type="button"
                    class="calendar-nav-btn"
                    id="calendarNext"
                    aria-label="Next month">

                <i data-lucide="chevron-right"></i>

            </button>

        </div>


        {{-- Days of the Week --}}

        <div class="calendar-weekdays">

            <span>Mon</span>
            <span>Tue</span>
            <span>Wed</span>
            <span>Thu</span>
            <span>Fri</span>
            <span>Sat</span>
            <span>Sun</span>

        </div>


        {{-- Dynamic Calendar Dates --}}

        <div class="calendar-dates"
             id="calendarDates">

        </div>


        {{-- Loading & Error Message --}}

        <p class="calendar-message"
           id="calendarMessage"
           role="status"
           aria-live="polite">

        </p>


        {{-- Calendar Legend --}}

        <div class="calendar-legend">

            <div class="calendar-legend-item">

                <span class="legend-available">12</span>

                <span>Available</span>

            </div>

            <div class="calendar-legend-item">

                <span class="legend-unavailable">15</span>

                <span>Unavailable</span>

            </div>

        </div>

{{-- Selected Stay Summary --}}

<div class="calendar-stay-summary">

    <div class="calendar-stay-total">

        <span id="calendarNightCount">
            Select your stay dates
        </span>

        <strong id="calendarTotalPrice">
            —
        </strong>

        <small>Room only</small>

    </div>

    <button type="button"
            class="calendar-reset-btn"
            id="calendarReset">

        Reset

    </button>

</div>

<button type="button"
        class="calendar-continue-btn"
        id="calendarContinue"
        disabled>

    Continue Booking

    <i data-lucide="arrow-up-right"></i>

</button>

        {{-- Calendar Information --}}

        <p class="calendar-note">

            Crossed-out dates are unavailable.
            Availability is subject to change.

        </p>

    </div>

</dialog>

@endsection

@push('scripts')

<script>

document.addEventListener('DOMContentLoaded', function () {

    const modal = document.getElementById('roomCalendarModal');
    const roomName = document.getElementById('calendarRoomName');
    const monthLabel = document.getElementById('calendarMonth');
    const calendarDates = document.getElementById('calendarDates');
    const calendarMessage = document.getElementById('calendarMessage');

    const closeBtn = document.getElementById('calendarClose');
    const prevBtn = document.getElementById('calendarPrev');
    const nextBtn = document.getElementById('calendarNext');

    const checkInLabel = document.getElementById('calendarCheckIn');
    const checkOutLabel = document.getElementById('calendarCheckOut');
    const selectionHint = document.getElementById('calendarSelectionHint');

    const nightCount = document.getElementById('calendarNightCount');
    const totalPrice = document.getElementById('calendarTotalPrice');

    const resetBtn = document.getElementById('calendarReset');
    const continueBtn = document.getElementById('calendarContinue');

    const calendarButtons = document.querySelectorAll(
        '.room-calendar-btn'
    );

    if (!modal) return;

    let calendarUrl = '';
    let bookingUrl = '';
    let selectedRoomId = '';
    let selectedGuests = 2;
    let roomPrice = 0;

    let currentYear;
    let currentMonth;

    let selectedCheckIn = null;
    let selectedCheckOut = null;

    let today = '';
    let monthCache = new Map();
    let activeRequest = null;
    let isBusy = false;

    const MAX_NIGHTS = 30;

    // =====================================
    // DATE HELPERS
    // =====================================

    function formatDate(year, month, day) {

        return `${year}-${String(month + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;

    }

    function formatDisplayDate(date) {

        if (!date) return 'Select date';

        return new Date(date + 'T00:00:00Z')
            .toLocaleDateString('en-GB', {
                day: 'numeric',
                month: 'short',
                year: 'numeric',
                timeZone: 'UTC'
            });

    }

    function addDays(date, days) {

        const result = new Date(date + 'T00:00:00Z');

        result.setUTCDate(
            result.getUTCDate() + days
        );

        return result.toISOString().slice(0, 10);

    }

    function calculateNights(start, end) {

        return Math.round(
            (
                Date.parse(end + 'T00:00:00Z') -
                Date.parse(start + 'T00:00:00Z')
            ) / 86400000
        );

    }

    function formatPrice(price) {

        return 'IDR ' + new Intl.NumberFormat(
            'id-ID',
            {
                maximumFractionDigits: 0
            }
        ).format(price);

    }

    function showHint(message, error = false) {

        selectionHint.textContent = message;

        selectionHint.classList.toggle(
            'error',
            error
        );

    }

    // =====================================
    // FETCH AVAILABILITY
    // =====================================

    async function fetchMonth(month, signal) {

        const response = await fetch(
            `${calendarUrl}?month=${month}`,
            {
                headers: {
                    'Accept': 'application/json'
                },
                cache: 'no-store',
                signal: signal
            }
        );

        if (!response.ok) {

            throw new Error('Unable to load availability');

        }

        const data = await response.json();

        if (
            !Array.isArray(data.unavailable_dates) ||
            !data.today
        ) {

            throw new Error('Invalid calendar response');

        }

        return {
            today: data.today,
            dates: new Set(data.unavailable_dates)
        };

    }

    function setBusy(value) {

        isBusy = value;

        prevBtn.disabled = value;
        nextBtn.disabled = value;
        resetBtn.disabled = value;

        calendarDates.querySelectorAll('button')
            .forEach(button => {

                button.disabled =
                    value ||
                    button.dataset.blocked === 'true';

            });

        continueBtn.disabled =
    value ||
    !selectedCheckIn ||
    !selectedCheckOut;

    }

    async function loadCalendar() {

        if (activeRequest) {
            activeRequest.abort();
        }

        const request = new AbortController();

        activeRequest = request;

        const monthKey = formatDate(
            currentYear,
            currentMonth,
            1
        ).slice(0, 7);

        monthLabel.textContent = new Date(
            Date.UTC(currentYear, currentMonth, 1)
        ).toLocaleDateString('en-US', {
            month: 'long',
            year: 'numeric',
            timeZone: 'UTC'
        });

        calendarDates.innerHTML = '';

        calendarMessage.classList.remove('error');

        calendarMessage.textContent =
            'Loading availability...';

        setBusy(true);

        try {

            const result = await fetchMonth(
                monthKey,
                request.signal
            );

            if (request !== activeRequest) return;

            today = result.today;

            monthCache.set(
                monthKey,
                result.dates
            );

            renderCalendar();

            calendarMessage.textContent = '';

        } catch (error) {

            if (
                error.name === 'AbortError' ||
                request !== activeRequest
            ) return;

            calendarMessage.classList.add('error');

            calendarMessage.textContent =
                'Unable to load availability. Please try again.';

        } finally {

            if (request === activeRequest) {

                setBusy(false);

            }

        }

    }

    // =====================================
    // VALIDATE SELECTED STAY
    // =====================================

    async function validateStay(start, end, signal) {

        const nights = calculateNights(start, end);

        if (start < today || nights < 1) {

            return false;

        }

        if (nights > MAX_NIGHTS) {

            return false;

        }

        const requiredMonths = new Set();

        for (
            let date = start;
            date < end;
            date = addDays(date, 1)
        ) {

            requiredMonths.add(
                date.slice(0, 7)
            );

        }

        // Refresh all months included in the stay.

        for (const month of requiredMonths) {

            const result = await fetchMonth(
                month,
                signal
            );

            if (signal.aborted) return false;

            today = result.today;

            monthCache.set(
                month,
                result.dates
            );

        }

        if (start < today) return false;

        for (
            let date = start;
            date < end;
            date = addDays(date, 1)
        ) {

            const unavailable = monthCache.get(
                date.slice(0, 7)
            );

            if (!unavailable || unavailable.has(date)) {

                return false;

            }

        }

        return true;

    }

    // =====================================
    // SELECT CHECK-IN AND CHECK-OUT
    // =====================================

    async function selectDate(date, isBooked) {

        if (isBusy || date < today) return;

        // Start a new selection.

        if (
            !selectedCheckIn ||
            selectedCheckOut ||
            date <= selectedCheckIn
        ) {

            if (isBooked) return;

            selectedCheckIn = date;
            selectedCheckOut = null;

            showHint(
                'Please select your check-out date.'
            );

            updateSummary();
            renderCalendar();

            return;

        }

        const nights = calculateNights(
            selectedCheckIn,
            date
        );

        if (nights > MAX_NIGHTS) {

            showHint(
                'Maximum stay is 30 nights.',
                true
            );

            return;

        }

        // Validate all nights, including across months.

        const request = new AbortController();

        activeRequest = request;

        setBusy(true);

        showHint('Checking your stay dates...');

        try {

            const available = await validateStay(
                selectedCheckIn,
                date,
                request.signal
            );

            if (request !== activeRequest) return;

            if (!available) {

                selectedCheckOut = null;

                showHint(
                    'Your stay includes unavailable dates. Please select another date.',
                    true
                );

            } else {

                selectedCheckOut = date;

                showHint(
                    'Your stay dates are available.'
                );

            }

            updateSummary();
            renderCalendar();

        } catch (error) {

            if (
                error.name === 'AbortError' ||
                request !== activeRequest
            ) return;

            showHint(
                'Unable to verify your stay. Please try again.',
                true
            );

        } finally {

            if (request === activeRequest) {

                setBusy(false);

            }

        }

    }

    // =====================================
    // RENDER CALENDAR
    // =====================================

    function renderCalendar() {

        calendarDates.innerHTML = '';

        const monthKey = formatDate(
            currentYear,
            currentMonth,
            1
        ).slice(0, 7);

        const unavailableDates = monthCache.get(monthKey);

        if (!unavailableDates) return;

        const firstDay = new Date(
            Date.UTC(currentYear, currentMonth, 1)
        ).getUTCDay();

        const startingDay = (firstDay + 6) % 7;

        const totalDays = new Date(
            Date.UTC(currentYear, currentMonth + 1, 0)
        ).getUTCDate();

        // Empty cells.

        for (let i = 0; i < startingDay; i++) {

            const emptyDay = document.createElement('div');

            emptyDay.className = 'calendar-day empty';

            emptyDay.setAttribute(
                'aria-hidden',
                'true'
            );

            calendarDates.appendChild(emptyDay);

        }

        // Date buttons.

        for (let day = 1; day <= totalDays; day++) {

            const date = formatDate(
                currentYear,
                currentMonth,
                day
            );

            const isPast = date < today;

            const isBooked =
                unavailableDates.has(date);

            const canBeCheckout =
                selectedCheckIn &&
                !selectedCheckOut &&
                date > selectedCheckIn;

            const dayElement =
                document.createElement('button');

            dayElement.type = 'button';

            dayElement.classList.add('calendar-day');

            dayElement.textContent = day;

            let blocked = false;

            if (isPast) {

                dayElement.classList.add('past');

                dayElement.title = 'Past date';

                blocked = true;

            } else if (isBooked) {

                dayElement.classList.add('unavailable');

                dayElement.title = canBeCheckout
                    ? 'Possible check-out date'
                    : 'Unavailable';

                blocked = !canBeCheckout;

            } else {

                dayElement.classList.add('available');

                dayElement.title = 'Available';

            }

            if (date === today) {

                dayElement.classList.add('today');

            }

            if (date === selectedCheckIn) {

                dayElement.classList.add('selected-start');

            }

            if (date === selectedCheckOut) {

                dayElement.classList.add('selected-end');

            }

            if (
                selectedCheckIn &&
                selectedCheckOut &&
                date > selectedCheckIn &&
                date < selectedCheckOut
            ) {

                dayElement.classList.add('selected-range');

            }

            dayElement.dataset.blocked = String(blocked);

            dayElement.disabled = blocked || isBusy;

            dayElement.setAttribute(
                'aria-label',
                `${date}: ${dayElement.title}`
            );

            dayElement.setAttribute(
                'aria-pressed',
                String(
                    date === selectedCheckIn ||
                    date === selectedCheckOut
                )
            );

            dayElement.addEventListener(
                'click',
                function () {

                    selectDate(date, isBooked);

                }
            );

            calendarDates.appendChild(dayElement);

        }

    }

    // =====================================
    // UPDATE PRICE SUMMARY
    // =====================================

    function updateSummary() {

        checkInLabel.textContent =
            formatDisplayDate(selectedCheckIn);

        checkOutLabel.textContent =
            formatDisplayDate(selectedCheckOut);

        if (selectedCheckIn && selectedCheckOut) {

            const nights = calculateNights(
                selectedCheckIn,
                selectedCheckOut
            );

            nightCount.textContent =
                `${nights} ${nights === 1 ? 'night' : 'nights'}`;

            totalPrice.textContent =
                formatPrice(nights * roomPrice);

        } else {

            nightCount.textContent =
                'Select your stay dates';

            totalPrice.textContent = '—';

        }

       continueBtn.disabled =
        isBusy ||
        !selectedCheckIn ||
        !selectedCheckOut;

    }

    // =====================================
    // OPEN CALENDAR
    // =====================================

    calendarButtons.forEach(function (button) {

        button.addEventListener('click', function () {

        calendarUrl = button.dataset.calendarUrl;
        bookingUrl = button.dataset.bookingUrl;

            selectedRoomId = button.dataset.roomId;

            selectedGuests = Number(
                button.dataset.guests
            );

            roomPrice = Number(
                button.dataset.price
            );

            roomName.textContent =
                'Room ' + button.dataset.roomName;

            const selectedMonth =
                button.dataset.month.split('-');

            currentYear = Number(selectedMonth[0]);

            currentMonth =
                Number(selectedMonth[1]) - 1;

            selectedCheckIn = null;
            selectedCheckOut = null;

            monthCache = new Map();

            showHint(
                'Please select your check-in date.'
            );

            updateSummary();

            modal.showModal();

            loadCalendar();

        });

        button.disabled = false;

    });

    // =====================================
    // MONTH NAVIGATION
    // =====================================

    prevBtn.addEventListener('click', function () {

        if (isBusy) return;

        currentMonth--;

        if (currentMonth < 0) {

            currentMonth = 11;
            currentYear--;

        }

        loadCalendar();

    });

    nextBtn.addEventListener('click', function () {

        if (isBusy) return;

        currentMonth++;

        if (currentMonth > 11) {

            currentMonth = 0;
            currentYear++;

        }

        loadCalendar();

    });

    // =====================================
// CONTINUE BOOKING
// =====================================

continueBtn.addEventListener('click', async function () {

    if (
        isBusy ||
        !selectedCheckIn ||
        !selectedCheckOut ||
        !bookingUrl
    ) {
        return;
    }

    const request = new AbortController();

    activeRequest = request;

    setBusy(true);

    showHint('Checking availability...');

    try {

        const available = await validateStay(
            selectedCheckIn,
            selectedCheckOut,
            request.signal
        );

        if (request !== activeRequest) return;

        if (!available) {

            selectedCheckOut = null;

            showHint(
                'Your selected dates are no longer available.',
                true
            );

            updateSummary();
            renderCalendar();

            return;

        }

        const url = new URL(
            bookingUrl,
            window.location.origin
        );

        url.searchParams.set(
            'check_in',
            selectedCheckIn
        );

        url.searchParams.set(
            'check_out',
            selectedCheckOut
        );

        url.searchParams.set(
            'guests',
            selectedGuests
        );

        window.location.href = url.toString();

    } catch (error) {

        if (
            error.name === 'AbortError' ||
            request !== activeRequest
        ) return;

        showHint(
            'Unable to verify availability. Please try again.',
            true
        );

    } finally {

        if (request === activeRequest) {

            setBusy(false);

        }

    }

});

    // =====================================
    // RESET SELECTION
    // =====================================

    resetBtn.addEventListener('click', function () {

        selectedCheckIn = null;
        selectedCheckOut = null;

        showHint(
            'Please select your check-in date.'
        );

        updateSummary();
        renderCalendar();

    });

    // =====================================
    // CLOSE CALENDAR
    // =====================================

    closeBtn.addEventListener('click', function () {

        modal.close();

    });

    modal.addEventListener('click', function (event) {

        if (event.target === modal) {

            modal.close();

        }

    });

    modal.addEventListener('close', function () {

        if (activeRequest) {

            activeRequest.abort();

            activeRequest = null;

        }

        isBusy = false;

    });

});

</script>


<script>

document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('availabilitySearchForm');

    const checkIn = document.getElementById('searchCheckIn');

    const checkOut = document.getElementById('searchCheckOut');

    const guests = document.getElementById('searchGuests');

    const nightCount = document.getElementById('searchNightCount');

    const notice = document.getElementById('searchDatesNotice');

    if (!form || !checkIn || !checkOut || !guests || !nightCount || !notice) return;

    const MAX_STAY_NIGHTS = 30;

    const originalCheckIn = checkIn.value;
    const originalCheckOut = checkOut.value;
    const originalGuests = guests.value;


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
            notice.hidden = false;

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


        // Notify guests when search parameters change

        const hasChanges =
            checkIn.value !== originalCheckIn ||
            checkOut.value !== originalCheckOut ||
            guests.value !== originalGuests;

        notice.hidden = !hasChanges;

    }


    // Listen for search changes

    checkIn.addEventListener(
        'change',
        updateStayDates
    );

    checkOut.addEventListener(
        'change',
        updateStayDates
    );

    guests.addEventListener(
        'change',
        updateStayDates
    );


    // Open calendar when clicking the date input

    [checkIn, checkOut].forEach(function (input) {

        input.addEventListener('click', function () {

            if (typeof input.showPicker === 'function') {

                try {

                    input.showPicker();

                } catch (error) {

                    // Keep the browser's default date picker.

                }

            }

        });

    });


    // Initialize date limits

    updateStayDates();

});

</script>

@endpush
