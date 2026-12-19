@extends('admin.layouts.app')

@section('title', 'Room Types')
@section('page', 'Room Types')

@section('content')

<link rel="stylesheet" href="{{ asset('css/room-types.css') }}">

<div class="page-heading">
    <div>
        <p class="eyebrow">PROPERTY MANAGEMENT</p>
        <h1>Room Types</h1>
        <p class="page-description">
            Manage your room categories, rates and details.
        </p>
    </div>

    <a href="{{ route('admin.room-types.create') }}"
       class="rt-primary-btn">
        <i data-lucide="plus"></i>
        Add Room Type
    </a>
</div>

@if(session('success'))
    <div class="rt-alert rt-success">
        <i data-lucide="check-circle"></i>
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="rt-alert rt-error">
        <i data-lucide="alert-circle"></i>
        {{ session('error') }}
    </div>
@endif

{{-- Statistics --}}

<div class="rt-stats">

    <div class="rt-stat">
        <div>
            <p>Total Room Types</p>
            <h2>{{ $totalRoomTypes }}</h2>
            <small>Registered room categories</small>
        </div>

        <div class="rt-stat-icon">
            <i data-lucide="layers"></i>
        </div>
    </div>

    <div class="rt-stat">
        <div>
            <p>Total Room Units</p>
            <h2>{{ $totalRooms }}</h2>
            <small>Registered physical rooms</small>
        </div>

        <div class="rt-stat-icon">
            <i data-lucide="bed-double"></i>
        </div>
    </div>

</div>

{{-- Search --}}

<div class="rt-toolbar">

    <form action="{{ route('admin.room-types.index') }}"
          method="GET"
          class="rt-search">

        <i data-lucide="search"></i>

        <input type="search"
               name="search"
               value="{{ $search }}"
               placeholder="Search room types...">

        <button type="submit">Search</button>

        @if($search)
            <a href="{{ route('admin.room-types.index') }}"
               class="rt-clear"
               aria-label="Clear search">
                <i data-lucide="x"></i>
            </a>
        @endif

    </form>

    <span class="rt-result-count">
        {{ $roomTypes->total() }} room types
    </span>

</div>

{{-- Room Type Cards --}}

<div class="rt-grid">

    @forelse($roomTypes as $roomType)

        @php
            $image = $roomType->images
                ->firstWhere('is_primary', true)
                ?? $roomType->images->first();
        @endphp

        <article class="rt-card">

            <div class="rt-card-image">

                @if($image)

                    <img src="{{ asset('storage/' . $image->image_path) }}"
                         alt="{{ $roomType->name }}">

                @else

                    <div class="rt-image-placeholder">
                        <i data-lucide="image"></i>
                        <span>No image uploaded</span>
                    </div>

                @endif

                <div class="rt-unit-badge">
                    {{ $roomType->rooms_count }}
                    {{ $roomType->rooms_count == 1 ? 'Unit' : 'Units' }}
                </div>

            </div>

            <div class="rt-card-body">

                <p class="rt-card-eyebrow">
                    ROOM CATEGORY
                </p>

                <h2>{{ $roomType->name }}</h2>

                <p class="rt-description">
                    {{ \Illuminate\Support\Str::limit(
                        $roomType->description ?? 'No description available.',
                        110
                    ) }}
                </p>

                <div class="rt-capacity">
                    <i data-lucide="users"></i>
                    Up to {{ $roomType->capacity }} guests
                </div>

                <div class="rt-price">

                    <span>Rate per night</span>

                    <h3>
                        IDR {{ number_format($roomType->price, 0, ',', '.') }}
                    </h3>

                </div>

                <div class="rt-card-actions">

                    <a href="{{ route('admin.room-types.edit', $roomType) }}"
                       class="rt-edit-btn">

                        <i data-lucide="pencil"></i>
                        Edit Details

                    </a>

                    <form action="{{ route('admin.room-types.destroy', $roomType) }}"
                          method="POST"
                          onsubmit="return confirm('Are you sure you want to delete this room type?')">

                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                class="rt-delete-btn"
                                title="Delete Room Type"
                                aria-label="Delete Room Type"
                                @disabled($roomType->rooms_count > 0)>

                            <i data-lucide="trash-2"></i>

                        </button>

                    </form>

                </div>

            </div>

        </article>

    @empty

        <div class="rt-empty">

            <div class="rt-empty-icon">
                <i data-lucide="bed-double"></i>
            </div>

            @if($search)

                <h2>No matching room types</h2>

                <p>Try searching with a different keyword.</p>

                <a href="{{ route('admin.room-types.index') }}"
                   class="rt-primary-btn">
                    Clear Search
                </a>

            @else

                <h2>No room types yet</h2>

                <p>
                    Add your first room type to start managing
                    your property.
                </p>

                <a href="{{ route('admin.room-types.create') }}"
                   class="rt-primary-btn">

                    <i data-lucide="plus"></i>
                    Add Room Type

                </a>

            @endif

        </div>

    @endforelse

</div>

@if($roomTypes->hasPages())

    <div class="rt-pagination">

        @if(!$roomTypes->onFirstPage())
            <a href="{{ $roomTypes->previousPageUrl() }}">
                <i data-lucide="chevron-left"></i>
                Previous
            </a>
        @endif

        <span>
            Page {{ $roomTypes->currentPage() }}
            of {{ $roomTypes->lastPage() }}
        </span>

        @if($roomTypes->hasMorePages())
            <a href="{{ $roomTypes->nextPageUrl() }}">
                Next
                <i data-lucide="chevron-right"></i>
            </a>
        @endif

    </div>

@endif

@endsection
