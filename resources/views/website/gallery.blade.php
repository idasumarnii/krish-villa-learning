
@extends('website.layouts.app')

@section('title', 'Gallery | Krish Villa Ubud')

@section('content')

<section class="gallery-page">

    <div class="about-pattern"></div>

    <div class="website-container">

        <h1 class="gallery-sr-only">Gallery</h1>

        {{-- Gallery Filters --}}

        <div class="gallery-filters">

            <button type="button"
                    class="gallery-filter is-active"
                    data-filter="rooms"
                    aria-pressed="true">
                Rooms
            </button>

            <button type="button"
                    class="gallery-filter"
                    data-filter="facilities"
                    aria-pressed="false">
                Facilities & Services
            </button>

        </div>


        {{-- ==================================================
             01. ROOM TYPES GALLERY
        ================================================== --}}

        <div class="gallery-category"
             data-gallery-category="rooms">

            @php
                $galleryRoomTypes = $roomTypes->filter(
                    fn($roomType) => $roomType->images
                        ->contains(fn($image) => !empty($image->image_path))
                );
            @endphp

            @forelse($galleryRoomTypes as $roomType)

                @php
                    $roomPhotos = $roomType->images
                        ->filter(fn($image) => !empty($image->image_path))
                        ->sortByDesc('is_primary')
                        ->values();

                    $totalPhotos = $roomPhotos->count();
                @endphp

                <div class="gallery-room-group">

                    <div class="gallery-room-heading">

                        <h2>{{ $roomType->name }}</h2>

                        <div class="gallery-room-divider"></div>

                    </div>

                    <div class="gallery-grid">

                        @foreach($roomPhotos as $index => $image)

                            <button type="button"
                                    class="gallery-item
                                    {{ $index >= 3 ? 'gallery-extra-photo' : '' }}
                                    {{ $index === 2 && $totalPhotos > 3 ? 'gallery-has-more' : '' }}"

                                    data-src="{{ asset('storage/' . $image->image_path) }}"

                                    data-caption="{{ $image->caption ?: $roomType->name }}"

                                    aria-label="{{ $index === 2 && $totalPhotos > 3
                                        ? 'View more photos of ' . $roomType->name
                                        : 'View ' . ($image->caption ?: $roomType->name) }}"

                                    @if($index >= 3) hidden @endif>

                                @if($index < 3)

                                    <img
                                        src="{{ asset('storage/' . $image->image_path) }}"
                                        alt="{{ $image->caption ?: $roomType->name }}"
                                        loading="lazy">

                                    @if($index === 2 && $totalPhotos > 3)

                                        <span class="gallery-more-overlay">

                                            <i data-lucide="images"></i>

                                            <span>VIEW MORE</span>

                                            <i data-lucide="arrow-right"></i>

                                        </span>

                                    @else

                                        <span class="gallery-image-overlay">

                                            <i data-lucide="maximize-2"></i>

                                        </span>

                                    @endif

                                @endif

                            </button>

                        @endforeach

                    </div>

                </div>

            @empty

                <div class="gallery-empty">
                    <p>No room photographs available.</p>
                </div>

            @endforelse

        </div>

{{-- ==================================================
     03. FACILITIES & SERVICES GALLERY
================================================== --}}

<div class="gallery-category"
     data-gallery-category="facilities"
     hidden>

    @php

        $galleryFacilities = $facilities
            ->filter(fn($facility) => !empty($facility->image_path));

        $propertyFacilities = $galleryFacilities
            ->where('category', 'property');

        $additionalServices = $galleryFacilities
            ->where('category', 'service');

    @endphp


    {{-- Villa Facilities --}}

    @if($propertyFacilities->isNotEmpty())

        <div class="gallery-facility-group">

            <div class="gallery-room-heading">

                <h2>Villa Facilities</h2>

                <div class="gallery-room-divider"></div>

                <p class="gallery-group-description">

                    Available according to your selected room type.

                </p>

            </div>

            <div class="gallery-grid gallery-facility-grid">

                @foreach($propertyFacilities as $facility)

                    <article class="gallery-facility-card">

                        <button type="button"
                                class="gallery-item"
                                data-src="{{ asset('storage/' . $facility->image_path) }}"
                                data-caption="{{ $facility->name }}"
                                aria-label="View {{ $facility->name }}">

                            <img
                                src="{{ asset('storage/' . $facility->image_path) }}"
                                alt="{{ $facility->name }}"
                                loading="lazy">

                            <span class="gallery-image-overlay">

                                <i data-lucide="maximize-2"></i>

                            </span>

                        </button>

                        <h3>{{ $facility->name }}</h3>

                    </article>

                @endforeach

            </div>

        </div>

    @endif


    {{-- Additional Services --}}

    @if($additionalServices->isNotEmpty())

        <div class="gallery-facility-group">

            <div class="gallery-room-heading">

                <h2>Additional Services</h2>

                <div class="gallery-room-divider"></div>

                <p class="gallery-group-description">

                    Available upon request at an additional charge.

                </p>

            </div>

            <div class="gallery-grid gallery-facility-grid">

                @foreach($additionalServices as $facility)

                    <article class="gallery-facility-card">

                        <button type="button"
                                class="gallery-item"
                                data-src="{{ asset('storage/' . $facility->image_path) }}"
                                data-caption="{{ $facility->name }}"
                                aria-label="View {{ $facility->name }}">

                            <img
                                src="{{ asset('storage/' . $facility->image_path) }}"
                                alt="{{ $facility->name }}"
                                loading="lazy">

                            <span class="gallery-image-overlay">

                                <i data-lucide="maximize-2"></i>

                            </span>

                        </button>

                        <h3>{{ $facility->name }}</h3>

                    </article>

                @endforeach

            </div>

        </div>

    @endif


    {{-- Empty Gallery --}}

    @if($galleryFacilities->isEmpty())

        <div class="gallery-empty">

            <p>No facility photographs available.</p>

        </div>

    @endif

</div>

</section>


{{-- ==================================================
     GALLERY LIGHTBOX
================================================== --}}

<dialog class="gallery-lightbox"
        id="galleryLightbox"
        aria-label="Gallery photograph viewer">

    <button type="button"
            class="gallery-lightbox-close"
            id="galleryClose"
            aria-label="Close photograph">

        <i data-lucide="x"></i>

    </button>

    <button type="button"
            class="gallery-lightbox-prev"
            id="galleryPrev"
            aria-label="Previous photograph">

        <i data-lucide="chevron-left"></i>

    </button>

    <figure class="gallery-lightbox-content">

        <img id="galleryLightboxImage"
             alt="Gallery photograph">

        <figcaption id="galleryLightboxCaption"></figcaption>

        <span class="gallery-lightbox-counter"
              id="galleryCounter"></span>

    </figure>

    <button type="button"
            class="gallery-lightbox-next"
            id="galleryNext"
            aria-label="Next photograph">

        <i data-lucide="chevron-right"></i>

    </button>

</dialog>

@endsection


@push('scripts')

<script>

document.addEventListener('DOMContentLoaded', function () {

    const filters = document.querySelectorAll('.gallery-filter');

    const categories = document.querySelectorAll('.gallery-category');

    const items = Array.from(
        document.querySelectorAll('.gallery-item')
    );

    const lightbox = document.getElementById('galleryLightbox');

    const lightboxImage = document.getElementById('galleryLightboxImage');

    const lightboxCaption = document.getElementById('galleryLightboxCaption');

    const counter = document.getElementById('galleryCounter');

    const closeButton = document.getElementById('galleryClose');

    const prevButton = document.getElementById('galleryPrev');

    const nextButton = document.getElementById('galleryNext');

    let visibleItems = [];

    let currentIndex = 0;

    let previousFocus = null;

    let previousOverflow = '';


    // Gallery Category Filter

    function applyFilter(category) {

        filters.forEach(function (button) {

            const active = button.dataset.filter === category;

            button.classList.toggle('is-active', active);

            button.setAttribute('aria-pressed', String(active));

        });

        categories.forEach(function (section) {

            section.hidden =
                section.dataset.galleryCategory !== category;

        });

    }


    // Default Category

    applyFilter('rooms');


    // Filter Buttons

    filters.forEach(function (filter) {

        filter.addEventListener('click', function () {

            applyFilter(filter.dataset.filter);

        });

    });


    // Display Photograph

    function showImage(index) {

        if (!visibleItems.length) {
            return;
        }

        currentIndex = (
            index + visibleItems.length
        ) % visibleItems.length;

        const item = visibleItems[currentIndex];

        lightboxImage.src = item.dataset.src;

        lightboxImage.alt = item.dataset.caption;

        lightboxCaption.textContent = item.dataset.caption;

        counter.textContent =
            (currentIndex + 1) + ' / ' + visibleItems.length;

        prevButton.hidden = visibleItems.length <= 1;

        nextButton.hidden = visibleItems.length <= 1;

    }


    // Open Photograph

    items.forEach(function (item) {

        item.addEventListener('click', function () {

            const group =
                item.closest('.gallery-room-group') ||
                item.closest('.gallery-facility-group') ||
                item.closest('.gallery-category');

            if (!group) {
                return;
            }

            visibleItems = Array.from(
                group.querySelectorAll('.gallery-item')
            );

            const index = visibleItems.indexOf(item);

            if (index === -1) {
                return;
            }

            previousFocus = item;

            previousOverflow = document.body.style.overflow;

            showImage(index);

            lightbox.showModal();

            document.body.style.overflow = 'hidden';

            closeButton.focus();

        });

    });


    // Close Lightbox

    closeButton.addEventListener('click', function () {

        lightbox.close();

    });

    lightbox.addEventListener('close', function () {

        document.body.style.overflow = previousOverflow;

        previousFocus?.focus();

    });


    // Previous & Next Photograph

    prevButton.addEventListener('click', function () {

        showImage(currentIndex - 1);

    });

    nextButton.addEventListener('click', function () {

        showImage(currentIndex + 1);

    });


    // Close When Clicking Outside

    lightbox.addEventListener('click', function (event) {

        if (event.target === lightbox) {

            lightbox.close();

        }

    });


    // Keyboard Navigation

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

});

</script>

@endpush
