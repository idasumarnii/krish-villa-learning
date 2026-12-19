@extends('admin.layouts.app')

@section('title', 'Villa Profile')
@section('page', 'Villa Profile')

@section('content')

<link rel="stylesheet" href="{{ asset('css/villa-profile.css') }}">

<div class="page-heading">
    <div>
        <p class="eyebrow">PROPERTY MANAGEMENT</p>
        <h1>Villa Profile</h1>
        <p class="page-description">
            Manage your property information and identity.
        </p>
    </div>
</div>

@if(session('success'))
    <div class="profile-alert success-alert">
        <i data-lucide="check-circle"></i>
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="profile-alert error-alert">
        <div>
            <strong>Please check your information.</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif

<form action="{{ route('admin.villa-profile.update') }}"
      method="POST"
      enctype="multipart/form-data"
      class="profile-form">

    @csrf
    @method('PUT')

    {{-- Villa Cover Image --}}

    <div class="villa-cover">

        <img id="coverPreview"
             class="villa-cover-image"
             src="{{ $coverImage
                 ? asset('storage/' . $coverImage->image_path)
                 : asset('images/login-bg.jpg') }}"
             alt="Villa Cover Image">

        <div class="villa-cover-gradient"></div>

        <div class="cover-content">

            <div class="cover-information">
                <p class="cover-eyebrow">YOUR PROPERTY</p>

                <h2 id="coverName">
                    {{ old('name', $profile->name ?? 'Krish Villa Ubud') }}
                </h2>

                <div class="cover-location">
                    <i data-lucide="map-pin"></i>
                    <span>Ubud, Bali, Indonesia</span>
                </div>
            </div>

            <label for="cover_image" class="change-cover">
                <i data-lucide="camera"></i>
                Change Cover
            </label>

            <input type="file"
                   id="cover_image"
                   name="cover_image"
                   class="cover-input"
                   accept=".jpg,.jpeg,.png,.webp">

        </div>

    </div>

    <div class="cover-note">
        <i data-lucide="info"></i>
        <span id="coverNote">
            JPG, JPEG, PNG or WEBP. Maximum file size: 5 MB.
        </span>
    </div>

    {{-- General Information --}}

    <section class="profile-section">

        <div class="section-heading">
            <div class="section-icon">
                <i data-lucide="house"></i>
            </div>
            <div>
                <h2>General Information</h2>
                <p>Basic details about your property.</p>
            </div>
        </div>

        <div class="profile-fields">

            <div class="form-group full-width">
                <label for="name">
                    Property Name <span>*</span>
                </label>

                <input type="text"
                       id="name"
                       name="name"
                       value="{{ old('name', $profile->name ?? 'Krish Villa Ubud') }}"
                       required>
            </div>

            <div class="form-group full-width">
                <label for="description">
                    Property Description
                </label>

                <textarea id="description"
                          name="description"
                          rows="5"
                          placeholder="Describe your property...">{{ old('description', $profile->description ?? '') }}</textarea>
            </div>

            <div class="form-group full-width">
                <label for="address">
                    Property Address
                </label>

                <textarea id="address"
                          name="address"
                          rows="3"
                          placeholder="Enter property address">{{ old('address', $profile->address ?? '') }}</textarea>
            </div>

        </div>

    </section>


    {{-- About Us Information --}}

    <section class="profile-section">

        <div class="section-heading">

            <div class="section-icon">
                <i data-lucide="book-open"></i>
            </div>

            <div>
                <h2>About Us Information</h2>
                <p>Manage additional content displayed on the About Us page.</p>
            </div>

        </div>

        <div class="profile-fields">

            {{-- About Title --}}

            <div class="form-group full-width">

                <label for="about_title">
                    About Title
                </label>

                <input type="text"
                       id="about_title"
                       name="about_title"
                       maxlength="255"
                       placeholder="Enter about section title"
                       value="{{ old('about_title', $profile->about_title ?? '') }}">

            </div>

            {{-- About Description --}}

            <div class="form-group full-width">

                <label for="about_description">
                    About Description
                </label>

                <textarea id="about_description"
                          name="about_description"
                          rows="5"
                          placeholder="Describe more about your property...">{{ old('about_description', $profile->about_description ?? '') }}</textarea>

            </div>

            {{-- About Image --}}

            <div class="form-group full-width">

                <label for="about_image_id">
                    About Image
                </label>

                @php
                    $selectedAboutId = old(
                        'about_image_id',
                        $profile?->about_image_id
                    );

                    $selectedAboutImage = $galleryImages->first(
                        fn ($image) =>
                            (string) $image->id ===
                            (string) $selectedAboutId
                    );
                @endphp

                <select id="about_image_id"
                        name="about_image_id">

                    <option value="">
                        Select photo from Villa Photos
                    </option>

                    @foreach($galleryImages as $image)

                        <option value="{{ $image->id }}"
                                data-image="{{ asset('storage/' . $image->image_path) }}"
                                @selected((string) $selectedAboutId === (string) $image->id)>

                            {{ $image->caption ?: 'Villa Photo #' . $image->id }}

                            {{ $image->is_primary ? ' (Primary)' : '' }}

                        </option>

                    @endforeach

                </select>

                <small class="about-field-note">
                    Select an existing photo from Villa Photos
                    without uploading a new file.
                </small>

            </div>

            {{-- Selected Image Preview --}}

            <div class="form-group full-width">

                <div class="about-image-preview">

                    <img id="aboutImagePreview"
                         src="{{ $selectedAboutImage
                             ? asset('storage/' . $selectedAboutImage->image_path)
                             : '' }}"
                         alt="About Us Image"
                         @if(!$selectedAboutImage) hidden @endif>

                    <div id="aboutImagePlaceholder"
                         class="about-image-placeholder"
                         @if($selectedAboutImage) hidden @endif>

                        <i data-lucide="image"></i>

                        <span>No image selected</span>

                        <small>
                            Select an image to display its preview.
                        </small>

                    </div>

                </div>

            </div>

        </div>

    </section>

    {{-- Villa Photos --}}

    <section class="profile-section">

        <div class="section-heading">

            <div class="section-icon">
                <i data-lucide="images"></i>
            </div>

            <div>
                <h2>Villa Photos</h2>
                <p>Manage all villa photographs used for Hero, Collections, About Us, and Contact.</p>
            </div>

        </div>

        <div class="vp-gallery-counter">
            <span>Uploaded Villa Photos</span>
            <strong>{{ $galleryImages->count() }} {{ $galleryImages->count() === 1 ? 'photo' : 'photos' }}</strong>
        </div>

        @if($galleryImages->isNotEmpty())

            <div class="vp-gallery-grid">

                @foreach($galleryImages as $image)

                    <div class="vp-gallery-card">

                        <div class="vp-gallery-thumb">

                            <img src="{{ asset('storage/' . $image->image_path) }}"
                                 alt="{{ $image->caption ?: 'Villa Photo' }}"
                                 loading="lazy">

                            @if($image->is_primary)

                                <span class="vp-primary-label">
                                    <i data-lucide="star"></i>
                                    Primary
                                </span>

                            @else

                                <button type="submit"
                                        form="villa-photo-primary-{{ $image->id }}"
                                        class="vp-set-primary"
                                        title="Set as primary cover photo"
                                        aria-label="Set as primary cover photo"
                                        onclick="return confirm('Set this photo as the primary cover photo? Unsaved form changes will be lost.')">

                                    <i data-lucide="star"></i>

                                </button>

                            @endif

                            <button type="submit"
                                    form="villa-photo-delete-{{ $image->id }}"
                                    class="vp-remove-image"
                                    title="Delete photo"
                                    aria-label="Delete photo"
                                    onclick="return confirm('Delete this villa photo? Unsaved form changes will be lost.')">

                                <i data-lucide="x"></i>

                            </button>

                        </div>

                        <div class="vp-gallery-caption">

                            <input type="text"
                                   name="captions[{{ $image->id }}]"
                                   value="{{ old('captions.' . $image->id, $image->caption) }}"
                                   maxlength="255"
                                   placeholder="Photo caption (optional)">

                        </div>

                    </div>

                @endforeach

            </div>

        @else

            <div class="vp-gallery-empty">
                <i data-lucide="image"></i>
                <span>No villa photos uploaded yet.</span>
            </div>

        @endif

        <div id="newVillaPhotosHeading"
             class="vp-gallery-counter"
             style="margin-top: 24px;"
             hidden>

            <span>Selected New Photos</span>
            <strong id="newVillaPhotosCount">0 / 10</strong>

        </div>

        <div id="villaPhotosPreviewGrid"
             class="vp-gallery-grid">
        </div>

        <label for="villa_images"
               class="vp-multiple-upload"
               id="villaUploadArea">

            <div class="vp-upload-icon">
                <i data-lucide="image-plus"></i>
            </div>

            <strong>Add Villa Photos</strong>

            <span>Select up to 10 photos from your device</span>

            <small>JPG, JPEG, PNG or WEBP &middot; Max 100 MB per photo</small>

        </label>

        <input type="file"
               id="villa_images"
               name="villa_images[]"
               accept=".jpg,.jpeg,.png,.webp"
               multiple
               class="cover-input">

        <div class="form-group full-width" style="margin-top: 18px;">

            <label for="villa_image_caption">
                Default Caption for Newly Added Photos
            </label>

            <input type="text"
                   id="villa_image_caption"
                   name="villa_image_caption"
                   maxlength="255"
                   placeholder="Optional caption for newly uploaded photos..."
                   value="{{ old('villa_image_caption') }}">

        </div>

        <div class="bank-information-note" style="margin-top: 18px;">

            <i data-lucide="info"></i>

            <p>
                Click the star icon on an existing photo to set it as the primary cover/hero image without re-uploading.
                Duplicate photos already in Villa Photos are automatically skipped.
                New photos and captions are saved when you click <strong>Save Changes</strong>.
            </p>

        </div>

    </section>

    {{-- Contact Information --}}

    <section class="profile-section">

        <div class="section-heading">
            <div class="section-icon">
                <i data-lucide="contact"></i>
            </div>
            <div>
                <h2>Contact Information</h2>
                <p>Help your guests connect with your property.</p>
            </div>
        </div>

        <div class="profile-fields">

            <div class="form-group">
                <label for="phone">Phone Number</label>

                <input type="tel"
                       id="phone"
                       name="phone"
                       placeholder="+62..."
                       value="{{ old('phone', $profile->phone ?? '') }}">
            </div>

            <div class="form-group">
                <label for="whatsapp">WhatsApp</label>

                <input type="tel"
                       id="whatsapp"
                       name="whatsapp"
                       placeholder="+62..."
                       value="{{ old('whatsapp', $profile->whatsapp ?? '') }}">
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>

                <input type="email"
                       id="email"
                       name="email"
                       placeholder="Enter email address"
                       value="{{ old('email', $profile->email ?? '') }}">
            </div>

            <div class="form-group">
    <label for="maps_url">Google Maps Link</label>

    <input type="url"
           id="maps_url"
           name="maps_url"
           maxlength="2048"
           placeholder="https://maps.app.goo.gl/..."
           value="{{ old('maps_url', $profile->maps_url ?? '') }}">
</div>

<div class="form-group full-width">
    <label for="maps_embed_url">
        Google Maps Embed URL
    </label>

    <input type="url"
           id="maps_embed_url"
           name="maps_embed_url"
           maxlength="4096"
           placeholder="https://www.google.com/maps/embed?pb=..."
           value="{{ old('maps_embed_url', $profile->maps_embed_url ?? '') }}">

    <small class="maps-field-note">
        Open Google Maps, select Share, then Embed a map.
        Copy only the URL inside the iframe src attribute.
        This map will be displayed on the website footer.
    </small>
</div>

            </div>

        </div>

    </section>

    {{-- Property Policies --}}

    <section class="profile-section">

        <div class="section-heading">
            <div class="section-icon">
                <i data-lucide="clock"></i>
            </div>
            <div>
                <h2>Property Policies</h2>
                <p>Set your standard arrival and departure times.</p>
            </div>
        </div>

        <div class="profile-fields">

            <div class="form-group">
                <label for="check_in_time">
                    Check-in Time
                </label>

                <input type="time"
                       id="check_in_time"
                       name="check_in_time"
                       value="{{ old('check_in_time', substr($profile->check_in_time ?? '', 0, 5)) }}">
            </div>

            <div class="form-group">
                <label for="check_out_time">
                    Check-out Time
                </label>

                <input type="time"
                       id="check_out_time"
                       name="check_out_time"
                       value="{{ old('check_out_time', substr($profile->check_out_time ?? '', 0, 5)) }}">
            </div>

        </div>

    </section>

        {{-- Bank Account Information --}}

    <section class="profile-section">

        <div class="section-heading">
            <div class="section-icon">
                <i data-lucide="landmark"></i>
            </div>
            <div>
                <h2>Bank Account Information</h2>
                <p>Manage bank transfer payment details.</p>
            </div>
        </div>

        <div class="profile-fields">

            <div class="form-group">
                <label for="bank_name">
                    Bank Name
                </label>

                <input type="text"
                       id="bank_name"
                       name="bank_name"
                       maxlength="100"
                       placeholder="Enter bank name"
                       value="{{ old('bank_name', $profile->bank_name ?? '') }}">
            </div>

            <div class="form-group">
                <label for="bank_account_name">
                    Account Holder Name
                </label>

                <input type="text"
                       id="bank_account_name"
                       name="bank_account_name"
                       maxlength="150"
                       placeholder="Enter account holder name"
                       value="{{ old('bank_account_name', $profile->bank_account_name ?? '') }}">
            </div>

            <div class="form-group full-width">
                <label for="bank_account_number">
                    Account Number
                </label>

                <input type="text"
                       id="bank_account_number"
                       name="bank_account_number"
                       maxlength="50"
                       inputmode="numeric"
                       placeholder="Enter bank account number"
                       value="{{ old('bank_account_number', $profile->bank_account_number ?? '') }}">
            </div>

            <div class="bank-information-note full-width">
                <i data-lucide="info"></i>

                <p>
                    Bank account details are intended for guests
                    with confirmed reservations who selected
                    bank transfer as their payment method.
                    Please ensure all information is correct.
                </p>
            </div>

        </div>

    </section>

    <div class="profile-actions">

        <a href="{{ route('admin.dashboard') }}"
           class="profile-cancel">
            Cancel
        </a>

        <button type="submit" class="profile-save">
            <i data-lucide="save"></i>
            Save Changes
        </button>

    </div>

</form>

{{-- Separate forms for Villa Photo actions --}}

@foreach($galleryImages as $image)

    <form id="villa-photo-primary-{{ $image->id }}"
          action="{{ route('admin.villa-profile.photos.primary', $image) }}"
          method="POST">

        @csrf
        @method('PATCH')

    </form>

    <form id="villa-photo-delete-{{ $image->id }}"
          action="{{ route('admin.villa-profile.photos.destroy', $image) }}"
          method="POST">

        @csrf
        @method('DELETE')

    </form>

@endforeach

<script>
    const coverInput = document.getElementById('cover_image');
    const coverPreview = document.getElementById('coverPreview');
    const coverNote = document.getElementById('coverNote');
    const propertyName = document.getElementById('name');
    const coverName = document.getElementById('coverName');

    const originalCover = coverPreview.src;
    let previewUrl = null;

    coverInput.addEventListener('change', function () {

        const file = this.files[0];

        if (!file) return;

        const allowedTypes = [
            'image/jpeg',
            'image/png',
            'image/webp'
        ];

        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
            previewUrl = null;
        }

        coverPreview.src = originalCover;

        if (!allowedTypes.includes(file.type)) {
            alert('Please select a JPG, PNG or WEBP image.');
            this.value = '';
            coverNote.textContent = 'Please select a valid image.';
            return;
        }

        if (file.size > 5 * 1024 * 1024) {
            alert('Image size must not exceed 5 MB.');
            this.value = '';
            coverNote.textContent = 'Maximum file size: 5 MB.';
            return;
        }

        previewUrl = URL.createObjectURL(file);
        coverPreview.src = previewUrl;

        coverNote.textContent =
            file.name + ' — Click Save Changes to upload.';

    });

    propertyName.addEventListener('input', function () {
        coverName.textContent =
            this.value.trim() || 'Krish Villa Ubud';
    });

    // About Us Image Preview

    const aboutImageSelect =
        document.getElementById('about_image_id');

    const aboutImagePreview =
        document.getElementById('aboutImagePreview');

    const aboutImagePlaceholder =
        document.getElementById('aboutImagePlaceholder');

    function updateAboutImagePreview() {

        const selectedOption =
            aboutImageSelect.options[
                aboutImageSelect.selectedIndex
            ];

        const imageUrl =
            selectedOption?.dataset.image;

        if (imageUrl) {

            aboutImagePreview.src = imageUrl;
            aboutImagePreview.hidden = false;
            aboutImagePlaceholder.hidden = true;

        } else {

            aboutImagePreview.removeAttribute('src');
            aboutImagePreview.hidden = true;
            aboutImagePlaceholder.hidden = false;

        }
    }

    aboutImageSelect.addEventListener(
        'change',
        updateAboutImagePreview
    );

    updateAboutImagePreview();

    // Multi-file Villa Photos Preview

    const villaImagesInput = document.getElementById('villa_images');
    const villaPreviewGrid = document.getElementById('villaPhotosPreviewGrid');
    const newVillaPhotosHeading = document.getElementById('newVillaPhotosHeading');
    const newVillaPhotosCount = document.getElementById('newVillaPhotosCount');

    const maxNewPhotos = 10;
    const maxNewPhotoSize = 100 * 1024 * 1024;
    let stagedFiles = [];
    let stagedPreviewUrls = [];

    function syncVillaImagesInput() {
        const dt = new DataTransfer();
        stagedFiles.forEach((file) => dt.items.add(file));
        villaImagesInput.files = dt.files;
    }

    function renderStagedPreviews() {
        stagedPreviewUrls.forEach((url) => URL.revokeObjectURL(url));
        stagedPreviewUrls = [];
        villaPreviewGrid.innerHTML = '';

        if (!stagedFiles.length) {
            newVillaPhotosHeading.hidden = true;
            newVillaPhotosCount.textContent = '0 / ' + maxNewPhotos;
            return;
        }

        newVillaPhotosHeading.hidden = false;
        newVillaPhotosCount.textContent = stagedFiles.length + ' / ' + maxNewPhotos;

        stagedFiles.forEach((file, index) => {
            const url = URL.createObjectURL(file);
            stagedPreviewUrls.push(url);

            const card = document.createElement('div');
            card.className = 'vp-gallery-card vp-staged-card';

            const thumb = document.createElement('div');
            thumb.className = 'vp-gallery-thumb';

            const img = document.createElement('img');
            img.src = url;
            img.alt = file.name;

            const badge = document.createElement('span');
            badge.className = 'vp-staged-label';
            badge.textContent = 'New';

            const removeBtn = document.createElement('button');
            removeBtn.type = 'button';
            removeBtn.className = 'vp-remove-image';
            removeBtn.title = 'Remove selected photo';
            removeBtn.setAttribute('aria-label', 'Remove selected photo');
            removeBtn.innerHTML = '<i data-lucide="x"></i>';
            removeBtn.addEventListener('click', function () {
                stagedFiles.splice(index, 1);
                syncVillaImagesInput();
                renderStagedPreviews();
            });

            thumb.appendChild(img);
            thumb.appendChild(badge);
            thumb.appendChild(removeBtn);

            const captionInfo = document.createElement('div');
            captionInfo.className = 'vp-staged-name';
            captionInfo.textContent = file.name;

            card.appendChild(thumb);
            card.appendChild(captionInfo);
            villaPreviewGrid.appendChild(card);
        });

        if (window.lucide) {
            lucide.createIcons();
        }
    }

    villaImagesInput.addEventListener('change', function () {
        const incoming = Array.from(this.files || []);
        const validTypes = ['image/jpeg', 'image/png', 'image/webp'];

        for (const file of incoming) {
            if (!validTypes.includes(file.type)) {
                alert(file.name + ': Please select a JPG, PNG or WEBP image.');
                continue;
            }

            if (file.size > maxNewPhotoSize) {
                alert(file.name + ': File size must not exceed 100 MB.');
                continue;
            }

            if (stagedFiles.length >= maxNewPhotos) {
                alert('You can select up to ' + maxNewPhotos + ' new photos per save.');
                break;
            }

            const alreadyStaged = stagedFiles.some(
                (existing) => existing.name === file.name && existing.size === file.size
            );

            if (!alreadyStaged) {
                stagedFiles.push(file);
            }
        }

        syncVillaImagesInput();
        renderStagedPreviews();
    });

</script>

@endsection
