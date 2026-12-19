
@extends('website.layouts.app')

@section('title', 'About Us | Krish Villa Ubud')

@section('content')

{{-- ==================================================
     02. ABOUT VILLA
================================================== --}}

@php

    // Main Villa Image
    $firstImage = $heroImage;

    // Additional About Us Image
    $secondImage = $aboutImage
        ?? $villaImages->values()->get(1);

    // Property Description
    $paragraphs = collect(
        preg_split(
            '/\R+/',
            trim($profile?->description ?? ''),
            -1,
            PREG_SPLIT_NO_EMPTY
        )
    )->values();

    // Additional About Us Title
    $secondTitle = $profile?->about_title
        ?: 'A Sanctuary in Nature';

    // Additional About Us Description
    $aboutParagraphs = collect(
        preg_split(
            '/\R+/',
            trim($profile?->about_description ?? ''),
            -1,
            PREG_SPLIT_NO_EMPTY
        )
    )->values();

    // Preserve existing content before new data is entered
    $hasCustomAbout = $aboutParagraphs->isNotEmpty();

    $firstParagraphs = $hasCustomAbout
        ? $paragraphs
        : $paragraphs->take(1);

    $secondParagraphs = $hasCustomAbout
        ? $aboutParagraphs
        : $paragraphs->skip(1);

@endphp

<section class="about-page-section">

    <div class="about-pattern"></div>

    <div class="website-container">

        {{-- First Section --}}

        <div class="about-story-row">

            <div class="about-story-image">

                @if($firstImage)

                    <img src="{{ asset('storage/' . $firstImage->image_path) }}"
                         alt="{{ $firstImage->caption ?: 'Krish Villa Ubud' }}">

                @else

                    <img src="{{ asset('images/login-bg.jpg') }}"
                         alt="Krish Villa Ubud">

                @endif

            </div>

            <div class="about-story-content">

                <h2>
                    {{ $profile?->name ?: 'Krish Villa Ubud' }}
                </h2>

                <div class="about-story-divider"></div>

                @foreach($firstParagraphs as $paragraph)

                    <p>{{ $paragraph }}</p>

                @endforeach

            </div>

        </div>


        {{-- Second Section --}}

        @if($secondParagraphs->isNotEmpty())

            <div class="about-story-row about-story-reverse">

                <div class="about-story-image">

                    @if($secondImage)

                        <img src="{{ asset('storage/' . $secondImage->image_path) }}"
                             alt="{{ $secondImage->caption ?: 'Krish Villa surroundings' }}"
                             loading="lazy">

                    @elseif($firstImage)

                        <img src="{{ asset('storage/' . $firstImage->image_path) }}"
                             alt="Krish Villa Ubud"
                             loading="lazy">

                    @else

                        <img src="{{ asset('images/login-bg.jpg') }}"
                             alt="Krish Villa Ubud"
                             loading="lazy">

                    @endif

                </div>

                <div class="about-story-content">

                    <h2>{{ $secondTitle }}</h2>

                    <div class="about-story-divider"></div>

                    @foreach($secondParagraphs as $paragraph)

                        <p>{{ $paragraph }}</p>

                    @endforeach

                </div>

            </div>

        @endif

    </div>

</section>

@endsection
