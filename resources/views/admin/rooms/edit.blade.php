@extends('admin.layouts.app')

@section('title', 'Edit Room')
@section('page', 'Edit Room')

@section('content')

<link rel="stylesheet" href="{{ asset('css/rooms.css') }}">

<div class="page-heading">

    <div>
        <p class="eyebrow">PROPERTY MANAGEMENT</p>
        <h1>Edit Room</h1>
        <p class="page-description">
            Update room details and operational status.
        </p>
    </div>

    <a href="{{ route('admin.rooms.index') }}"
       class="rm-secondary-btn">
        <i data-lucide="arrow-left"></i>
        Back to Rooms
    </a>

</div>

@if($errors->any())
    <div class="rm-alert rm-error">
        <div>
            <strong>Please check your information.</strong>

            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    </div>
@endif

<form action="{{ route('admin.rooms.update', $room) }}"
      method="POST">

    @csrf
    @method('PUT')

    <div class="rm-form-layout">

        <section class="rm-form-section">

            <div class="rm-form-heading">

                <div class="rm-stat-icon">
                    <i data-lucide="bed-double"></i>
                </div>

                <div>
                    <h2>Room Information</h2>
                    <p>Update your room unit details.</p>
                </div>

            </div>

            <div class="rm-form-fields">

                <div class="rm-field">

                    <label for="room_name">Room Name *</label>

                    <input type="text"
                           id="room_name"
                           name="room_name"
                           value="{{ old('room_name', $room->room_name) }}"
                           maxlength="255"
                           required>

                    <small>
                        Enter a unique name for this room unit.
                    </small>

                </div>

                <div class="rm-field">

                    <label for="room_type_id">Room Type *</label>

                    <select id="room_type_id"
                            name="room_type_id"
                            required>

                        <option value="">Select Room Type</option>

                        @foreach($roomTypes as $type)

                            <option value="{{ $type->id }}"
                                data-price="{{ number_format($type->price, 0, ',', '.') }}"
                                data-capacity="{{ $type->capacity }}"
                                data-name="{{ $type->name }}"
                                @selected(old('room_type_id', $room->room_type_id) == $type->id)>

                                {{ $type->name }}

                            </option>

                        @endforeach

                    </select>

                    <small>
                        Rate and capacity follow the selected room type.
                    </small>

                </div>

                <div class="rm-field">

                    <label for="status">Operational Status *</label>

                    <select id="status" name="status" required>

                        <option value="active"
                            @selected(old('status', $room->status) === 'active')>
                            Active
                        </option>

                        <option value="maintenance"
                            @selected(old('status', $room->status) === 'maintenance')>
                            Maintenance
                        </option>

                        <option value="inactive"
                            @selected(old('status', $room->status) === 'inactive')>
                            Inactive
                        </option>

                    </select>

                    <small>
                        Determine the operational status of this room.
                    </small>

                </div>

            </div>

        </section>

        {{-- Room Type Summary --}}

        <section class="rm-form-section">

            <div class="rm-form-heading">

                <div class="rm-stat-icon">
                    <i data-lucide="layers"></i>
                </div>

                <div>
                    <h2>Room Type Summary</h2>
                    <p>Details of the selected room category.</p>
                </div>

            </div>

            <div class="rm-summary">

                <div class="rm-summary-icon">
                    <i data-lucide="bed-double"></i>
                </div>

                <h3 id="typeName">No Room Type Selected</h3>

                <div class="rm-summary-row">
                    <span>Rate per Night</span>
                    <strong id="typePrice">—</strong>
                </div>

                <div class="rm-summary-row">
                    <span>Guest Capacity</span>
                    <strong id="typeCapacity">—</strong>
                </div>

            </div>

            <div class="rm-info">

                <i data-lucide="info"></i>

                <span>
                    Room rates, capacity, and images are managed
                    through the Room Types menu.
                </span>

            </div>

        </section>

    </div>

    <div class="rm-form-actions">

        <a href="{{ route('admin.rooms.index') }}"
           class="rm-secondary-btn">
            Cancel
        </a>

        <button type="submit" class="rm-primary-btn">
            <i data-lucide="save"></i>
            Save Changes
        </button>

    </div>

</form>

<script>

    const roomTypeSelect = document.getElementById('room_type_id');

    function updateRoomSummary() {

        const selected =
            roomTypeSelect.options[roomTypeSelect.selectedIndex];

        document.getElementById('typeName').textContent =
            selected.dataset.name || 'No Room Type Selected';

        document.getElementById('typePrice').textContent =
            selected.dataset.price
                ? 'IDR ' + selected.dataset.price
                : '—';

        document.getElementById('typeCapacity').textContent =
            selected.dataset.capacity
                ? selected.dataset.capacity + ' Guests'
                : '—';

    }

    roomTypeSelect.addEventListener('change', updateRoomSummary);

    updateRoomSummary();

</script>

@endsection
