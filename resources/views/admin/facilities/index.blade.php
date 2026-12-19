@extends('admin.layouts.app')

@section('title', 'Facilities')
@section('page', 'Facilities')

@section('content')

<link rel="stylesheet" href="{{ asset('css/facilities.css') }}">

<div class="page-heading">
    <div>
        <p class="eyebrow">PROPERTY MANAGEMENT</p>
        <h1>Facilities</h1>
        <p class="page-description">
            Manage property amenities and room facilities.
        </p>
    </div>

    <a href="{{ route('admin.facilities.create') }}"
       class="fc-primary-btn">
        <i data-lucide="plus"></i>
        Add Facility
    </a>
</div>

@if(session('success'))
    <div class="fc-alert fc-success">
        <i data-lucide="check-circle"></i>
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="fc-alert fc-error">
        <i data-lucide="alert-circle"></i>
        {{ session('error') }}
    </div>
@endif

{{-- Statistics --}}

<div class="fc-stats">

    <div class="fc-stat">
        <div>
            <p>Total Facilities</p>
            <h2>{{ $totalFacilities }}</h2>
        </div>

        <div class="fc-stat-icon">
            <i data-lucide="leaf"></i>
        </div>
    </div>

    <div class="fc-stat">
        <div>
            <p>Active Facilities</p>
            <h2>{{ $activeFacilities }}</h2>
        </div>

        <div class="fc-stat-icon">
            <i data-lucide="check-circle"></i>
        </div>
    </div>

    <div class="fc-stat">
        <div>
            <p>Inactive Facilities</p>
            <h2>{{ $inactiveFacilities }}</h2>
        </div>

        <div class="fc-stat-icon">
            <i data-lucide="ban"></i>
        </div>
    </div>

</div>

{{-- Search and Filter --}}

<div class="fc-toolbar">

    <form action="{{ route('admin.facilities.index') }}"
          method="GET"
          class="fc-filter">

        <div class="fc-search">

            <i data-lucide="search"></i>

            <input type="text"
                   name="search"
                   value="{{ $search }}"
                   placeholder="Search facilities...">

        </div>

        <select name="category">

    <option value="">All Categories</option>

    <option value="property"
        @selected($category === 'property')>
        Property Facilities
    </option>

    <option value="amenity"
        @selected($category === 'amenity')>
        Room Amenities
    </option>

    <option value="service"
        @selected($category === 'service')>
        Villa Services
    </option>

</select>
        <select name="status">

            <option value="">All Status</option>

            <option value="active"
                @selected($status === 'active')>
                Active
            </option>

            <option value="inactive"
                @selected($status === 'inactive')>
                Inactive
            </option>

        </select>

        <button type="submit" class="fc-primary-btn">
            <i data-lucide="list-filter"></i>
            Filter
        </button>

        @if($search || $status || $category)
            <a href="{{ route('admin.facilities.index') }}"
               class="fc-secondary-btn">
                Reset
            </a>
        @endif

    </form>

    <span class="fc-result">
        {{ $facilities->total() }} facilities
    </span>

</div>

{{-- Facility Cards --}}

<div class="fc-grid">

    @forelse($facilities as $facility)

        <article class="fc-card {{ $facility->category !== 'property' ? 'fc-compact-card' : '' }}">

        @if($facility->category !== 'property')

    @php
        $facilityIcon = match(strtolower(trim($facility->name))) {
            'hair dryer' => 'wind',
            'towels', 'towel' => 'layers',
            'air conditioning', 'ac' => 'snowflake',
            'free wi-fi', 'wi-fi', 'wifi' => 'wifi',
            'private bathroom' => 'bath',
            'hot water' => 'thermometer',
            'toiletries' => 'droplets',
            'refrigerator' => 'refrigerator',
            'wardrobe' => 'door-closed',
            'electric kettle' => 'coffee',
            'breakfast' => 'coffee',
            'floating breakfast' => 'utensils',
            'laundry service' => 'washing-machine',
            'scooter rental' => 'bike',
            'flower decoration' => 'flower-2',
            default => 'check-circle',
        };
    @endphp

    <div class="fc-compact-header">

        <div class="fc-amenity-icon">
            <i data-lucide="{{ $facilityIcon }}"></i>
        </div>

        <span class="fc-compact-status {{ $facility->is_active ? 'is-active' : 'is-inactive' }}">
            {{ $facility->is_active ? 'Active' : 'Inactive' }}
        </span>

    </div>

@endif
            <div class="fc-card-image">

                @if($facility->image_path)

                    <img src="{{ asset('storage/' . $facility->image_path) }}"
                         alt="{{ $facility->name }}"
                         loading="lazy">

                @else

                    <div class="fc-image-placeholder">
                        <i data-lucide="leaf"></i>
                        <span>No Image Available</span>
                    </div>

                @endif

                <span class="fc-status {{ $facility->is_active ? 'fc-active' : 'fc-inactive' }}">

                    {{ $facility->is_active ? 'Active' : 'Inactive' }}

                </span>

            </div>

            <div class="fc-card-body">

                <p class="fc-category">
    {{ strtoupper($facility->category_label) }}
</p>

                <h2>{{ $facility->name }}</h2>

                <p class="fc-description">
                    {{ \Illuminate\Support\Str::limit($facility->description ?: 'No description provided.', 120) }}
                </p>

                <div class="fc-assigned">

                    <div class="fc-assigned-heading">
                        <i data-lucide="bed-double"></i>
                        Assigned Rooms
                    </div>

                    <div class="fc-room-tags">

                        @forelse($facility->rooms as $room)

                            <span class="fc-room-tag">
                                {{ $room->room_name }}
                            </span>

                        @empty

                            <span class="fc-general-tag">
                                General Villa Facility
                            </span>

                        @endforelse

                    </div>

                </div>

                <div class="fc-card-actions">

                    <a href="{{ route('admin.facilities.edit', $facility) }}"
                       class="fc-secondary-btn fc-edit-btn">

                        <i data-lucide="pencil"></i>
                        Edit Details

                    </a>

                    <form action="{{ route('admin.facilities.destroy', $facility) }}"
                          method="POST"
                          onsubmit="return confirm('Are you sure you want to delete this facility?')">

                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                class="fc-delete-btn"
                                title="Delete facility"
                                aria-label="Delete facility">

                            <i data-lucide="trash-2"></i>

                        </button>

                    </form>

                </div>

            </div>

        </article>

    @empty

        <div class="fc-empty">

            <div class="fc-empty-icon">
                <i data-lucide="leaf"></i>
            </div>

            @if($search || $status || $category)

                <h3>No Matching Facilities</h3>

                <p>
                    Try changing your search or filter options.
                </p>

                <a href="{{ route('admin.facilities.index') }}"
                   class="fc-secondary-btn">
                    Clear Filters
                </a>

            @else

                <h3>No Facilities Yet</h3>

                <p>
                    Add your property facilities and assign
                    them to the appropriate room units.
                </p>

                <a href="{{ route('admin.facilities.create') }}"
                   class="fc-primary-btn">

                    <i data-lucide="plus"></i>
                    Add First Facility

                </a>

            @endif

        </div>

    @endforelse

</div>

@if($facilities->hasPages())

    <div class="fc-pagination">
        {{ $facilities->links() }}
    </div>

@endif

@endsection
