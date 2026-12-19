@extends('admin.layouts.app')

@section('title', 'Property Overview')

@section('page', 'Dashboard')

@section('content')

<link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">

<!-- PAGE HEADING -->

<section class="page-heading">

    <div>

        <p class="eyebrow">KRISH MANAGEMENT</p>

        <h1>Property Overview</h1>

        <p class="page-description">
            Manage your property with ease, all in one place.
        </p>

    </div>

    <div class="date-display">

        <i data-lucide="calendar-days"></i>

        <span>
            {{ now('Asia/Makassar')->format('l, d F Y') }}
        </span>

    </div>

</section>


<!-- PROPERTY STATISTICS -->

<section class="db-property-grid">

    <div class="stat-card">

        <div class="stat-top">

            <span>Total Rooms</span>

            <div class="stat-icon">
                <i data-lucide="bed-double"></i>
            </div>

        </div>

        <h2>{{ $totalRooms }}</h2>

        <p>Registered room units</p>

    </div>


    <div class="stat-card">

        <div class="stat-top">

            <span>Total Reservations</span>

            <div class="stat-icon">
                <i data-lucide="calendar-days"></i>
            </div>

        </div>

        <h2>{{ $totalReservations }}</h2>

        <p>All recorded reservations</p>

    </div>

        <div class="stat-card">

        <div class="stat-top">

            <span>Confirmed Reservations</span>

            <div class="stat-icon">
                <i data-lucide="calendar-check"></i>
            </div>

        </div>

        <h2>{{ $confirmedReservations }}</h2>

        <p>Confirmed guest bookings</p>

    </div>

    <div class="stat-card">

        <div class="stat-top">

            <span>Total Guests</span>

            <div class="stat-icon">
                <i data-lucide="users"></i>
            </div>

        </div>

        <h2>{{ $totalGuests }}</h2>

        <p>Registered guest records</p>

    </div>

</section>


<!-- PAYMENT OVERVIEW -->

<section class="db-payment-section">

    <div class="db-section-heading">

        <div>

            <span class="db-section-eyebrow">
                PAYMENT MANAGEMENT
            </span>

            <h2>Payment Overview</h2>

            <p>
                Monitor received payments and outstanding balances.
            </p>

        </div>

        <a href="{{ route('admin.payments.index') }}"
           class="db-outline-btn">

            View Payments

            <i data-lucide="arrow-up-right"></i>

        </a>

    </div>


    <!-- PAYMENT STATUS CARDS -->

    <div class="db-payment-grid">

        <a href="{{ route('admin.payments.index', [
            'status' => 'paid'
        ]) }}"
           class="stat-card db-clickable-card">

            <div class="stat-top">

                <span>Paid Reservations</span>

                <div class="stat-icon">

                    <i data-lucide="circle-check"></i>

                </div>

            </div>

            <h2>{{ $paidPayments }}</h2>

            <p>Fully settled reservations</p>

        </a>


        <a href="{{ route('admin.payments.index', [
            'status' => 'partially_paid'
        ]) }}"
           class="stat-card db-clickable-card">

            <div class="stat-top">

                <span>Partially Paid</span>

                <div class="stat-icon gold">

                    <i data-lucide="wallet"></i>

                </div>

            </div>

            <h2>{{ $partiallyPaidPayments }}</h2>

            <p>Deposits and partial payments</p>

        </a>


        <a href="{{ route('admin.payments.index', [
            'status' => 'unpaid'
        ]) }}"
           class="stat-card db-clickable-card">

            <div class="stat-top">

                <span>Unpaid Reservations</span>

                <div class="stat-icon gold">

                    <i data-lucide="clock"></i>

                </div>

            </div>

            <h2>{{ $unpaidPayments }}</h2>

            <p>Awaiting initial payment</p>

        </a>

    </div>


    <!-- PAYMENT AMOUNTS -->

    <div class="db-financial-grid">

        <div class="db-financial-card db-received-card">

            <div class="db-financial-top">

                <span>Total Amount Received</span>

                <div class="db-financial-icon">

                    <i data-lucide="banknote"></i>

                </div>

            </div>

            <h2>

                IDR {{ number_format(
                    $totalReceived, 2, ',', '.'
                ) }}

            </h2>

            <p>All recorded payment transactions</p>

        </div>


        <div class="db-financial-card db-balance-card">

            <div class="db-financial-top">

                <span>Outstanding Balance</span>

                <div class="db-financial-icon">

                    <i data-lucide="receipt"></i>

                </div>

            </div>

            <h2>

                IDR {{ number_format(
                    $outstandingBalance, 2, ',', '.'
                ) }}

            </h2>

            <p>Remaining balance excluding cancelled reservations</p>

        </div>

    </div>

    <div class="db-payment-note">

        <i data-lucide="info"></i>

        <p>
            Payment statistics exclude cancelled reservations.
            Total amount received includes all recorded receipts.
        </p>

    </div>

</section>


<!-- DAILY OPERATIONS -->

<section class="db-operations-section">

    <div class="db-section-heading">

        <div>

            <span class="db-section-eyebrow">
                PROPERTY OPERATIONS
            </span>

            <h2>Daily Operations</h2>

            <p>
                Access your essential property management tools.
            </p>

        </div>

    </div>


    <div class="db-operations-grid">

        <!-- QUICK ACTIONS -->

        <div class="content-card db-quick-card">

            <div class="card-heading">

                <div>

                    <h3>Quick Actions</h3>

                    <p>Manage your daily operations.</p>

                </div>

                <i data-lucide="layout-grid"></i>

            </div>


            <div class="db-quick-list">

                <a href="{{ route('admin.reservations.create') }}"
                   class="db-quick-action">

                    <div class="db-quick-icon">

                        <i data-lucide="calendar-plus"></i>

                    </div>

                    <div class="db-quick-text">

                        <strong>New Reservation</strong>

                        <small>Create a guest reservation</small>

                    </div>

                    <i data-lucide="chevron-right"
                       class="db-quick-arrow"></i>

                </a>


                <a href="{{ route('admin.availability.index') }}"
                   class="db-quick-action">

                    <div class="db-quick-icon">

                        <i data-lucide="calendar-range"></i>

                    </div>

                    <div class="db-quick-text">

                        <strong>Check Availability</strong>

                        <small>View room availability calendar</small>

                    </div>

                    <i data-lucide="chevron-right"
                       class="db-quick-arrow"></i>

                </a>


                <a href="{{ route('admin.payments.index') }}"
                   class="db-quick-action">

                    <div class="db-quick-icon">

                        <i data-lucide="wallet"></i>

                    </div>

                    <div class="db-quick-text">

                        <strong>Manage Payments</strong>

                        <small>Record and monitor guest payments</small>

                    </div>

                    <i data-lucide="chevron-right"
                       class="db-quick-arrow"></i>

                </a>


                <a href="{{ route('admin.rooms.index') }}"
                   class="db-quick-action">

                    <div class="db-quick-icon">

                        <i data-lucide="bed-double"></i>

                    </div>

                    <div class="db-quick-text">

                        <strong>Manage Rooms</strong>

                        <small>Manage property room units</small>

                    </div>

                    <i data-lucide="chevron-right"
                       class="db-quick-arrow"></i>

                </a>

            </div>

        </div>


        <!-- PROPERTY PHOTO -->

        <div class="property-card db-property-photo">

            <div class="property-overlay">

                <p>YOUR PROPERTY</p>

                <h3>Krish Villa</h3>

                <div class="property-location">

                    <i data-lucide="map-pin"></i>

                    Ubud, Bali, Indonesia

                </div>

                <a href="{{ route('admin.villa-profile.index') }}"
                   class="db-property-btn">

                    Manage Villa Profile

                    <i data-lucide="arrow-up-right"></i>

                </a>

            </div>

        </div>

    </div>

</section>

@endsection
