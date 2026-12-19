@extends('admin.layouts.app')

@section('title', 'Edit Guest')
@section('page', 'Guests / Edit Guest')

@section('content')

<link rel="stylesheet" href="{{ asset('css/guests.css') }}">

<div class="page-heading">

    <div>
        <span class="eyebrow">BOOKING MANAGEMENT</span>

        <h1>Edit Guest</h1>

        <p class="page-description">
            Update guest information and contact details.
        </p>
    </div>

    <a href="{{ route('admin.guests.show', $guest) }}"
       class="gs-secondary-btn">

        <i data-lucide="arrow-left"></i>
        Back to Details

    </a>

</div>

@if($errors->any())

    <div class="gs-alert gs-alert-error">

        <i data-lucide="alert-circle"></i>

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

<form action="{{ route('admin.guests.update', $guest) }}"
      method="POST">

    @csrf
    @method('PUT')

    <div class="gs-edit-layout">

        {{-- Guest Information Form --}}

        <section class="gs-detail-section">

            <div class="gs-detail-heading">

                <div class="gs-detail-icon">
                    <i data-lucide="user-round"></i>
                </div>

                <div>
                    <h2>Personal Information</h2>

                    <p>
                        Update the guest's personal and contact information.
                    </p>
                </div>

            </div>

            <div class="gs-form-grid">

                <div class="gs-field gs-field-full">

                    <label for="full_name">
                        Full Name <span>*</span>
                    </label>

                    <input type="text"
                           id="full_name"
                           name="full_name"
                           value="{{ old('full_name', $guest->full_name) }}"
                           placeholder="Enter guest full name"
                           maxlength="255"
                           required>

                </div>

                <div class="gs-field">

                    <label for="email">
                        Email Address <span>*</span>
                    </label>

                    <input type="email"
                           id="email"
                           name="email"
                           value="{{ old('email', $guest->email) }}"
                           placeholder="guest@example.com"
                           maxlength="255"
                           required>

                </div>

                <div class="gs-field">

                    <label for="phone">
                        Phone Number <span>*</span>
                    </label>

                    <input type="tel"
                           id="phone"
                           name="phone"
                           value="{{ old('phone', $guest->phone) }}"
                           placeholder="Enter phone number"
                           maxlength="30"
                           required>

                </div>

                <div class="gs-field gs-field-full">

                    <label for="country">
                        Country
                    </label>

                    <input type="text"
                           id="country"
                           name="country"
                           value="{{ old('country', $guest->country) }}"
                           placeholder="Enter country"
                           maxlength="100">

                </div>

            </div>

            <div class="gs-form-note">

                <i data-lucide="info"></i>

                <p>
                    Changes to guest information will also
                    be reflected in associated reservations.
                </p>

            </div>

            <div class="gs-form-actions">

                <a href="{{ route('admin.guests.show', $guest) }}"
                   class="gs-secondary-btn">

                    Cancel

                </a>

                <button type="submit"
                        class="gs-primary-btn">

                    <i data-lucide="save"></i>
                    Save Changes

                </button>

            </div>

        </section>

        {{-- Guest Record Summary --}}

        <aside class="gs-edit-sidebar">

            <section class="gs-detail-section">

                <div class="gs-edit-profile">

                    <div class="gs-profile-avatar">

                        {{ mb_strtoupper(mb_substr($guest->full_name, 0, 1)) }}

                    </div>

                    <h2>{{ $guest->full_name }}</h2>

                    <p>
                        Guest #{{ str_pad($guest->id, 4, '0', STR_PAD_LEFT) }}
                    </p>

                </div>

                <div class="gs-summary-row">

                    <span>Registered Date</span>

                    <strong>
                        {{ $guest->created_at->format('d M Y') }}
                    </strong>

                </div>

                <div class="gs-summary-row">

                    <span>Total Reservations</span>

                    <strong>
                        {{ $guest->reservations()->count() }}
                    </strong>

                </div>

                <div class="gs-summary-row">

                    <span>Last Updated</span>

                    <strong>
                        {{ $guest->updated_at->format('d M Y') }}
                    </strong>

                </div>

            </section>

            <section class="gs-edit-guidelines">

                <div class="gs-guidelines-heading">

                    <i data-lucide="shield-check"></i>

                    <h3>Editing Guidelines</h3>

                </div>

                <ul>

                    <li>
                        Ensure the guest's name is correct.
                    </li>

                    <li>
                        Use a valid email address.
                    </li>

                    <li>
                        Include the country code when entering
                        an international phone number.
                    </li>

                    <li>
                        Guest information should only be updated
                        when necessary.
                    </li>

                </ul>

            </section>

        </aside>

    </div>

</form>

@endsection
