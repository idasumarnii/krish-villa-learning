
@extends('website.layouts.app')

@section('title', 'Contact | Krish Villa Ubud')

@section('content')

@php

    $whatsapp = preg_replace(
        '/[^0-9]/',
        '',
        $profile?->whatsapp ?? ''
    );

    if (str_starts_with($whatsapp, '0')) {
        $whatsapp = '62' . substr($whatsapp, 1);
    }

    $phone = preg_replace(
        '/[^0-9+]/',
        '',
        $profile?->phone ?? ''
    );

@endphp

<section class="contact-page">

    <div class="about-pattern"></div>

    <div class="website-container">

        <div class="contact-layout">

            {{-- Villa Photograph --}}

            <div class="contact-image">

                @if($contactImage && $contactImage->image_path)

                    <img
                        src="{{ asset('storage/' . $contactImage->image_path) }}"
                        alt="{{ $profile?->name ?? 'Krish Villa Ubud' }}">

                @else

                    <img
                        src="{{ asset('images/login-bg.jpg') }}"
                        alt="Krish Villa Ubud">

                @endif

            </div>


            {{-- Contact Information --}}

            <div class="contact-content">

                <span class="contact-eyebrow">
                    WE ARE HERE TO HELP
                </span>

                <h1>Get in Touch</h1>

                <div class="contact-divider"></div>

                <p class="contact-intro">

                    Whether you are planning your stay or have
                    any questions about our villa, we would
                    love to hear from you.

                </p>


                <div class="contact-information">


                    {{-- Address --}}

                    @if($profile?->address)

                        <div class="contact-info-item">

                            <div class="contact-info-icon">
                                <i data-lucide="map-pin"></i>
                            </div>

                            <div class="contact-info-text">

                                <h3>Our Location</h3>

                                <p>{{ $profile->address }}</p>

                                @if($profile->maps_url)

                                    <a
                                        href="{{ $profile->maps_url }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="contact-directions">

                                        Get Directions

                                        <i data-lucide="arrow-up-right"></i>

                                    </a>

                                @endif

                            </div>

                        </div>

                    @endif


                    {{-- Phone --}}

                    @if($phone)

                        <div class="contact-info-item">

                            <div class="contact-info-icon">
                                <i data-lucide="phone"></i>
                            </div>

                            <div class="contact-info-text">

                                <h3>Phone</h3>

                                <a href="tel:{{ $phone }}">
                                    {{ $profile->phone }}
                                </a>

                            </div>

                        </div>

                    @endif


                    {{-- Email --}}

                    @if($profile?->email)

                        <div class="contact-info-item">

                            <div class="contact-info-icon">
                                <i data-lucide="mail"></i>
                            </div>

                            <div class="contact-info-text">

                                <h3>Email</h3>

                                <a href="mailto:{{ $profile->email }}">
                                    {{ $profile->email }}
                                </a>

                            </div>

                        </div>

                    @endif


                    {{-- WhatsApp --}}

                    @if($whatsapp)

                        <div class="contact-info-item">

                            <div class="contact-info-icon">
                                <i data-lucide="message-circle"></i>
                            </div>

                            <div class="contact-info-text">

                                <h3>WhatsApp</h3>

                                <a
                                    href="https://wa.me/{{ $whatsapp }}"
                                    target="_blank"
                                    rel="noopener noreferrer">

                                    {{ $profile->whatsapp }}

                                </a>

                            </div>

                        </div>

                    @endif

                </div>


                {{-- WhatsApp Button --}}

                @if($whatsapp)

                    <div class="contact-actions">

                        <a
                            href="https://wa.me/{{ $whatsapp }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="contact-whatsapp-btn">

                            <i data-lucide="message-circle"></i>

                            Contact Us via WhatsApp

                            <i data-lucide="arrow-up-right"></i>

                        </a>

                    </div>

                @endif

            </div>

        </div>

    </div>

</section>

@endsection
