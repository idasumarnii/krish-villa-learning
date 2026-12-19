@extends('website.layouts.app')

@section('title', 'Booking Confirmation | Krish Villa Ubud')

@section('content')

@php

    $status = $reservation->status;

    $statusLabel = match ($status) {
        'confirmed' => 'Confirmed',
        'cancelled' => 'Cancelled',
        'checked_in' => 'Checked In',
        'checked_out' => 'Checked Out',
        default => ucfirst($status),
    };

    $payment = $reservation->payment;

        $paidAmount = (float) ($payment?->amount ?? 0);

    $remainingAmount = max(
        0,
        (float) $reservation->total_price - $paidAmount
    );

    $isPaid = $payment
        && $payment->payment_status === 'paid'
        && $remainingAmount <= 0;

    $hasBankInformation =
        filled($profile?->bank_name)
        && filled($profile?->bank_account_name)
        && filled($profile?->bank_account_number);

    $paymentMethod = match ($payment?->payment_method) {
        'cash' => 'Cash at Villa',
        'bank_transfer' => 'Bank Transfer',
        default => 'Not specified',
    };

    $whatsapp = preg_replace(
        '/[^0-9]/',
        '',
        $profile?->whatsapp ?? ''
    );

    if (str_starts_with($whatsapp, '0')) {
        $whatsapp = '62' . substr($whatsapp, 1);
    }

    $whatsappMessage = rawurlencode(
        'Hello Krish Villa, I would like to follow up on my reservation. Booking reference: '
        . $reservation->booking_code
    );

@endphp


{{-- Confirmation Header --}}

<section class="booking-page-header confirmation-header">

    <div class="website-container">

        <div class="confirmation-success-icon">

            <i data-lucide="check"></i>

        </div>

        <span class="section-eyebrow">
            THANK YOU FOR CHOOSING KRISH VILLA
        </span>

        <h1>
            @if($status === 'confirmed')
                Reservation Confirmed
            @elseif($status === 'cancelled')
                Reservation Cancelled
            @else
                Your Reservation
            @endif
        </h1>

        <p>
            Your journey to a peaceful retreat in Ubud begins here.
        </p>

    </div>

</section>


{{-- Confirmation Content --}}

<section class="confirmation-section">

    <div class="website-container">

        <div class="confirmation-container">


            {{-- Booking Reference --}}

            <div class="confirmation-reference">

                <span class="section-eyebrow">
                    YOUR BOOKING REFERENCE
                </span>

                <h2 id="bookingReference">
                    {{ $reservation->booking_code }}
                </h2>

                <span class="confirmation-status {{ $status }}">

                    <span class="confirmation-status-dot"></span>

                    {{ $statusLabel }}

                </span>

                <button type="button"
                        class="confirmation-copy-btn"
                        id="copyReferenceBtn">

                    <i data-lucide="copy"></i>

                    <span>Copy Reference</span>

                </button>

                <p>
                    Please keep this reference for future communication.
                </p>

            </div>


            {{-- Reservation Details --}}

            <div class="confirmation-details">

                <div class="booking-panel-heading">

                    <span class="section-eyebrow">
                        YOUR TROPICAL ESCAPE
                    </span>

                    <h2>Your Reservation</h2>

                </div>


                {{-- Room Information --}}

                <div class="confirmation-room">

                    <div class="confirmation-room-image">

                        @if($roomImage)

                            <img
                                src="{{ asset('storage/' . $roomImage->image_path) }}"
                                alt="Room {{ $room->room_name }}">

                        @else

                            <div class="booking-image-placeholder">

                                <i data-lucide="image"></i>

                                <span>Room Image</span>

                            </div>

                        @endif

                    </div>

                    <div class="confirmation-room-info">

                        <span class="section-eyebrow">
                            {{ $roomType->name }}
                        </span>

                        <h3>Room {{ $room->room_name }}</h3>

                        <p>
                            {{ $roomType->description }}
                        </p>

                        <span class="confirmation-room-only">
                            Room Only
                        </span>

                    </div>

                </div>


                {{-- Stay Details --}}

                <div class="confirmation-stay-grid">

                    <div class="booking-summary-item">

                        <i data-lucide="calendar-days"></i>

                        <div>

                            <span>CHECK-IN</span>

                            <strong>
                                {{ \Carbon\Carbon::parse($reservation->check_in)->format('d M Y') }}
                            </strong>

                        </div>

                    </div>

                    <div class="booking-summary-item">

                        <i data-lucide="calendar-days"></i>

                        <div>

                            <span>CHECK-OUT</span>

                            <strong>
                                {{ \Carbon\Carbon::parse($reservation->check_out)->format('d M Y') }}
                            </strong>

                        </div>

                    </div>

                    <div class="booking-summary-item">

                        <i data-lucide="users"></i>

                        <div>

                            <span>GUESTS</span>

                            <strong>
                                {{ $reservation->number_of_guests }}
                                {{ $reservation->number_of_guests == 1 ? 'Guest' : 'Guests' }}
                            </strong>

                        </div>

                    </div>

                    <div class="booking-summary-item">

                        <i data-lucide="moon"></i>

                        <div>

                            <span>LENGTH OF STAY</span>

                            <strong>
                                {{ $nights }}
                                {{ $nights == 1 ? 'Night' : 'Nights' }}
                            </strong>

                        </div>

                    </div>

                </div>


                {{-- Guest Information --}}

                <div class="confirmation-information">

                    <h3>Guest Information</h3>

                    <div class="confirmation-info-row">

                        <span>Guest Name</span>

                        <strong>
                            {{ $reservation->guest->full_name }}
                        </strong>

                    </div>

                    <div class="confirmation-info-row">

                        <span>Email Address</span>

                        <strong>
                            {{ $reservation->guest->email }}
                        </strong>

                    </div>

                    <div class="confirmation-info-row">

                        <span>Phone / WhatsApp</span>

                        <strong>
                            {{ $reservation->guest->phone }}
                        </strong>

                    </div>

                    @if($reservation->guest->country)

                        <div class="confirmation-info-row">

                            <span>Country</span>

                            <strong>
                                {{ $reservation->guest->country }}
                            </strong>

                        </div>

                    @endif

                    @if($reservation->special_request)

                        <div class="confirmation-special-request">

                            <span>Special Requests</span>

                            <p>
                                {{ $reservation->special_request }}
                            </p>

                            <small>
                                Special requests are subject to availability.
                            </small>

                        </div>

                    @endif

                </div>


                {{-- Payment Information --}}

                <div class="confirmation-information">

                    <h3>Payment Information</h3>

                    <div class="confirmation-info-row">

                        <span>Payment Method</span>

                        <strong>{{ $paymentMethod }}</strong>

                    </div>

                    <div class="confirmation-info-row">

                        <span>Payment Status</span>

                        <strong class="confirmation-payment-status">

                            {{ ucfirst(str_replace('_', ' ', $payment?->payment_status ?? 'unknown')) }}

                        </strong>

                    </div>

                    <div class="confirmation-info-row">

                        <span>Price per night</span>

                        <strong>

                            IDR {{ number_format($reservation->price_per_night, 0, ',', '.') }}

                        </strong>

                    </div>

                    <div class="confirmation-info-row">

                        <span>Length of stay</span>

                        <strong>

                            {{ $nights }}
                            {{ $nights == 1 ? 'night' : 'nights' }}

                        </strong>

                    </div>

                </div>


                {{-- Total Price --}}

                <div class="confirmation-total">

                    <span>Total Reservation Price</span>

                    <h2>

                        IDR {{ number_format($reservation->total_price, 0, ',', '.') }}

                    </h2>

                    <p>
                        Room only. Breakfast and additional services
                        are not included.
                    </p>

                </div>

{{-- Payment Instructions --}}

<div class="payment-instructions">

    <div class="payment-instructions-heading">

        <div class="payment-instructions-icon">
            <i data-lucide="wallet"></i>
        </div>

        <div>
            <span class="section-eyebrow">
                PAYMENT DETAILS
            </span>

            <h3>Payment Instructions</h3>
        </div>

    </div>

    @if($status === 'cancelled')

        <p>
            This reservation has been cancelled.
            Please contact our team if you require
            further assistance.
        </p>

    @elseif($isPaid)

        <div class="payment-completed">

            <i data-lucide="check-circle"></i>

            <div>
                <h4>Payment Completed</h4>

                <p>
                    Your reservation has been fully paid.
                    Thank you for your payment.
                </p>
            </div>

        </div>

    @elseif(in_array($status, ['confirmed', 'checked_in'], true) && $payment && $remainingAmount > 0)

        @if($payment->payment_method === 'bank_transfer')

            <h4 class="payment-method-title">
                <i data-lucide="landmark"></i>
                Bank Transfer
            </h4>

            @if($hasBankInformation)

                <p>
                    Please use the bank account details
                    below to complete your payment.
                </p>

                <div class="bank-account-details">

                    <div class="bank-detail-row">

                        <span>Bank Name</span>

                        <strong>
                            {{ $profile->bank_name }}
                        </strong>

                    </div>

                    <div class="bank-detail-row">

                        <span>Account Holder Name</span>

                        <strong>
                            {{ $profile->bank_account_name }}
                        </strong>

                    </div>

                    <div class="bank-detail-row">

                        <span>Account Number</span>

                        <strong class="bank-account-number">
                            {{ $profile->bank_account_number }}
                        </strong>

                    </div>

                </div>

                <p class="payment-transfer-note">
                    Please include your booking reference
                    when making the transfer and send your
                    payment confirmation to our team
                    via WhatsApp.
                </p>

            @else

                <p>
                    Please contact our team for bank
                    transfer details before making
                    your payment.
                </p>

            @endif

        @elseif($payment->payment_method === 'cash')

            <h4 class="payment-method-title">
                <i data-lucide="banknote"></i>
                Cash at Villa
            </h4>

            <p>
                Cash payment upon arrival is available
                subject to prior confirmation by our team.
                We will contact you to confirm your reservation
                and payment arrangements before your arrival.
            </p>

        @else

            <p>
                Please contact our team regarding
                your payment arrangements.
            </p>

        @endif

        <div class="payment-balance">

            <div class="payment-balance-row">

                <span>Total Reservation Price</span>

                <strong>
                    IDR {{ number_format($reservation->total_price, 2, ',', '.') }}
                </strong>

            </div>

            <div class="payment-balance-row">

                <span>Amount Paid</span>

                <strong>
                    IDR {{ number_format($paidAmount, 2, ',', '.') }}
                </strong>

            </div>

            <div class="payment-outstanding">

                <span>Outstanding Balance</span>

                <h3>
                    IDR {{ number_format($remainingAmount, 2, ',', '.') }}
                </h3>

            </div>

        </div>

        <p class="payment-verification-note">

            <i data-lucide="shield-check"></i>

            All payments are manually verified
            by our team.

        </p>

    @else

        <p>
            Please contact our team for assistance
            with your payment arrangements.
        </p>

    @endif

</div>


{{-- Next Steps --}}

<div class="confirmation-next-steps">

    <i data-lucide="info"></i>

    <div>

        <h4>What Happens Next?</h4>

        @if($status === 'confirmed')

            <p>
                Your reservation has been successfully received.
                Please keep your booking reference for future
                communication.
            </p>

            @if(!$isPaid)

                <p>
                    Our team will contact you to reconfirm your
                    reservation and arrange payment.
                </p>

            @endif

            <p>
                We look forward to welcoming you
                to Krish Villa Ubud.
            </p>

        @elseif($status === 'cancelled')

            <p>
                This reservation has been cancelled.
                Please contact our team if you
                require further assistance.
            </p>

        @else

            <p>
                Please contact our team if you
                require assistance with your reservation.
            </p>

        @endif

    </div>

</div>

                {{-- Action Buttons --}}

                <div class="confirmation-actions">

                    @if(preg_match('/^[1-9][0-9]{7,14}$/', $whatsapp))

                        <a href="https://wa.me/{{ $whatsapp }}?text={{ $whatsappMessage }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="confirmation-whatsapp-btn">

                            <i data-lucide="message-circle"></i>

                            Contact Us via WhatsApp

                            <i data-lucide="arrow-up-right"></i>

                        </a>

                    @endif

                    <a href="{{ route('home') }}"
                       class="confirmation-home-btn">

                        <i data-lucide="arrow-left"></i>

                        Back to Homepage

                    </a>

                </div>

            </div>

        </div>


        {{-- Closing Message --}}

        <div class="confirmation-closing">

            <img src="{{ asset('images/logo-krish.png') }}"
                 alt="Krish Villa">

            <p>
                A hidden retreat in the jungle.
            </p>

            <span>UBUD, BALI, INDONESIA</span>

        </div>

    </div>

</section>

@endsection


@push('scripts')

<script>

document.addEventListener('DOMContentLoaded', function () {

    const copyBtn = document.getElementById('copyReferenceBtn');

    const reference = document.getElementById('bookingReference');

    if (!copyBtn || !reference) return;

    copyBtn.addEventListener('click', async function () {

        const label = copyBtn.querySelector('span');

        try {

            await navigator.clipboard.writeText(
                reference.textContent.trim()
            );

            label.textContent = 'Copied!';

            setTimeout(function () {

                label.textContent = 'Copy Reference';

            }, 2000);

        } catch (error) {

            label.textContent = 'Please copy manually';

        }

    });

});

</script>

@endpush
