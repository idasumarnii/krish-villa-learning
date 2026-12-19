
@extends('website.layouts.app')

@section('title', 'Krish Villa Ubud | A Hidden Retreat in the Jungle')

@section('content')

{{-- ==================================================
     01. HERO BANNER
================================================== --}}

@php
    $heroImage = $heroImages->first();
@endphp

<section class="hero-section hero-static" id="home">

    <div class="hero-slides">

        <div class="hero-slide active">

            <img src="{{ $heroImage
                ? asset('storage/' . $heroImage->image_path)
                : asset('images/login-bg.jpg') }}"
                 alt="{{ $heroImage?->caption ?: 'Krish Villa Ubud' }}"
                 loading="eager"
                 fetchpriority="high">

        </div>

    </div>

    <div class="hero-overlay"></div>

    <div class="hero-content">

        <h1>A Hidden Retreat in the Jungle</h1>

        <div class="hero-divider"></div>

        <p class="hero-location">
            BALI &middot; INDONESIA
        </p>

    </div>

</section>

{{-- ==================================================
     02. WELCOME TO KRISH VILLA
================================================== --}}

<section class="about-villa-section" id="about">

    <div class="about-pattern"></div>

    <div class="website-container">

        <div class="about-villa-content">

            <span class="about-eyebrow">
                WELCOME TO
            </span>

            <h2 class="about-villa-title">
                KRISH VILLA UBUD
            </h2>

            <div class="about-villa-divider"></div>

            <div class="about-villa-description">

                @if(!empty($profile?->description))

                    @foreach(preg_split('/\R+/', trim($profile->description), -1, PREG_SPLIT_NO_EMPTY) as $paragraph)

                        <p>{{ $paragraph }}</p>

                    @endforeach

                @endif

            </div>

        </div>

    </div>

</section>

{{-- ==================================================
     03. COLLECTIONS
================================================== --}}

@php

    $collectionImages = $villaImages
        ->concat(
            $roomTypes->flatMap(function ($roomType) {
                return $roomType->images
                    ->sortByDesc('is_primary');
            })
        )
        ->filter(function ($image) use ($heroImage) {
            return !empty($image->image_path)
                && $image->image_path !== $heroImage?->image_path;
        })
        ->unique('image_path')
        ->values();

@endphp

<section class="collection-section" id="collection">

    <div class="about-pattern"></div>

    <div class="collection-heading">

        <h2>Collections</h2>

        <div class="collection-divider"></div>

    </div>

    @if($collectionImages->isNotEmpty())

        <div class="collection-carousel"
             aria-label="Krish Villa photo collections">

            <div class="collection-track"
                 id="collectionTrack"
                 tabindex="0"
                 aria-label="Browse villa photographs">

                @foreach($collectionImages as $image)

                    <button type="button"
                            class="collection-slide"
                            data-index="{{ $loop->index }}"
                            aria-label="View photograph {{ $loop->iteration }}">

                        <img src="{{ asset('storage/' . $image->image_path) }}"
                             alt="{{ $image->caption ?: 'Krish Villa Ubud Collection ' . $loop->iteration }}"
                             loading="lazy">

                    </button>

                @endforeach

            </div>

            @if($collectionImages->count() > 1)

                <button type="button"
                        class="collection-arrow collection-prev"
                        id="collectionPrev"
                        aria-label="Previous photograph">

                    <i data-lucide="chevron-left"></i>

                </button>

                <button type="button"
                        class="collection-arrow collection-next"
                        id="collectionNext"
                        aria-label="Next photograph">

                    <i data-lucide="chevron-right"></i>

                </button>

            @endif

        </div>

        @if($collectionImages->count() > 1)

            <div class="collection-pagination">

                @foreach($collectionImages as $image)

                    <button type="button"
                            class="collection-dot"
                            data-index="{{ $loop->index }}"
                            aria-label="View photograph {{ $loop->iteration }}">

                    </button>

                @endforeach

            </div>

        @endif

    @else

        <div class="collection-empty">

            Our photo collection will be available soon.

        </div>

    @endif

</section>


{{-- ==================================================
     04. FIND YOUR PERFECT STAY
================================================== --}}

<section class="booking-section" id="booking">

    <div class="website-container">

        <div class="booking-heading">

            <span class="section-eyebrow">
                RESERVE YOUR ESCAPE
            </span>

            <h2>Find Your Perfect Stay</h2>

        </div>

        <form class="booking-bar"
            id="bookingForm"
            method="GET"
            action="{{ route('website.accommodation') }}">

            {{-- Check-in --}}

            <div class="booking-field">

                <label for="check_in">
                    CHECK-IN
                </label>

                <div class="booking-input">

                    <i data-lucide="calendar-days"></i>

                    <input type="date"
                           name="check_in"
                           id="check_in"
                           min="{{ now('Asia/Makassar')->toDateString() }}"
                           value="{{ now('Asia/Makassar')->toDateString() }}"
                           required>

                </div>

            </div>

            {{-- Check-out --}}

            <div class="booking-field">

                <label for="check_out">
                    CHECK-OUT
                </label>

                <div class="booking-input">

                    <i data-lucide="calendar-days"></i>

                    <input type="date"
                        name="check_out"
                        id="check_out"
                        min="{{ now('Asia/Makassar')->addDay()->toDateString() }}"
                        max="{{ now('Asia/Makassar')->addDays(30)->toDateString() }}"
                        value="{{ now('Asia/Makassar')->addDay()->toDateString() }}"
                        required>
                </div>

            </div>

            {{-- Number of Guests --}}

            <div class="booking-field">

                <label for="guests">
                    GUESTS
                </label>

                <div class="booking-input">

                    <i data-lucide="users"></i>

                    <select name="guests"
                            id="guests"
                            required>

                        <option value="1">
                            1 Guest
                        </option>

                        <option value="2" selected>
                            2 Guests
                        </option>

                    </select>

                </div>

            </div>

            {{-- Check Availability --}}

            <button type="submit" class="booking-submit">

                <span>Check Availability</span>

                <i data-lucide="arrow-up-right"></i>

            </button>

        </form>

    </div>

</section>

@endsection


@push('scripts')

<script>

    document.addEventListener('DOMContentLoaded', function () {


/*
|--------------------------------------------------------------------------
| Booking Date Selection
|--------------------------------------------------------------------------
*/

const checkIn = document.getElementById('check_in');
const checkOut = document.getElementById('check_out');

if (checkIn && checkOut) {

    const MAX_STAY_NIGHTS = 30;

    function addDays(date, days) {

        const result = new Date(
            date + 'T00:00:00Z'
        );

        result.setUTCDate(
            result.getUTCDate() + days
        );

        return result.toISOString().slice(0, 10);

    }

    function updateCheckOut() {

        if (!checkIn.value) {
            return;
        }

        const minimumCheckOut = addDays(
            checkIn.value,
            1
        );

        const maximumCheckOut = addDays(
            checkIn.value,
            MAX_STAY_NIGHTS
        );

        checkOut.min = minimumCheckOut;
        checkOut.max = maximumCheckOut;

        if (
            !checkOut.value ||
            checkOut.value < minimumCheckOut
        ) {

            checkOut.value = minimumCheckOut;

        } else if (
            checkOut.value > maximumCheckOut
        ) {

            checkOut.value = maximumCheckOut;

        }

    }

    checkIn.addEventListener(
        'change',
        updateCheckOut
    );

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

    updateCheckOut();

}

        /*
        |--------------------------------------------------------------------------
        | Collections Carousel
        |--------------------------------------------------------------------------
        */

        const track = document.getElementById(
            'collectionTrack'
        );

        if (!track) {
            return;
        }

        const slides = Array.from(
            track.querySelectorAll('.collection-slide')
        );

        const dots = Array.from(
            document.querySelectorAll('.collection-dot')
        );

        const prevButton = document.getElementById(
            'collectionPrev'
        );

        const nextButton = document.getElementById(
            'collectionNext'
        );

        if (!slides.length) {
            return;
        }

        let activeIndex = 0;
        let scrollTimer;

        const reducedMotion = window.matchMedia(
            '(prefers-reduced-motion: reduce)'
        );


        function updateActiveSlide(index) {

            activeIndex = index;

            slides.forEach(function (slide, i) {

                slide.classList.toggle(
                    'is-active',
                    i === index
                );

                slide.setAttribute(
                    'aria-pressed',
                    String(i === index)
                );

            });

            dots.forEach(function (dot, i) {

                dot.classList.toggle(
                    'is-active',
                    i === index
                );

                if (i === index) {

                    dot.setAttribute('aria-current', 'true');

                } else {

                    dot.removeAttribute('aria-current');

                }

            });

        }


        function goToSlide(index, smooth = true) {

            index = (
                index + slides.length
            ) % slides.length;

            const slide = slides[index];

            const trackRect =
                track.getBoundingClientRect();

            const slideRect =
                slide.getBoundingClientRect();

            const targetScroll =
                track.scrollLeft +
                slideRect.left -
                trackRect.left -
                (track.clientWidth - slide.offsetWidth) / 2;

            track.scrollTo({

                left: targetScroll,

                behavior: smooth && !reducedMotion.matches
                    ? 'smooth'
                    : 'instant'

            });

            updateActiveSlide(index);

        }


        prevButton?.addEventListener('click', function () {

            goToSlide(activeIndex - 1);

        });


        nextButton?.addEventListener('click', function () {

            goToSlide(activeIndex + 1);

        });


        slides.forEach(function (slide, index) {

            slide.addEventListener('click', function () {

                goToSlide(index);

            });

        });


        dots.forEach(function (dot, index) {

            dot.addEventListener('click', function () {

                goToSlide(index);

            });

        });


        track.addEventListener('keydown', function (event) {

            if (event.key === 'ArrowLeft') {

                event.preventDefault();

                goToSlide(activeIndex - 1);

            }

            if (event.key === 'ArrowRight') {

                event.preventDefault();

                goToSlide(activeIndex + 1);

            }

        });


        track.addEventListener('scroll', function () {

            clearTimeout(scrollTimer);

            scrollTimer = setTimeout(function () {

                const trackRect =
                    track.getBoundingClientRect();

                const center =
                    trackRect.left + track.clientWidth / 2;

                let nearestIndex = 0;
                let nearestDistance = Infinity;

                slides.forEach(function (slide, index) {

                    const rect =
                        slide.getBoundingClientRect();

                    const slideCenter =
                        rect.left + rect.width / 2;

                    const distance = Math.abs(
                        slideCenter - center
                    );

                    if (distance < nearestDistance) {

                        nearestDistance = distance;
                        nearestIndex = index;

                    }

                });

                updateActiveSlide(nearestIndex);

            }, 150);

        }, { passive: true });


        window.addEventListener('resize', function () {

            goToSlide(activeIndex, false);

        });


        requestAnimationFrame(function () {

            goToSlide(
                Math.floor(slides.length / 2),
                false
            );

        });

    });

</script>

@endpush
