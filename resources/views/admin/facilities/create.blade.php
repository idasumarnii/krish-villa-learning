@extends('admin.layouts.app')

@section('title', 'Add Facility')
@section('page', 'Add Facility')

@section('content')

<link rel="stylesheet" href="{{ asset('css/facilities.css') }}">

<div class="page-heading">
    <div>
        <p class="eyebrow">PROPERTY MANAGEMENT</p>
        <h1>Add Facility</h1>
        <p class="page-description">
            Register a new facility for your property.
        </p>
    </div>

    <a href="{{ route('admin.facilities.index') }}"
       class="fc-secondary-btn">
        <i data-lucide="arrow-left"></i>
        Back to Facilities
    </a>
</div>

@if($errors->any())
    <div class="fc-alert fc-error">
        <div>
            <strong>Please check your information.</strong>

            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    </div>
@endif

<form action="{{ route('admin.facilities.store') }}"
      method="POST"
      enctype="multipart/form-data">

    @csrf

    <div class="fc-form-layout">

        <div class="fc-form-column">

            {{-- Facility Information --}}

            <section class="fc-form-section">

                <div class="fc-form-heading">

                    <div class="fc-stat-icon">
                        <i data-lucide="leaf"></i>
                    </div>

                    <div>
                        <h2>Facility Information</h2>
                        <p>Enter your facility details.</p>
                    </div>

                </div>

                <div class="fc-form-fields">

                    <div class="fc-field">

                        <label for="name">Facility Name *</label>

                        <input type="text"
                               id="name"
                               name="name"
                               value="{{ old('name') }}"
                               placeholder="e.g. Shared Swimming Pool"
                               maxlength="255"
                               required>

                    </div>
<div class="fc-field">

    <label for="category">Category *</label>

    <select id="category" name="category" required>

        <option value="property"
            @selected(old('category', 'property') === 'property')>
            Property Facilities
        </option>

        <option value="amenity"
            @selected(old('category') === 'amenity')>
            Room Amenities
        </option>

        <option value="service"
            @selected(old('category') === 'service')>
            Villa Services
        </option>

    </select>

    <small>
        Select the appropriate facility category.
    </small>

</div>
                    <div class="fc-field">

                        <label for="description">Description</label>

                        <textarea id="description"
                                  name="description"
                                  rows="5"
                                  placeholder="Describe this facility...">{{ old('description') }}</textarea>

                    </div>

                    <div class="fc-field">

                        <label for="is_active">Status *</label>

                        <select id="is_active"
                                name="is_active"
                                required>

                            <option value="1"
                                @selected(old('is_active', '1') == '1')>
                                Active
                            </option>

                            <option value="0"
                                @selected(old('is_active') == '0' && old('is_active') !== null)>
                                Inactive
                            </option>

                        </select>

                        <small>
                            Inactive facilities will not be displayed
                            on the public website.
                        </small>

                    </div>

                </div>

            </section>

            {{-- Assign Rooms --}}

            <section class="fc-form-section">

                <div class="fc-form-heading">

                    <div class="fc-stat-icon">
                        <i data-lucide="bed-double"></i>
                    </div>

                    <div>
                        <h2>Assign to Rooms</h2>
                        <p>Select rooms that have access to this facility.</p>
                    </div>

                </div>

                <div class="fc-room-selection">

                    @forelse($rooms as $room)

                        <label class="fc-room-option">

                            <input type="checkbox"
                                   name="room_ids[]"
                                   value="{{ $room->id }}"
                                   @checked(in_array($room->id, old('room_ids', [])))>

                            <div class="fc-room-option-info">

                                <strong>{{ $room->room_name }}</strong>

                                <small>
                                    {{ $room->roomType->name }}
                                </small>

                            </div>

                            <i data-lucide="bed-double"></i>

                        </label>

                    @empty

                        <p>No room units available.</p>

                    @endforelse

                </div>

                <div class="fc-info">

                    <i data-lucide="info"></i>

                    <span>
                        Leave all rooms unselected if this is
                        a general villa facility.
                    </span>

                </div>

            </section>

        </div>

        {{-- Facility Image --}}

        <section class="fc-form-section">

            <div class="fc-form-heading">

                <div class="fc-stat-icon">
                    <i data-lucide="image"></i>
                </div>

                <div>
                    <h2>Facility Image</h2>
                    <p>Upload a photo of this facility.</p>
                </div>

            </div>

            <label for="image" class="fc-upload-area">

                <img id="facilityPreview"
                     alt="Facility preview"
                     hidden>

                <div id="uploadPlaceholder"
                     class="fc-upload-placeholder">

                    <i data-lucide="image-plus"></i>

                    <strong>Upload Facility Image</strong>

                    <span>Click to select an image</span>

                </div>

            </label>

            <input type="file"
                   id="image"
                   name="image"
                   accept=".jpg,.jpeg,.png,.webp"
                   class="fc-file-input">

            <label for="image"
                   class="fc-secondary-btn fc-upload-btn">

                <i data-lucide="upload"></i>
                Choose Image

            </label>

            <p class="fc-upload-note" id="imageNote">
                JPG, JPEG, PNG or WEBP. Maximum 100 MB.
            </p>

        </section>

    </div>

    <div class="fc-form-actions">

        <a href="{{ route('admin.facilities.index') }}"
           class="fc-secondary-btn">
            Cancel
        </a>

        <button type="submit" class="fc-primary-btn">
            <i data-lucide="save"></i>
            Save Facility
        </button>

    </div>

</form>

<script>

    const imageInput = document.getElementById('image');
    const preview = document.getElementById('facilityPreview');
    const placeholder = document.getElementById('uploadPlaceholder');
    const imageNote = document.getElementById('imageNote');

    let previewUrl = null;

    const allowedTypes = [
        'image/jpeg',
        'image/png',
        'image/webp'
    ];

    imageInput.addEventListener('change', function () {

        const file = this.files[0];

        if (!file) {
            return;
        }

        if (!allowedTypes.includes(file.type)) {

            alert('Please select a JPG, JPEG, PNG or WEBP image.');

            this.value = '';
            resetPreview();

            return;

        }

        if (file.size > 100 * 1024 * 1024) {

            alert('Image size must not exceed 100 MB.');

            this.value = '';
            resetPreview();

            return;

        }

        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
        }

        previewUrl = URL.createObjectURL(file);

        preview.src = previewUrl;
        preview.hidden = false;
        placeholder.hidden = true;

        imageNote.textContent = file.name;

    });

    function resetPreview() {

        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
            previewUrl = null;
        }

        preview.removeAttribute('src');
        preview.hidden = true;
        placeholder.hidden = false;

        imageNote.textContent =
            'JPG, JPEG, PNG or WEBP. Maximum 100 MB.';

    }

</script>

@endsection
