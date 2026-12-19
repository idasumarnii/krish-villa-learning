<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="description"
          content="Discover Krish Villa, a peaceful tropical retreat in Ubud, Bali.">

    <title>@yield('title', 'Krish Villa Ubud')</title>

    <link rel="icon"
          href="{{ asset('images/logo-krish.png') }}">


    {{-- Google Fonts --}}

    <link rel="preconnect"
          href="https://fonts.googleapis.com">

    <link rel="preconnect"
          href="https://fonts.gstatic.com"
          crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Jost:wght@300;400;500;600&display=swap"
          rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500;600&display=swap"
          rel="stylesheet">


    {{-- Website CSS --}}

    <link rel="stylesheet"
          href="{{ asset('css/website.css') }}">


    {{-- Lucide Icons --}}

    <script src="https://unpkg.com/lucide@0.468.0/dist/umd/lucide.min.js"
            defer></script>

    @stack('styles')

</head>

<body>

    {{-- Navigation --}}

   <header class="website-header {{ request()->routeIs('home') ? '' : 'header-inner' }}"
        id="websiteHeader">

        <div class="nav-container">

            {{-- Website Brand --}}

            <a href="{{ route('home') }}"
               class="website-brand">

                <img src="{{ asset('images/logo-krish.png') }}"
                     alt="">

                <div class="website-brand-text">

                    <span class="brand-name">
                        KRISH VILLA
                    </span>

                    <span class="brand-subtitle">
                        UBUD
                    </span>

                </div>

            </a>

            {{-- Navigation Menu --}}

            <nav class="website-nav" id="websiteNav">

                <a href="{{ route('home') }}"
                class="nav-link {{ request()->routeIs('home') ? 'is-current' : '' }}">

                    Home

                </a>

                <a href="{{ route('website.about') }}"
                class="nav-link {{ request()->routeIs('website.about') ? 'is-current' : '' }}">

                    About Us

                </a>  

                <a href="{{ route('website.gallery') }}"
                class="nav-link {{ request()->routeIs('website.gallery') ? 'is-current' : '' }}">

                    Gallery

                </a>

                <a href="{{ route('website.contact') }}"
                class="nav-link {{ request()->routeIs('website.contact') ? 'is-current' : '' }}">

                    Contact

                </a>

            </nav>

            {{-- Navigation Actions --}}

                @unless(request()->routeIs('website.accommodation', 'website.availability', 'website.booking.*'))
                    <a href="{{ route('website.accommodation') }}#accommodationSearchForm"
                    class="nav-book-btn">

                        Book Now

                        <i data-lucide="arrow-up-right"></i>

                    </a>
                @endunless

                <button type="button"
                        class="mobile-menu-btn"
                        id="mobileMenuBtn"
                        aria-label="Toggle navigation"
                        aria-expanded="false"
                        aria-controls="websiteNav">

                    <i data-lucide="menu"></i>

                </button>

            </div>

        </div>

    </header>


    {{-- Main Content --}}

    <main>

        @yield('content')

    </main>


    {{-- Footer --}}

    @php

        $footerProfile = \App\Models\VillaProfile::first();

        $footerWhatsapp = preg_replace(
            '/[^0-9]/',
            '',
            $footerProfile?->whatsapp ?? ''
        );

        if (str_starts_with($footerWhatsapp, '0')) {

            $footerWhatsapp = '62' . substr($footerWhatsapp, 1);

        }

    @endphp

    <footer class="website-footer luxury-footer" id="contact">

        <div class="website-container">

            <fieldset class="luxury-footer-frame">

                {{-- Villa Brand --}}

                <legend class="luxury-footer-brand">

                    <a href="{{ route('home') }}">

                        <span class="luxury-brand-name">
                            KRISH VILLA
                        </span>

                        <span class="luxury-brand-location">
                            UBUD
                        </span>

                    </a>

                </legend>

            {{-- Footer Content --}}

<div class="luxury-footer-grid">

    {{-- Left Column --}}

    <div class="luxury-footer-column luxury-footer-left">

        {{-- Contact Us --}}

        <div class="luxury-contact-section">

            <h3>Contact Us</h3>

            @if(preg_match('/^[1-9][0-9]{7,14}$/', $footerWhatsapp))

                <a href="https://wa.me/{{ $footerWhatsapp }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="luxury-contact-link">

                    <i data-lucide="message-circle"></i>

                    WhatsApp

                </a>

            @endif


            @if($footerProfile?->email)

                <a href="mailto:{{ $footerProfile->email }}"
                   class="luxury-contact-link">

                    <i data-lucide="mail"></i>

                    Email Us

                </a>

            @endif


            @if($footerProfile?->phone)

                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $footerProfile->phone) }}"
                   class="luxury-contact-link">

                    <i data-lucide="phone"></i>

                    Telephone

                </a>

            @endif

        </div>



{{-- Property Policies --}}

<div class="luxury-policy-section">

    <h3>Property Policies</h3>

    @if($footerProfile?->check_in_time)

        <p>
            Check-in:
            {{ \Carbon\Carbon::parse($footerProfile->check_in_time)->format('g:i A') }}
        </p>

    @endif

    @if($footerProfile?->check_out_time)

        <p>
            Check-out:
            {{ \Carbon\Carbon::parse($footerProfile->check_out_time)->format('g:i A') }}
        </p>

    @endif

    <p style="margin-top: 15px;">
        <strong>Reservation &amp; Payment Policy</strong>
    </p>

    <p>
        Guests are required to reconfirm their reservation and arrange
        payment within 24 hours of booking or before check-in,
        whichever comes first. Cash at Villa is available only for
        bookings made within 3 days before check-in, subject to our
        team's approval. Reservations that do not meet these
        requirements may be cancelled.
    </p>

</div>

</div>


    {{-- Right Column --}}

    <div class="luxury-footer-column luxury-footer-location">

        <h3>Find Us</h3>

        <p>
            {{ $footerProfile?->name ?: 'Krish Villa Ubud' }}
        </p>

        <p>
            {{ $footerProfile?->address ?: 'Ubud, Bali, Indonesia' }}
        </p>


        {{-- Interactive Google Maps --}}

        @if($footerProfile?->maps_embed_url &&
            preg_match('/^https:\/\/www\.google\.com\/maps\/embed\?pb=.+$/', $footerProfile->maps_embed_url))

            <div class="luxury-footer-map">

                <iframe
                    src="{{ $footerProfile->maps_embed_url }}"
                    title="Krish Villa Ubud Location"
                    width="600"
                    height="450"
                    style="border:0;"
                    allowfullscreen
                    loading="lazy"
                    referrerpolicy="strict-origin-when-cross-origin">
                </iframe>

            </div>

        @endif


        {{-- Get Directions --}}

        @if($footerProfile?->maps_url &&
            preg_match('/^https?:\/\//i', $footerProfile->maps_url))

            <a href="{{ $footerProfile->maps_url }}"
               target="_blank"
               rel="noopener noreferrer"
               class="luxury-direction-link">

                Get Directions

                <i data-lucide="arrow-up-right"></i>

            </a>

        @endif

    </div>

</div>

                {{-- Minimal Diamond Ornament --}}

                <div class="luxury-footer-ornament"
                     aria-hidden="true">

                    <span></span>

                    <div class="luxury-diamond"></div>

                    <span></span>

                </div>

            </fieldset>


            {{-- Copyright --}}

            <div class="luxury-footer-bottom">

                <p>

                    &copy; {{ now('Asia/Makassar')->year }}

                    Krish Villa Ubud. All rights reserved.

                </p>

                <button type="button"
                        class="luxury-back-top"
                        onclick="window.scrollTo({
                            top: 0,
                            behavior: 'smooth'
                        })">

                    Back to Top

                    <i data-lucide="arrow-up"></i>

                </button>

            </div>

        </div>

    </footer>


    {{-- Website JavaScript --}}

    <script>

        document.addEventListener('DOMContentLoaded', function () {

            if (window.lucide) {

                lucide.createIcons();

            }

            const header = document.getElementById('websiteHeader');

            const menuBtn = document.getElementById('mobileMenuBtn');

            const nav = document.getElementById('websiteNav');


            function updateHeader() {

                header.classList.toggle(
                    'scrolled',
                    window.scrollY > 50
                );

            }

            updateHeader();

            window.addEventListener(
                'scroll',
                updateHeader,
                { passive: true }
            );


            menuBtn.addEventListener('click', function () {

                const isOpen = nav.classList.toggle('active');

                menuBtn.setAttribute('aria-expanded', isOpen);

                menuBtn.innerHTML = isOpen
                    ? '<i data-lucide="x"></i>'
                    : '<i data-lucide="menu"></i>';

                if (window.lucide) {

                    lucide.createIcons();

                }

            });


            document.querySelectorAll('.nav-link')
                .forEach(function (link) {

                    link.addEventListener('click', function () {

                        nav.classList.remove('active');

                        menuBtn.setAttribute(
                            'aria-expanded',
                            'false'
                        );

                        menuBtn.innerHTML =
                            '<i data-lucide="menu"></i>';

                        if (window.lucide) {

                            lucide.createIcons();

                        }

                    });

                });

        });

    </script>

    @stack('scripts')

</body>

</html>
