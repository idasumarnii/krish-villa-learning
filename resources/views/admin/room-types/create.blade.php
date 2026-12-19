@extends('admin.layouts.app')

@section('title', 'Add Room Type')
@section('page', 'Add Room Type')

@section('content')

<link rel="stylesheet" href="{{ asset('css/room-types.css') }}">

<div class="page-heading">
    <div>
        <p class="eyebrow">PROPERTY MANAGEMENT</p>
        <h1>Add Room Type</h1>
        <p class="page-description">
            Create a new room category for your property.
        </p>
    </div>

    <a href="{{ route('admin.room-types.index') }}"
       class="rt-secondary-btn">
        <i data-lucide="arrow-left"></i>
        Back to Room Types
    </a>
</div>

@if($errors->any())
    <div class="rt-alert rt-error">
        <div>
            <strong>Please check your information.</strong>

            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    </div>
@endif

<form action="{{ route('admin.room-types.store') }}"
      method="POST"
      enctype="multipart/form-data">

    @csrf

    <div class="rt-form-layout">

        {{-- Room Information --}}

        <section class="rt-form-section">

            <div class="rt-form-heading">

                <div class="rt-stat-icon">
                    <i data-lucide="bed-double"></i>
                </div>

                <div>
                    <h2>Room Information</h2>
                    <p>Enter the details of your room category.</p>
                </div>

            </div>

            <div class="rt-form-fields">

                <div class="rt-field rt-full">

                    <label for="name">Room Type Name *</label>

                    <input type="text"
                           id="name"
                           name="name"
                           value="{{ old('name') }}"
                           placeholder="Enter room type name"
                           maxlength="255"
                           required>

                </div>

                <div class="rt-field rt-full">

                    <label for="description">Description</label>

                    <textarea id="description"
                              name="description"
                              rows="6"
                              placeholder="Describe the room and its features...">{{ old('description') }}</textarea>

                </div>

                <div class="rt-field">

                    <label for="price">Rate per Night (IDR) *</label>

                    <input type="number"
                           id="price"
                           name="price"
                           value="{{ old('price') }}"
                           placeholder="650000"
                           min="0"
                           max="9999999999"
                           step="1"
                           required>

                    <small>Enter the price without separators.</small>

                </div>

                <div class="rt-field">

                    <label for="capacity">Guest Capacity *</label>

                    <input type="number"
                           id="capacity"
                           name="capacity"
                           value="{{ old('capacity', 2) }}"
                           min="1"
                           max="100"
                           required>

                    <small>Maximum guests per room unit.</small>

                </div>

            </div>

        </section>

        {{-- Multiple Room Images --}}

        <section class="rt-form-section">

            <div class="rt-form-heading">

                <div class="rt-stat-icon">
                    <i data-lucide="images"></i>
                </div>

                <div>
                    <h2>Room Images</h2>
                    <p>Upload photos of your room category.</p>
                </div>

            </div>

            <div class="rt-gallery-counter">

                <span>Selected Images</span>

                <strong id="imageCounter">0 / 10</strong>

            </div>

            <div id="imagePreviewGrid"
                 class="rt-gallery-grid">
            </div>

            <label for="images"
                   class="rt-multiple-upload">

                <div class="rt-upload-icon">
                    <i data-lucide="image-plus"></i>
                </div>

                <strong>Upload Room Images</strong>

                <span>Select multiple photos from your device</span>

                <small>JPG, JPEG, PNG or WEBP</small>

            </label>

            <input type="file"
                   id="images"
                   name="images[]"
                   accept=".jpg,.jpeg,.png,.webp"
                   multiple
                   class="rt-file-input">

            <p class="rt-upload-note">
                Maximum 10 images, 100 MB per image.
            </p>

            <div class="rt-gallery-info">

                <i data-lucide="info"></i>

                <span>
                    The first image will automatically become
                    the primary image. You can change it later.
                </span>

            </div>

        </section>

    </div>

    <div class="rt-form-actions">

        <a href="{{ route('admin.room-types.index') }}"
           class="rt-secondary-btn">
            Cancel
        </a>

        <button type="submit" class="rt-primary-btn">
            <i data-lucide="save"></i>
            Save Room Type
        </button>

    </div>

</form>

<script>

    const imageInput = document.getElementById('images');
    const previewGrid = document.getElementById('imagePreviewGrid');
    const imageCounter = document.getElementById('imageCounter');

    const maxImages = 10;
    const maxFileSize = 100 * 1024 * 1024;

    let selectedFiles = [];
    let previewUrls = [];

    const allowedTypes = [
        'image/jpeg',
        'image/png',
        'image/webp'
    ];

    imageInput.addEventListener('change', function () {

        const newFiles = Array.from(this.files);

        for (const file of newFiles) {

            if (!allowedTypes.includes(file.type)) {

                alert(file.name + ' has an invalid image format.');
                continue;

            }

            if (file.size > maxFileSize) {

                alert(file.name + ' exceeds 100 MB.');
                continue;

            }

            if (selectedFiles.length >= maxImages) {

                alert('You can upload a maximum of 10 images.');
                break;

            }

            const isDuplicate = selectedFiles.some(existing =>
                existing.name === file.name &&
                existing.size === file.size &&
                existing.lastModified === file.lastModified
            );

            if (!isDuplicate) {
                selectedFiles.push(file);
            }
        }

        updateFileInput();
        renderPreviews();

    });

    function updateFileInput() {

        const dataTransfer = new DataTransfer();

        selectedFiles.forEach(file => {
            dataTransfer.items.add(file);
        });

        imageInput.files = dataTransfer.files;

    }

    function renderPreviews() {

        previewUrls.forEach(url => {
            URL.revokeObjectURL(url);
        });

        previewUrls = [];

        previewGrid.innerHTML = '';

        imageCounter.textContent =
            selectedFiles.length + ' / ' + maxImages;

        selectedFiles.forEach((file, index) => {

            const imageUrl = URL.createObjectURL(file);

            previewUrls.push(imageUrl);

            const card = document.createElement('div');

            card.className = 'rt-gallery-item';

            card.innerHTML = `
                <img src="${imageUrl}"
                     alt="Room image ${index + 1}">

                ${index === 0
                    ? '<span class="rt-primary-label">Primary</span>'
                    : ''}

                <button type="button"
                        class="rt-remove-image"
                        aria-label="Remove image ${index + 1}"
                        onclick="removeImage(${index})">

                    <i data-lucide="x"></i>

                </button>
            `;

            previewGrid.appendChild(card);

        });

        if (window.lucide) {
            lucide.createIcons();
        }

    }

    function removeImage(index) {

        selectedFiles.splice(index, 1);

        updateFileInput();
        renderPreviews();

    }

</script>

@endsection
