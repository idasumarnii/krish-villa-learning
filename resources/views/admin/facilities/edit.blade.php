@extends('admin.layouts.app')

@section('title', 'Edit Facility')
@section('page', 'Edit Facility')

@section('content')

<link rel="stylesheet" href="{{ asset('css/facilities.css') }}">

<div class="page-heading">

    <div>
        <p class="eyebrow">PROPERTY MANAGEMENT</p>
        <h1>Edit Facility</h1>
        <p class="page-description">
            Update facility information and room assignments.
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

@php
    $selectedRooms = old(
        'room_ids',
        session()->hasOldInput()
            ? []
            : $facility->rooms->pluck('id')->toArray()
    );
@endphp

<form action="{{ route('admin.facilities.update', $facility) }}"
      method="POST"
      enctype="multipart/form-data">

    @csrf
    @method('PUT')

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
                        <p>Update your facility details.</p>
                    </div>

                </div>

                <div class="fc-form-fields">

                    <div class="fc-field">

                        <label for="name">Facility Name *</label>

                        <input type="text"
                               id="name"
                               name="name"
                               value="{{ old('name', $facility->name) }}"
                               maxlength="255"
                               required>

                    </div>
<div class="fc-field">

    <label for="category">Category *</label>

    <select id="category" name="category" required>

        <option value="property"
            @selected(old('category', $facility->category) === 'property')>
            Property Facilities
        </option>

        <option value="amenity"
            @selected(old('category', $facility->category) === 'amenity')>
            Room Amenities
        </option>

        <option value="service"
            @selected(old('category', $facility->category) === 'service')>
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
                                  rows="5">{{ old('description', $facility->description) }}</textarea>

                    </div>

                    <div class="fc-field">

                        <label for="is_active">Status *</label>

                        <select id="is_active"
                                name="is_active"
                                required>

                            <option value="1"
                                @selected(old('is_active', $facility->is_active) == 1)>
                                Active
                            </option>

                            <option value="0"
                                @selected(old('is_active', $facility->is_active) == 0)>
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
                        <p>Manage rooms connected to this facility.</p>
                    </div>

                </div>

                <div class="fc-room-selection">

                    @forelse($rooms as $room)

                        <label class="fc-room-option">

                            <input type="checkbox"
                                   name="room_ids[]"
                                   value="{{ $room->id }}"
                                   @checked(in_array($room->id, $selectedRooms))>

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
                    <p>Manage the current facility photo.</p>
                </div>

            </div>

            <label for="image" class="fc-upload-area">

                <img id="facilityPreview"
                     @if($facility->image_path)
                         src="{{ asset('storage/' . $facility->image_path) }}"
                     @else
                         hidden
                     @endif
                     alt="Facility preview">

                <div id="uploadPlaceholder"
                     class="fc-upload-placeholder"
                     @if($facility->image_path) hidden @endif>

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
                Change Image

            </label>

            <p class="fc-upload-note" id="imageNote">
                JPG, JPEG, PNG or WEBP. Maximum 100 MB.
            </p>

            <div class="fc-info">

                <i data-lucide="info"></i>

                <span>
                    Leave the image unchanged to keep
                    the current facility photo.
                </span>

            </div>

        </section>

    </div>

    <div class="fc-form-actions">

        <a href="{{ route('admin.facilities.index') }}"
           class="fc-secondary-btn">
            Cancel
        </a>

        <button type="submit" class="fc-primary-btn">
            <i data-lucide="save"></i>
            Save Changes
        </button>

    </div>

</form>

<script>

    const imageInput = document.getElementById('image');
    const preview = document.getElementById('facilityPreview');
    const placeholder = document.getElementById('uploadPlaceholder');
    const imageNote = document.getElementById('imageNote');

    const originalImage = preview.getAttribute('src');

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

        if (originalImage) {

            preview.src = originalImage;
            preview.hidden = false;
            placeholder.hidden = true;

        } else {

            preview.removeAttribute('src');
            preview.hidden = true;
            placeholder.hidden = false;

        }

        imageNote.textContent =
            'JPG, JPEG, PNG or WEBP. Maximum 100 MB.';

    }

</script>

@endsection
