@extends('admin.layouts.app')

@section('title', 'Edit Room Type')
@section('page', 'Edit Room Type')

@section('content')

<link rel="stylesheet" href="{{ asset('css/room-types.css') }}">

<div class="page-heading">
    <div>
        <p class="eyebrow">PROPERTY MANAGEMENT</p>
        <h1>Edit Room Type</h1>
        <p class="page-description">
            Update room information and manage room images.
        </p>
    </div>

    <a href="{{ route('admin.room-types.index') }}"
       class="rt-secondary-btn">
        <i data-lucide="arrow-left"></i>
        Back to Room Types
    </a>
</div>

@if(session('success'))
    <div class="rt-alert rt-success">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="rt-alert rt-error">
        {{ session('error') }}
    </div>
@endif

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

<form action="{{ route('admin.room-types.update', $roomType) }}"
      method="POST"
      enctype="multipart/form-data">

    @csrf
    @method('PUT')

    <div class="rt-form-layout">

        {{-- Room Information --}}

        <section class="rt-form-section">

            <div class="rt-form-heading">
                <div class="rt-stat-icon">
                    <i data-lucide="bed-double"></i>
                </div>

                <div>
                    <h2>Room Information</h2>
                    <p>Update your room category details.</p>
                </div>
            </div>

            <div class="rt-form-fields">

                <div class="rt-field rt-full">
                    <label for="name">Room Type Name *</label>

                    <input type="text"
                           id="name"
                           name="name"
                           value="{{ old('name', $roomType->name) }}"
                           maxlength="255"
                           required>
                </div>

                <div class="rt-field rt-full">
                    <label for="description">Description</label>

                    <textarea id="description"
                              name="description"
                              rows="6">{{ old('description', $roomType->description) }}</textarea>
                </div>

                <div class="rt-field">
                    <label for="price">Rate per Night (IDR) *</label>

                    <input type="number"
                           id="price"
                           name="price"
                           value="{{ old('price', (float) $roomType->price) }}"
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
                           value="{{ old('capacity', $roomType->capacity) }}"
                           min="1"
                           max="100"
                           required>

                    <small>Maximum guests per room unit.</small>
                </div>

            </div>

        </section>

        {{-- Room Images --}}

        <section class="rt-form-section">

            <div class="rt-form-heading">

                <div class="rt-stat-icon">
                    <i data-lucide="images"></i>
                </div>

                <div>
                    <h2>Room Images</h2>
                    <p>Manage your room photo gallery.</p>
                </div>

            </div>

            <div class="rt-gallery-counter">
                <span>Existing Images</span>

                <strong id="imageCounter">
                    {{ $roomType->images->count() }} / 10
                </strong>
            </div>

            {{-- Existing Images --}}

            <div class="rt-gallery-grid">

                @foreach($roomType->images as $image)

                    <div class="rt-gallery-item">

                        <img src="{{ asset('storage/' . $image->image_path) }}"
                             alt="{{ $roomType->name }}">

                        @if($image->is_primary)

                            <span class="rt-primary-label">
                                Primary
                            </span>

                        @else

                            <button type="submit"
                                    form="primary-{{ $image->id }}"
                                    class="rt-set-primary"
                                    title="Set as primary image"
                                    aria-label="Set as primary image"
                                    onclick="return confirm('Set this photo as primary? Unsaved changes will be lost.')">

                                <i data-lucide="star"></i>

                            </button>

                        @endif

                        <button type="submit"
                                form="delete-{{ $image->id }}"
                                class="rt-remove-image"
                                title="Delete image"
                                aria-label="Delete image"
                                onclick="return confirm('Delete this image? Unsaved changes will be lost.')">

                            <i data-lucide="x"></i>

                        </button>

                    </div>

                @endforeach

            </div>

            {{-- New Images --}}

            <div id="newImagesHeading"
                 class="rt-gallery-counter"
                 hidden>

                <span>New Images</span>
                <strong id="newImageCounter">0</strong>

            </div>

            <div id="imagePreviewGrid"
                 class="rt-gallery-grid">
            </div>

            @if($roomType->images->count() < 10)

                <label for="images"
                       class="rt-multiple-upload">

                    <div class="rt-upload-icon">
                        <i data-lucide="image-plus"></i>
                    </div>

                    <strong>Add More Images</strong>

                    <span>
                        Select multiple photos from your device
                    </span>

                    <small>
                        JPG, JPEG, PNG or WEBP
                    </small>

                </label>

                <input type="file"
                       id="images"
                       name="images[]"
                       accept=".jpg,.jpeg,.png,.webp"
                       multiple
                       class="rt-file-input">

                <p class="rt-upload-note">

                    You can add
                    {{ 10 - $roomType->images->count() }}
                    more images. Maximum 100 MB per image.

                </p>

            @else

                <div class="rt-gallery-info">

                    <i data-lucide="info"></i>

                    <span>
                        Maximum image limit reached.
                        Delete an existing image to add a new one.
                    </span>

                </div>

            @endif

            <div class="rt-gallery-info">

                <i data-lucide="info"></i>

                <span>
                    Click the star icon to set a primary image.
                    Click the X icon to remove an image.
                    New images will be saved when you click
                    Save Changes.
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
            Save Changes
        </button>

    </div>

</form>

{{-- Separate forms for existing images --}}

@foreach($roomType->images as $image)

    <form id="primary-{{ $image->id }}"
          action="{{ route('admin.room-types.images.primary', [$roomType, $image]) }}"
          method="POST">

        @csrf
        @method('PATCH')

    </form>

    <form id="delete-{{ $image->id }}"
          action="{{ route('admin.room-types.images.destroy', [$roomType, $image]) }}"
          method="POST">

        @csrf
        @method('DELETE')

    </form>

@endforeach

<script>

    const imageInput = document.getElementById('images');
    const previewGrid = document.getElementById('imagePreviewGrid');
    const imageCounter = document.getElementById('imageCounter');
    const newImagesHeading = document.getElementById('newImagesHeading');
    const newImageCounter = document.getElementById('newImageCounter');

    const existingCount = Number("{{ $roomType->images->count() }}");
    const maxImages = 10;
    const maxFileSize = 100 * 1024 * 1024;

    let selectedFiles = [];
    let previewUrls = [];

    const allowedTypes = [
        'image/jpeg',
        'image/png',
        'image/webp'
    ];

    if (imageInput) {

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

                const isDuplicate = selectedFiles.some(existing =>
                    existing.name === file.name &&
                    existing.size === file.size &&
                    existing.lastModified === file.lastModified
                );

                if (isDuplicate) {
                    continue;
                }

                if (existingCount + selectedFiles.length >= maxImages) {
                    alert('A room type can have a maximum of 10 images.');
                    break;
                }

                selectedFiles.push(file);

            }

            updateFileInput();
            renderPreviews();

        });

    }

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
            (existingCount + selectedFiles.length) + ' / 10';

        newImageCounter.textContent = selectedFiles.length;

        newImagesHeading.hidden = selectedFiles.length === 0;

        selectedFiles.forEach((file, index) => {

            const imageUrl = URL.createObjectURL(file);

            previewUrls.push(imageUrl);

            const card = document.createElement('div');

            card.className = 'rt-gallery-item';

            card.innerHTML = `
                <img src="${imageUrl}"
                     alt="New room image ${index + 1}">

                <span class="rt-new-label">New</span>

                <button type="button"
                        class="rt-remove-image"
                        aria-label="Remove new image"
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
