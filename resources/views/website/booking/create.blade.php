@extends('website.layouts.app')

@section('title', 'Complete Your Reservation | Krish Villa Ubud')

@section('content')

{{-- Booking Header --}}

<section class="booking-page-header">

    <div class="website-container">

        <span class="section-eyebrow">
            YOUR TROPICAL ESCAPE AWAITS
        </span>

        <h1>Complete Your Reservation</h1>

        <p>One step closer to your peaceful retreat in Ubud.</p>

    </div>

</section>


{{-- Booking Content --}}

<section class="booking-page-section">

    <div class="website-container">

        {{-- Booking Progress --}}

        <div class="booking-progress">

            <div class="booking-step completed">

                <i data-lucide="circle-check"></i>

                <span>Select Room</span>

            </div>

            <i data-lucide="chevron-right"></i>

            <div class="booking-step active">

                <span class="booking-step-number">2</span>

                <span>Guest Details</span>

            </div>

            <i data-lucide="chevron-right"></i>

            <div class="booking-step">

                <span class="booking-step-number">3</span>

                <span>Confirmation</span>

            </div>

        </div>


        {{-- Booking Form --}}

        @if ($errors->any())

    <div class="booking-validation-alert" role="alert">

        <i data-lucide="alert-circle"></i>

        <div>

            <strong>Unable to complete your reservation</strong>

            <p>Please review the following information:</p>

            <ul>

                @foreach ($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    </div>

@endif
        <form id="guestBookingForm"
      action="{{ route('website.booking.store') }}"
      method="POST">

            @csrf

            <input type="hidden"
                   name="room_id"
                   value="{{ $room->id }}">

            <input type="hidden"
                   name="check_in"
                   value="{{ $checkIn }}">

            <input type="hidden"
                   name="check_out"
                   value="{{ $checkOut }}">

            <input type="hidden"
                   name="guests"
                   value="{{ $guests }}">


            <div class="booking-page-grid">

                {{-- Left Column --}}

                <div class="booking-main-column">

                    {{-- Guest Information --}}

                    <div class="booking-panel">

                        <div class="booking-panel-heading">

                            <span class="section-eyebrow">
                                PERSONAL DETAILS
                            </span>

                            <h2>Guest Information</h2>

                            <p>Please enter your details to complete your reservation.</p>

                        </div>


                        <div class="booking-form-grid">

                            {{-- Full Name --}}

                            <div class="booking-form-field full-width">

                                <label for="full_name">
                                    Full Name <span>*</span>
                                </label>

                                <input type="text"
                                       id="full_name"
                                       name="full_name"
                                       value="{{ old('full_name') }}"
                                       placeholder="Enter your full name"
                                       autocomplete="name"
                                       maxlength="255"
                                       required>

                                @error('full_name')
                                    <small class="booking-field-error">
                                        {{ $message }}
                                    </small>
                                @enderror

                            </div>


                            {{-- Email --}}

                            <div class="booking-form-field">

                                <label for="email">
                                    Email Address <span>*</span>
                                </label>

                                <input type="email"
                                       id="email"
                                       name="email"
                                       value="{{ old('email') }}"
                                       placeholder="your@email.com"
                                       autocomplete="email"
                                       maxlength="255"
                                       required>

                                @error('email')
                                    <small class="booking-field-error">
                                        {{ $message }}
                                    </small>
                                @enderror

                            </div>


                            {{-- Phone --}}

                            <div class="booking-form-field">

                                <label for="phone">
                                    Phone / WhatsApp <span>*</span>
                                </label>

                                <input type="tel"
                                       id="phone"
                                       name="phone"
                                       value="{{ old('phone') }}"
                                       placeholder="+62..."
                                       autocomplete="tel"
                                       maxlength="30"
                                       required>

                                @error('phone')
                                    <small class="booking-field-error">
                                        {{ $message }}
                                    </small>
                                @enderror

                            </div>


                            {{-- Country --}}

                            <div class="booking-form-field full-width">

                                <label for="country">
                                    Country
                                </label>

                                <input type="text"
                                       id="country"
                                       name="country"
                                       value="{{ old('country') }}"
                                       placeholder="Enter your country"
                                       autocomplete="country-name"
                                       maxlength="100">

                                @error('country')
                                    <small class="booking-field-error">
                                        {{ $message }}
                                    </small>
                                @enderror

                            </div>


                            {{-- Special Requests --}}

                            <div class="booking-form-field full-width">

                                <label for="special_request">
                                    Special Requests
                                    <small>(Optional)</small>
                                </label>

                                <textarea id="special_request"
                                          name="special_request"
                                          rows="5"
                                          maxlength="2000"
                                          placeholder="Let us know if you have any special requests...">{{ old('special_request') }}</textarea>

                                <small class="booking-field-note">
                                    Special requests are subject to availability and may incur additional charges.
                                </small>

                                @error('special_request')
                                    <small class="booking-field-error">
                                        {{ $message }}
                                    </small>
                                @enderror

                            </div>

                        </div>

                    </div>


                    {{-- Payment Method --}}

                    <div class="booking-panel">

                        <div class="booking-panel-heading">

                            <span class="section-eyebrow">
                                YOUR PREFERRED PAYMENT
                            </span>

                            <h2>Payment Method</h2>

                            <p>Please select your preferred payment method.</p>

                        </div>


                        <div class="booking-payment-options">

                            {{-- Bank Transfer --}}

                            <label class="booking-payment-option">

                                <input type="radio"
                                       name="payment_method"
                                       value="bank_transfer"
                                       @checked(old('payment_method') === 'bank_transfer')
                                       required>

                                <div class="booking-payment-icon">

                                    <i data-lucide="landmark"></i>

                                </div>

                                <div class="booking-payment-description">

                                    <strong>Bank Transfer</strong>

                                    <span>
                                        Pay via bank transfer.
                                    </span>

                                </div>

                            </label>


                            {{-- Cash at Villa --}}

                            <label class="booking-payment-option {{ !$isCashEligible ? 'is-disabled' : '' }}"
                                   @if(!$isCashEligible) aria-disabled="true" @endif>

                                <input type="radio"
                                       name="payment_method"
                                       value="cash"
                                       @checked($isCashEligible && old('payment_method') === 'cash')
                                       @disabled(!$isCashEligible)
                                       required>

                                <div class="booking-payment-icon">

                                    <i data-lucide="banknote"></i>

                                </div>

                                <div class="booking-payment-description">

                                    <strong>Cash at Villa</strong>

                                    <span>
                                        Pay in cash upon arrival. Available for bookings made within 3 days before check-in, subject to approval.
                                    </span>

                                </div>

                            </label>

                        </div>

                        @error('payment_method')
                            <small class="booking-field-error">
                                {{ $message }}
                            </small>
                        @enderror


                        <div class="booking-payment-note">

                            <i data-lucide="info"></i>

                        <p>
                            Please reconfirm your reservation and arrange payment
                            within 24 hours of booking or before check-in,
                            whichever comes first. Unconfirmed reservations or those
                            that do not meet payment requirements may be cancelled.
                        </p>

                        </div>

                    </div>

                </div>


                {{-- Right Column --}}

                <aside class="booking-summary-column">

                    <div class="booking-panel booking-summary">

                        <div class="booking-panel-heading">

                            <span class="section-eyebrow">
                                YOUR RESERVATION
                            </span>

                            <h2>Your Stay</h2>

                        </div>


                        {{-- Room Image --}}

                        @php
                            $roomPhotoData = $roomImages->map(fn ($image) => [
                                'src' => asset('storage/' . $image->image_path),
                                'caption' => $image->caption ?: ('Room ' . $room->room_name . ' — ' . $roomType->name),
                            ])->values();
                        @endphp

                        <div class="booking-summary-image">

                            @if($roomImages->isNotEmpty())

                                <button type="button"
                                        class="booking-summary-zoom-btn"
                                        id="roomMainZoomBtn"
                                        aria-label="Enlarge Room {{ $room->room_name }} photo">

                                    <img id="roomMainPhoto"
                                         src="{{ asset('storage/' . $roomImage->image_path) }}"
                                         alt="{{ $roomImage->caption ?: 'Room ' . $room->room_name }}">

                                    <span class="booking-summary-zoom-badge"
                                          aria-hidden="true">

                                        <i data-lucide="maximize-2"></i>

                                    </span>

                                </button>

                                @if($roomImages->count() > 1)

                                    <button type="button"
                                            class="booking-room-arrow booking-room-prev"
                                            id="roomPhotoPrev"
                                            aria-label="Previous room photo">

                                        <i data-lucide="chevron-left"></i>

                                    </button>

                                    <button type="button"
                                            class="booking-room-arrow booking-room-next"
                                            id="roomPhotoNext"
                                            aria-label="Next room photo">

                                        <i data-lucide="chevron-right"></i>

                                    </button>

                                @endif

                            @else

                                <div class="booking-image-placeholder">

                                    <i data-lucide="image"></i>

                                    <span>Room photo unavailable</span>

                                </div>

                            @endif

                        </div>

                        @if($roomImages->count() > 1)

                            <div class="booking-room-thumbnails"
                                 id="roomThumbnails">

                                @foreach($roomImages as $image)

                                    <button type="button"
                                            class="booking-room-thumb {{ $loop->first ? 'is-active' : '' }}"
                                            data-index="{{ $loop->index }}"
                                            aria-label="Select room photo {{ $loop->iteration }}"
                                            aria-pressed="{{ $loop->first ? 'true' : 'false' }}">

                                        <img src="{{ asset('storage/' . $image->image_path) }}"
                                             alt="{{ $image->caption ?: 'Room ' . $room->room_name . ' photo ' . $loop->iteration }}"
                                             loading="lazy">

                                    </button>

                                @endforeach

                            </div>

                        @endif


                        {{-- Room Information --}}

                        <div class="booking-summary-room">

                            <span class="section-eyebrow">
                                {{ $roomType->name }}
                            </span>

                            <h3>Room {{ $room->room_name }}</h3>

                            <p>{{ $roomType->description }}</p>

                        </div>


                        {{-- Included Facility Photos --}}

                        @if($roomImages->isNotEmpty())

    {{-- Room Photo Lightbox --}}

    <dialog class="gallery-lightbox"
            id="bookingRoomLightbox"
            aria-label="Room photograph viewer">

        <button type="button"
                class="gallery-lightbox-close"
                id="roomLightboxClose"
                aria-label="Close photograph">

            <i data-lucide="x"></i>

        </button>

        <button type="button"
                class="gallery-lightbox-prev"
                id="roomLightboxPrev"
                aria-label="Previous photograph">

            <i data-lucide="chevron-left"></i>

        </button>

        <figure class="gallery-lightbox-content">

            <img id="roomLightboxImage"
                 alt="Room photograph">

            <figcaption id="roomLightboxCaption"></figcaption>

            <span class="gallery-lightbox-counter"
                  id="roomLightboxCounter"></span>

        </figure>

        <button type="button"
                class="gallery-lightbox-next"
                id="roomLightboxNext"
                aria-label="Next photograph">

            <i data-lucide="chevron-right"></i>

        </button>

    </dialog>

@endif

@if($facilityPhotos->isNotEmpty())

                            <div class="booking-summary-facilities">

                                <span class="section-eyebrow">
                                    INCLUDED FACILITIES
                                </span>

                                <div class="booking-facility-grid">

                                    @foreach($facilityPhotos as $facility)

                                        <button type="button"
                                                class="booking-facility-card"
                                                data-src="{{ asset('storage/' . $facility->image_path) }}"
                                                data-caption="{{ $facility->name }}"
                                                aria-label="View {{ $facility->name }} photo">

                                            <div class="booking-facility-thumb">

                                                <img src="{{ asset('storage/' . $facility->image_path) }}"
                                                     alt="{{ $facility->name }}"
                                                     loading="lazy">

                                                <span class="booking-facility-zoom"
                                                      aria-hidden="true">

                                                    <i data-lucide="maximize-2"></i>

                                                </span>

                                            </div>

                                            <span class="booking-facility-name">
                                                {{ $facility->name }}
                                            </span>

                                        </button>

                                    @endforeach

                                </div>

                            </div>

                        @endif


                        {{-- Stay Details --}}

                        <div class="booking-summary-details">

                            <div class="booking-summary-item">

                                <i data-lucide="calendar-days"></i>

                                <div>

                                    <span>CHECK-IN</span>

                                    <strong>
                                        {{ \Carbon\Carbon::parse($checkIn)->format('d M Y') }}
                                    </strong>

                                </div>

                            </div>


                            <div class="booking-summary-item">

                                <i data-lucide="calendar-days"></i>

                                <div>

                                    <span>CHECK-OUT</span>

                                    <strong>
                                        {{ \Carbon\Carbon::parse($checkOut)->format('d M Y') }}
                                    </strong>

                                </div>

                            </div>


                            <div class="booking-summary-item">

                                <i data-lucide="users"></i>

                                <div>

                                    <span>GUESTS</span>

                                    <strong>
                                        {{ $guests }}
                                        {{ $guests == 1 ? 'Guest' : 'Guests' }}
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


                        {{-- Price Details --}}

                        <div class="booking-price-details">

                            <span class="section-eyebrow">
                                ROOM ONLY
                            </span>

                            <div class="booking-price-row">

                                <span>Price per night</span>

                                <strong>
                                    IDR {{ number_format($pricePerNight, 0, ',', '.') }}
                                </strong>

                            </div>

                            <div class="booking-price-row">

                                <span>Length of stay</span>

                                <strong>
                                    {{ $nights }}
                                    {{ $nights == 1 ? 'night' : 'nights' }}
                                </strong>

                            </div>

                        </div>


                        {{-- Total Price --}}

                        <div class="booking-grand-total">

                            <span>Total Price</span>

                            <strong>
                                IDR {{ number_format($totalPrice, 0, ',', '.') }}
                            </strong>

                            <p>
                                Room only. Breakfast and additional
                                services are not included.
                            </p>

                        </div>


                      {{-- Confirm Booking Button --}}

                        <button type="submit"
                                class="booking-request-btn"
                                id="requestBookingBtn">

                            Confirm Booking

                            <i data-lucide="arrow-up-right"></i>

                        </button>

                        <p class="booking-confirmation-note">

                            Our team will contact you to reconfirm your reservation.

                        </p>

                        {{-- Back to Available Rooms --}}

                        <a href="{{ route('website.availability', [
                            'check_in' => $checkIn,
                            'check_out' => $checkOut,
                            'guests' => $guests
                        ]) }}" class="booking-back-link">

                            <i data-lucide="arrow-left"></i>

                            Back to available rooms

                        </a>

                    </div>

                </aside>

            </div>

        </form>

    </div>

</section>

@if($roomImages->isNotEmpty())

    {{-- Room Photo Lightbox --}}

    <dialog class="gallery-lightbox"
            id="bookingRoomLightbox"
            aria-label="Room photograph viewer">

        <button type="button"
                class="gallery-lightbox-close"
                id="roomLightboxClose"
                aria-label="Close photograph">

            <i data-lucide="x"></i>

        </button>

        <button type="button"
                class="gallery-lightbox-prev"
                id="roomLightboxPrev"
                aria-label="Previous photograph">

            <i data-lucide="chevron-left"></i>

        </button>

        <figure class="gallery-lightbox-content">

            <img id="roomLightboxImage"
                 alt="Room photograph">

            <figcaption id="roomLightboxCaption"></figcaption>

            <span class="gallery-lightbox-counter"
                  id="roomLightboxCounter"></span>

        </figure>

        <button type="button"
                class="gallery-lightbox-next"
                id="roomLightboxNext"
                aria-label="Next photograph">

            <i data-lucide="chevron-right"></i>

        </button>

    </dialog>

@endif

@if($facilityPhotos->isNotEmpty())

    {{-- Facility Photo Lightbox --}}

    <dialog class="gallery-lightbox"
            id="bookingFacilityLightbox"
            aria-label="Facility photograph viewer">

        <button type="button"
                class="gallery-lightbox-close"
                id="facilityLightboxClose"
                aria-label="Close photograph">

            <i data-lucide="x"></i>

        </button>

        <button type="button"
                class="gallery-lightbox-prev"
                id="facilityLightboxPrev"
                aria-label="Previous photograph">

            <i data-lucide="chevron-left"></i>

        </button>

        <figure class="gallery-lightbox-content">

            <img id="facilityLightboxImage"
                 alt="Facility photograph">

            <figcaption id="facilityLightboxCaption"></figcaption>

            <span class="gallery-lightbox-counter"
                  id="facilityLightboxCounter"></span>

        </figure>

        <button type="button"
                class="gallery-lightbox-next"
                id="facilityLightboxNext"
                aria-label="Next photograph">

            <i data-lucide="chevron-right"></i>

        </button>

    </dialog>

@endif

@endsection

@push('scripts')

<script>

document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('guestBookingForm');

    const submitBtn = document.getElementById('requestBookingBtn');

    if (!form || !submitBtn) return;

    let isSubmitting = false;

    form.addEventListener('submit', function (event) {

        if (isSubmitting) {

            event.preventDefault();

            return;

        }

        isSubmitting = true;

        submitBtn.disabled = true;

        submitBtn.innerHTML = `
            <span class="booking-spinner"></span>
            Processing Reservation...
        `;

    });

    window.addEventListener('pageshow', function () {

        isSubmitting = false;

        submitBtn.disabled = false;

        submitBtn.innerHTML = `
            Confirm Booking
            <i data-lucide="arrow-up-right"></i>
        `;

        if (window.lucide) {

            lucide.createIcons();

        }

    });

});

document.addEventListener('DOMContentLoaded', function () {

    function setupLightbox(items, config) {
        const lightbox = document.getElementById(config.dialogId);

        if (!items.length || !lightbox) return null;

        const lightboxImage = document.getElementById(config.imageId);
        const lightboxCaption = document.getElementById(config.captionId);
        const counter = document.getElementById(config.counterId);
        const closeButton = document.getElementById(config.closeId);
        const prevButton = document.getElementById(config.prevId);
        const nextButton = document.getElementById(config.nextId);

        let currentIndex = 0;
        let previousFocus = null;
        let previousOverflow = '';

        function showImage(index) {
            currentIndex = (index + items.length) % items.length;

            const item = items[currentIndex];

            lightboxImage.src = item.src;
            lightboxImage.alt = item.caption;
            lightboxCaption.textContent = item.caption;
            counter.textContent = (currentIndex + 1) + ' / ' + items.length;

            prevButton.hidden = items.length <= 1;
            nextButton.hidden = items.length <= 1;
        }

        function openAt(index, triggerEl) {
            previousFocus = triggerEl || document.activeElement;
            previousOverflow = document.body.style.overflow;

            showImage(index);

            lightbox.showModal();

            document.body.style.overflow = 'hidden';

            closeButton.focus();
        }

        closeButton.addEventListener('click', function () {
            lightbox.close();
        });

        lightbox.addEventListener('close', function () {
            document.body.style.overflow = previousOverflow;
            previousFocus?.focus();
        });

        prevButton.addEventListener('click', function () {
            showImage(currentIndex - 1);
        });

        nextButton.addEventListener('click', function () {
            showImage(currentIndex + 1);
        });

        lightbox.addEventListener('click', function (event) {
            if (event.target === lightbox) {
                lightbox.close();
            }
        });

        lightbox.addEventListener('keydown', function (event) {
            if (event.key === 'ArrowLeft') {
                event.preventDefault();
                showImage(currentIndex - 1);
            }

            if (event.key === 'ArrowRight') {
                event.preventDefault();
                showImage(currentIndex + 1);
            }
        });

        return { openAt };
    }

    // Room Photo Carousel & Lightbox

    const roomPhotos = @json($roomPhotoData);
    const roomMainPhoto = document.getElementById('roomMainPhoto');
    const roomMainZoomBtn = document.getElementById('roomMainZoomBtn');
    const roomPrevBtn = document.getElementById('roomPhotoPrev');
    const roomNextBtn = document.getElementById('roomPhotoNext');
    const roomThumbs = Array.from(document.querySelectorAll('.booking-room-thumb'));

    let activeRoomIndex = 0;

    function setActiveRoomPhoto(index) {
        if (!roomPhotos.length || !roomMainPhoto) return;

        activeRoomIndex = (index + roomPhotos.length) % roomPhotos.length;

        const photo = roomPhotos[activeRoomIndex];

        roomMainPhoto.src = photo.src;
        roomMainPhoto.alt = photo.caption;

        roomThumbs.forEach(function (thumb, idx) {
            const isActive = idx === activeRoomIndex;
            thumb.classList.toggle('is-active', isActive);
            thumb.setAttribute('aria-pressed', String(isActive));
        });
    }

    roomPrevBtn?.addEventListener('click', function () {
        setActiveRoomPhoto(activeRoomIndex - 1);
    });

    roomNextBtn?.addEventListener('click', function () {
        setActiveRoomPhoto(activeRoomIndex + 1);
    });

    roomThumbs.forEach(function (thumb, index) {
        thumb.addEventListener('click', function () {
            setActiveRoomPhoto(index);
        });
    });

    const roomLightbox = setupLightbox(roomPhotos, {
        dialogId: 'bookingRoomLightbox',
        imageId: 'roomLightboxImage',
        captionId: 'roomLightboxCaption',
        counterId: 'roomLightboxCounter',
        closeId: 'roomLightboxClose',
        prevId: 'roomLightboxPrev',
        nextId: 'roomLightboxNext',
    });

    roomMainZoomBtn?.addEventListener('click', function () {
        roomLightbox?.openAt(activeRoomIndex, roomMainZoomBtn);
    });

    // Facility Photo Lightbox

    const facilityCards = Array.from(
        document.querySelectorAll('.booking-facility-card')
    );

    const facilityItems = facilityCards.map(function (card) {
        return {
            src: card.dataset.src,
            caption: card.dataset.caption,
        };
    });

    const facilityLightbox = setupLightbox(facilityItems, {
        dialogId: 'bookingFacilityLightbox',
        imageId: 'facilityLightboxImage',
        captionId: 'facilityLightboxCaption',
        counterId: 'facilityLightboxCounter',
        closeId: 'facilityLightboxClose',
        prevId: 'facilityLightboxPrev',
        nextId: 'facilityLightboxNext',
    });

    facilityCards.forEach(function (card, index) {
        card.addEventListener('click', function () {
            facilityLightbox?.openAt(index, card);
        });
    });

});

</script>

@endpush
