@extends('admin.layouts.app')

@section('title', 'Edit Reservation')
@section('page', 'Reservations / Edit Reservation')

@section('content')

<link rel="stylesheet" href="{{ asset('css/reservations.css') }}">

<div class="page-heading">
    <div>
        <span class="eyebrow">BOOKING MANAGEMENT</span>

        <h1>Edit Reservation</h1>

        <p class="page-description">
            Update reservation {{ $reservation->booking_code }}.
        </p>
    </div>

    <a href="{{ route('admin.reservations.index') }}"
       class="rv-secondary-btn">

        <i data-lucide="arrow-left"></i>
        Back to Reservations

    </a>
</div>

@if($errors->any())

    <div class="rv-alert rv-alert-error">
        <div>
            <strong>Please check the following information:</strong>

            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>

@endif

<form action="{{ route('admin.reservations.update', $reservation) }}"
      method="POST"
      id="reservationForm">

    @csrf
    @method('PUT')

    <div class="rv-form-layout">

        <div class="rv-form-main">

            {{-- Guest Information --}}

            <section class="rv-form-section">

                <div class="rv-form-heading">

                    <div class="rv-form-icon">
                        <i data-lucide="user-round"></i>
                    </div>

                    <div>
                        <h2>Guest Information</h2>
                        <p>Update the guest's personal details.</p>
                    </div>

                </div>

                <div class="rv-form-grid">

                    <div class="rv-field rv-field-full">

                        <label for="full_name">
                            Full Name <span>*</span>
                        </label>

                        <input type="text"
                               id="full_name"
                               name="full_name"
                               value="{{ old('full_name', $reservation->guest->full_name) }}"
                               required>

                    </div>

                    <div class="rv-field">

                        <label for="email">
                            Email Address <span>*</span>
                        </label>

                        <input type="email"
                               id="email"
                               name="email"
                               value="{{ old('email', $reservation->guest->email) }}"
                               required>

                    </div>

                    <div class="rv-field">

                        <label for="phone">
                            Phone Number <span>*</span>
                        </label>

                        <input type="tel"
                               id="phone"
                               name="phone"
                               value="{{ old('phone', $reservation->guest->phone) }}"
                               required>

                    </div>

                    <div class="rv-field rv-field-full">

                        <label for="country">Country</label>

                        <input type="text"
                               id="country"
                               name="country"
                               value="{{ old('country', $reservation->guest->country) }}">

                    </div>

                </div>

            </section>

            {{-- Stay Details --}}

            <section class="rv-form-section">

                <div class="rv-form-heading">

                    <div class="rv-form-icon">
                        <i data-lucide="calendar-days"></i>
                    </div>

                    <div>
                        <h2>Stay Details</h2>
                        <p>Update room and reservation dates.</p>
                    </div>

                </div>

                <div class="rv-form-grid">

                    <div class="rv-field rv-field-full">

                        <label for="room_id">
                            Room Unit <span>*</span>
                        </label>

                        <select name="room_id"
                                id="room_id"
                                required>

                            <option value="">Select room unit</option>

                            @foreach($rooms as $room)

                                @php
                                    $roomPrice = $room->id == $reservation->room_id
                                        ? $reservation->price_per_night
                                        : $room->roomType->price;
                                @endphp

                                <option
                                    value="{{ $room->id }}"
                                    data-name="{{ $room->room_name }}"
                                    data-price="{{ $roomPrice }}"
                                    data-capacity="{{ $room->roomType->capacity }}"
                                    @selected(old('room_id', $reservation->room_id) == $room->id)>

                                    {{ $room->room_name }}
                                    — {{ $room->roomType->name }}
                                    — IDR {{ number_format($roomPrice, 0, ',', '.') }}/night

                                </option>

                            @endforeach

                        </select>

                        <small id="roomCapacity"></small>

                    </div>

                    <div class="rv-field">

                        <label for="check_in">
                            Check-in Date <span>*</span>
                        </label>

                        <input type="date"
                               name="check_in"
                               id="check_in"
                               value="{{ old('check_in', $reservation->check_in->format('Y-m-d')) }}"
                               required>

                    </div>

                    <div class="rv-field">

                        <label for="check_out">
                            Check-out Date <span>*</span>
                        </label>

                        <input type="date"
                               name="check_out"
                               id="check_out"
                               value="{{ old('check_out', $reservation->check_out->format('Y-m-d')) }}"
                               required>

                    </div>

                    <div class="rv-field">

                        <label for="number_of_guests">
                            Number of Guests <span>*</span>
                        </label>

                        <input type="number"
                               name="number_of_guests"
                               id="number_of_guests"
                               value="{{ old('number_of_guests', $reservation->number_of_guests) }}"
                               min="1"
                               required>

                    </div>

                    <div class="rv-field">

                        <label for="status">
                            Reservation Status <span>*</span>
                        </label>


                                                <select name="status"
                                id="status"
                                required>

                            @foreach([
                                'confirmed' => 'Confirmed',
                                'checked_in' => 'Checked In',
                                'checked_out' => 'Checked Out',
                                'cancelled' => 'Cancelled'
                            ] as $value => $label)

                                <option value="{{ $value }}"
                                    @selected(old('status', $reservation->status) === $value)>

                                    {{ $label }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                    <div class="rv-field rv-field-full">

                        <label for="special_request">
                            Special Request
                        </label>

                        <textarea name="special_request"
                                  id="special_request"
                                  rows="4"
                                  maxlength="2000"
                                  placeholder="Additional guest requests...">{{ old('special_request', $reservation->special_request) }}</textarea>

                    </div>

                </div>

                <div class="rv-form-note">

                    <i data-lucide="info"></i>

                    <p>
                        Cancelled reservations remain in the
                        reservation history but no longer block
                        room availability.
                    </p>

                </div>

            </section>

            {{-- Payment Method --}}

            <section class="rv-form-section">

                <div class="rv-form-heading">

                    <div class="rv-form-icon">
                        <i data-lucide="wallet"></i>
                    </div>

                    <div>
                        <h2>Payment Method</h2>
                        <p>Update the guest's payment method.</p>
                    </div>

                </div>

                @php
                    $paymentMethod = old(
                        'payment_method',
                        $reservation->payment?->payment_method ?? 'cash'
                    );
                @endphp

                <div class="rv-payment-options">

                    <label class="rv-payment-option">

                        <input type="radio"
                               name="payment_method"
                               value="cash"
                               @checked($paymentMethod === 'cash')
                               required>

                        <div class="rv-payment-option-content">

                            <i data-lucide="banknote"></i>

                            <strong>Cash</strong>

                            <small>Pay directly at the villa</small>

                        </div>

                    </label>

                    <label class="rv-payment-option">

                        <input type="radio"
                               name="payment_method"
                               value="bank_transfer"
                               @checked($paymentMethod === 'bank_transfer')
                               required>

                        <div class="rv-payment-option-content">

                            <i data-lucide="landmark"></i>

                            <strong>Bank Transfer</strong>

                            <small>Transfer to the villa's bank account</small>

                        </div>

                    </label>

                </div>

                @if($reservation->payment?->payment_status === 'paid')

                    <div class="rv-form-note">

                        <i data-lucide="shield-check"></i>

                        <p>
                            This reservation has already been paid.
                            Changes to the total amount or payment
                            method are not permitted.
                        </p>

                    </div>

                @else

                    <div class="rv-form-note">

                        <i data-lucide="info"></i>

                        <p>
                            Payment status is managed separately
                            through Payment Management.
                        </p>

                    </div>

                @endif

            </section>

        </div>

        {{-- Booking Summary --}}

        <aside class="rv-form-sidebar">

            <section class="rv-form-section rv-summary">

                <div class="rv-form-heading">

                    <div class="rv-form-icon">
                        <i data-lucide="clipboard-list"></i>
                    </div>

                    <div>
                        <h2>Booking Summary</h2>
                        <p>Review updated reservation details.</p>
                    </div>

                </div>

                <div class="rv-summary-row">

                    <span>Booking Code</span>

                    <strong>
                        {{ $reservation->booking_code }}
                    </strong>

                </div>

                <div class="rv-summary-row">

                    <span>Room Unit</span>

                    <strong id="summaryRoom">—</strong>

                </div>

                <div class="rv-summary-row">

                    <span>Check-in</span>

                    <strong id="summaryCheckIn">—</strong>

                </div>

                <div class="rv-summary-row">

                    <span>Check-out</span>

                    <strong id="summaryCheckOut">—</strong>

                </div>

                <div class="rv-summary-row">

                    <span>Rate per Night</span>

                    <strong id="summaryPrice">IDR 0</strong>

                </div>

                <div class="rv-summary-row">

                    <span>Length of Stay</span>

                    <strong id="summaryNights">0 Nights</strong>

                </div>

                <div class="rv-summary-row">

                    <span>Number of Guests</span>

                    <strong id="summaryGuests">—</strong>

                </div>

                <div class="rv-summary-row">

                    <span>Reservation Status</span>

                    <strong id="summaryStatus">—</strong>

                </div>

                <div class="rv-summary-row">

                    <span>Payment Method</span>

                    <strong id="summaryPayment">—</strong>

                </div>

                <div class="rv-summary-row">

                    <span>Previous Total</span>

                    <strong>
                        IDR {{ number_format($reservation->total_price, 0, ',', '.') }}
                    </strong>

                </div>

                <div class="rv-summary-total">

                    <span>Updated Total Amount</span>

                    <h2 id="summaryTotal">IDR 0</h2>

                </div>

                <div class="rv-form-note">

                    <i data-lucide="shield-check"></i>

                    <p>
                        Room availability will be verified
                        before changes are saved.
                    </p>

                </div>

                <div class="rv-form-actions">

                    <button type="submit"
                            class="rv-primary-btn"
                            id="saveReservation">

                        <i data-lucide="save"></i>
                        Save Changes

                    </button>

                    <a href="{{ route('admin.reservations.show', $reservation) }}"
                       class="rv-secondary-btn">

                        Cancel

                    </a>

                </div>

            </section>

        </aside>

    </div>

</form>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const room = document.getElementById('room_id');
    const checkIn = document.getElementById('check_in');
    const checkOut = document.getElementById('check_out');
    const guests = document.getElementById('number_of_guests');
    const status = document.getElementById('status');

    const paymentOptions = document.querySelectorAll(
        'input[name="payment_method"]'
    );

    const form = document.getElementById('reservationForm');
    const saveButton = document.getElementById('saveReservation');

    function formatCurrency(amount) {

        return 'IDR ' + Number(amount).toLocaleString('id-ID');

    }

    function formatDate(value) {

        if (!value) {
            return '—';
        }

        return new Date(value + 'T00:00:00')
            .toLocaleDateString('en-GB', {
                day: '2-digit',
                month: 'short',
                year: 'numeric'
            });

    }

    function updateCheckoutMinimum() {

        if (!checkIn.value) {

            checkOut.removeAttribute('min');

            return;
        }

        const nextDay = new Date(checkIn.value + 'T00:00:00Z');

        nextDay.setUTCDate(nextDay.getUTCDate() + 1);

        checkOut.min = nextDay.toISOString().split('T')[0];

    }

    function updateSummary() {

        const selectedRoom = room.options[room.selectedIndex];

        const roomName = selectedRoom.dataset.name || '—';
        const price = Number(selectedRoom.dataset.price || 0);
        const capacity = Number(selectedRoom.dataset.capacity || 0);

        let nights = 0;

        if (checkIn.value && checkOut.value) {

            const start = new Date(checkIn.value + 'T00:00:00Z');
            const end = new Date(checkOut.value + 'T00:00:00Z');

            nights = Math.max(
                0,
                (end - start) / 86400000
            );

        }

        if (capacity > 0) {

            guests.max = capacity;

            document.getElementById('roomCapacity').textContent =
                'Maximum capacity: ' + capacity + ' guest(s).';

        } else {

            guests.removeAttribute('max');

            document.getElementById('roomCapacity').textContent =
                'Select a room to view its capacity.';

        }

        const selectedPayment = document.querySelector(
            'input[name="payment_method"]:checked'
        );

        const paymentMethod =
            selectedPayment?.value === 'bank_transfer'
                ? 'Bank Transfer'
                : 'Cash';

        document.getElementById('summaryRoom').textContent =
            roomName;

        document.getElementById('summaryCheckIn').textContent =
            formatDate(checkIn.value);

        document.getElementById('summaryCheckOut').textContent =
            formatDate(checkOut.value);

        document.getElementById('summaryPrice').textContent =
            formatCurrency(price);

        document.getElementById('summaryNights').textContent =
            nights + (nights === 1 ? ' Night' : ' Nights');

        document.getElementById('summaryGuests').textContent =
            (guests.value || 0) + ' Guest(s)';

        document.getElementById('summaryStatus').textContent =
            status.options[status.selectedIndex].textContent.trim();

        document.getElementById('summaryPayment').textContent =
            paymentMethod;

        document.getElementById('summaryTotal').textContent =
            formatCurrency(price * nights);

    }

    room.addEventListener('change', updateSummary);

    checkIn.addEventListener('change', function () {

        updateCheckoutMinimum();
        updateSummary();

    });

    checkOut.addEventListener('change', updateSummary);

    guests.addEventListener('input', updateSummary);

    status.addEventListener('change', updateSummary);

    paymentOptions.forEach(function (option) {

        option.addEventListener('change', updateSummary);

    });

    form.addEventListener('submit', function (event) {

        if (checkOut.value <= checkIn.value) {

            event.preventDefault();

            alert('Check-out date must be after check-in date.');

            return;

        }

        if (status.value === 'cancelled') {

            const confirmed = confirm(
                'Are you sure you want to cancel this reservation?'
            );

            if (!confirmed) {

                event.preventDefault();

                return;

            }

        }

        saveButton.disabled = true;
        saveButton.textContent = 'Saving Changes...';

    });

    updateCheckoutMinimum();
    updateSummary();

});
</script>

@endsection
