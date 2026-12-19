@php

    $propertyFacilities = $facilities
        ->where('category', 'property')
        ->values();

    $roomAmenities = $facilities
        ->where('category', 'amenity')
        ->values();

    $additionalServices = $facilities
        ->where('category', 'service')
        ->values();

    $facilityIcons = [
        'private kitchen' => 'cooking-pot',
        'shared kitchen' => 'cooking-pot',
        'private pool' => 'waves',
        'shared pool' => 'waves',
        'air conditioning' => 'snowflake',
        'electric kettle' => 'coffee',
        'free wi-fi' => 'wifi',
        'hair dryer' => 'wind',
        'hot water' => 'thermometer',
        'private bathroom' => 'bath',
        'refrigerator' => 'refrigerator',
        'toiletries' => 'droplets',
        'towels' => 'layers',
        'breakfast' => 'coffee',
        'floating breakfast' => 'utensils',
        'laundry service' => 'washing-machine',
        'scooter rental' => 'bike',
        'flower decoration' => 'flower-2',
    ];

@endphp

<section class="stay-facilities-section" id="facilities">

    <div class="website-container">

        {{-- Section Heading --}}

        <div class="stay-facilities-heading">

            <h2>Facilities &amp; Services</h2>

            <div class="stay-facilities-divider"></div>

        </div>


        {{-- Property Facilities --}}

        @if($propertyFacilities->isNotEmpty())

            <div class="stay-property-list">

                @foreach($propertyFacilities as $facility)

                    <article class="stay-property-item
                        {{ $loop->even ? 'is-reversed' : '' }}">

                        <div class="stay-property-image">

                            @if($facility->image_path)

                                <img
                                    src="{{ asset('storage/' . $facility->image_path) }}"
                                    alt="{{ $facility->name }}"
                                    loading="lazy"
                                >

                            @else

                                <div class="stay-property-placeholder">

                                    <i data-lucide="{{ $facilityIcons[strtolower(trim($facility->name))] ?? 'leaf' }}"></i>

                                </div>

                            @endif

                        </div>

                        <div class="stay-property-content">

                            <span class="stay-property-eyebrow">
                                PROPERTY FACILITIES
                            </span>

                            <h3>{{ $facility->name }}</h3>

                            <div class="stay-property-divider"></div>

                            @if($facility->description)

                                <p>{{ $facility->description }}</p>

                            @endif

                            @if($facility->rooms->isNotEmpty())

                                <div class="stay-property-rooms">

                                    <i data-lucide="bed-double"></i>

                                    <span>

                                        Available for Room
                                        {{ $facility->rooms->pluck('room_name')->implode(', ') }}

                                    </span>

                                </div>

                            @else

                                <div class="stay-property-rooms">

                                    <i data-lucide="info"></i>

                                    <span>
                                        Please contact us for room-specific availability.
                                    </span>

                                </div>

                            @endif

                        </div>

                    </article>

                @endforeach

            </div>

        @endif


        {{-- Room Amenities --}}

        @if($roomAmenities->isNotEmpty())

            <div class="stay-amenities-section">

                <div class="stay-subheading">

                    <h3>Room Amenities</h3>

                    <div class="stay-facilities-divider"></div>

                </div>

                <div class="stay-amenities-grid">

                    @foreach($roomAmenities as $facility)

                        <div class="stay-amenity-item">

                            <i data-lucide="{{ $facilityIcons[strtolower(trim($facility->name))] ?? 'check-circle' }}"></i>

                            <span>{{ $facility->name }}</span>

                        </div>

                    @endforeach

                </div>

                <p class="stay-facilities-note">
                    Amenities may vary depending on your selected room.
                </p>

            </div>

        @endif


        {{-- Additional Services --}}

        @if($additionalServices->isNotEmpty())

            <div class="stay-services-section">

                <div class="stay-subheading">

                    <h3>Additional Services</h3>

                    <div class="stay-facilities-divider"></div>

                </div>

                <div class="stay-services-grid">

                    @foreach($additionalServices as $facility)

                        <article class="stay-service-item">

                            <i data-lucide="{{ $facilityIcons[strtolower(trim($facility->name))] ?? 'concierge-bell' }}"></i>

                            <h4>{{ $facility->name }}</h4>

                            @if($facility->description)

                                <p>{{ $facility->description }}</p>

                            @endif

                        </article>

                    @endforeach

                </div>

                <p class="stay-facilities-note">

                    Additional services are available upon
                    request at an additional charge.

                </p>

            </div>

        @endif


        @if($facilities->isEmpty())

            <p class="stay-facilities-note">
                Facility information will be available soon.
            </p>

        @endif

    </div>

</section>
