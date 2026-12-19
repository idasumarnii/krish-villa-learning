@extends('admin.layouts.app')

@section('title', 'Rooms')
@section('page', 'Rooms')

@section('content')

<link rel="stylesheet" href="{{ asset('css/rooms.css') }}">

<div class="page-heading">
    <div>
        <p class="eyebrow">PROPERTY MANAGEMENT</p>
        <h1>Rooms</h1>
        <p class="page-description">
            Manage individual room units and operational status.
        </p>
    </div>

    <a href="{{ route('admin.rooms.create') }}"
       class="rm-primary-btn">
        <i data-lucide="plus"></i>
        Add Room
    </a>
</div>

@if(session('success'))
    <div class="rm-alert rm-success">
        <i data-lucide="check-circle"></i>
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="rm-alert rm-error">
        <i data-lucide="alert-circle"></i>
        {{ session('error') }}
    </div>
@endif

{{-- Room Statistics --}}

<div class="rm-stats">

    <div class="rm-stat">
        <div>
            <p>Total Rooms</p>
            <h2>{{ $totalRooms }}</h2>
        </div>

        <div class="rm-stat-icon">
            <i data-lucide="bed-double"></i>
        </div>
    </div>

    <div class="rm-stat">
        <div>
            <p>Active Rooms</p>
            <h2>{{ $activeRooms }}</h2>
        </div>

        <div class="rm-stat-icon rm-icon-active">
            <i data-lucide="check-circle"></i>
        </div>
    </div>

    <div class="rm-stat">
        <div>
            <p>Maintenance</p>
            <h2>{{ $maintenanceRooms }}</h2>
        </div>

        <div class="rm-stat-icon rm-icon-maintenance">
            <i data-lucide="wrench"></i>
        </div>
    </div>

    <div class="rm-stat">
        <div>
            <p>Inactive Rooms</p>
            <h2>{{ $inactiveRooms }}</h2>
        </div>

        <div class="rm-stat-icon rm-icon-inactive">
            <i data-lucide="ban"></i>
        </div>
    </div>

</div>

{{-- Search and Filter --}}

<div class="rm-table-section">

    <div class="rm-section-heading">
        <div>
            <h2>Room Inventory</h2>
            <p>View and manage all registered room units.</p>
        </div>

        <span>{{ $rooms->total() }} rooms</span>
    </div>

    <form action="{{ route('admin.rooms.index') }}"
          method="GET"
          class="rm-filter">

        <div class="rm-search">
            <i data-lucide="search"></i>

            <input type="text"
                   name="search"
                   value="{{ $search }}"
                   placeholder="Search rooms...">
        </div>

        <select name="room_type_id">
            <option value="">All Room Types</option>

            @foreach($roomTypes as $type)
                <option value="{{ $type->id }}"
                    @selected($roomTypeId == $type->id)>

                    {{ $type->name }}

                </option>
            @endforeach
        </select>

        <select name="status">

            <option value="">All Status</option>

            <option value="active"
                @selected($status === 'active')>
                Active
            </option>

            <option value="maintenance"
                @selected($status === 'maintenance')>
                Maintenance
            </option>

            <option value="inactive"
                @selected($status === 'inactive')>
                Inactive
            </option>

        </select>

        <button type="submit" class="rm-primary-btn">
            <i data-lucide="list-filter"></i>
            Filter
        </button>

        @if($search || $status || $roomTypeId)

            <a href="{{ route('admin.rooms.index') }}"
               class="rm-secondary-btn">
                Reset
            </a>

        @endif

    </form>

    {{-- Room Table --}}

    @if($rooms->count() > 0)

        <div class="rm-table-wrapper">

            <table class="rm-table">

                <thead>
                    <tr>
                        <th>Room Unit</th>
                        <th>Room Type</th>
                        <th>Rate / Night</th>
                        <th>Capacity</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($rooms as $room)

                        @php
                            $image = $room->roomType->images
                                ->firstWhere('is_primary', true)
                                ?? $room->roomType->images->first();
                        @endphp

                        <tr>

                            <td>
                                <div class="rm-room-info">

                                    <div class="rm-room-image">

                                        @if($image)

                                            <img src="{{ asset('storage/' . $image->image_path) }}"
                                                 alt="{{ $room->room_name }}">

                                        @else

                                            <i data-lucide="bed-double"></i>

                                        @endif

                                    </div>

                                    <div>
                                        <strong>{{ $room->room_name }}</strong>
                                        <small>Room Unit</small>
                                    </div>

                                </div>
                            </td>

                            <td>
                                {{ $room->roomType->name }}
                            </td>

                            <td>
                                IDR {{ number_format($room->roomType->price, 0, ',', '.') }}
                            </td>

                            <td>
                                <div class="rm-capacity">
                                    <i data-lucide="users"></i>
                                    {{ $room->roomType->capacity }} Guests
                                </div>
                            </td>

                            <td>
                                <span class="rm-status rm-status-{{ $room->status }}">
                                    <span class="rm-status-dot"></span>
                                    {{ ucfirst($room->status) }}
                                </span>
                            </td>

                            <td>

                                <div class="rm-actions">

                                    <a href="{{ route('admin.rooms.edit', $room) }}"
                                       class="rm-action-btn"
                                       title="Edit room"
                                       aria-label="Edit room">

                                        <i data-lucide="pencil"></i>

                                    </a>

                                    <form action="{{ route('admin.rooms.destroy', $room) }}"
                                          method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete this room?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="rm-action-btn rm-delete-btn"
                                                title="Delete room"
                                                aria-label="Delete room"
                                                @disabled($room->reservations_count > 0)>

                                            <i data-lucide="trash-2"></i>

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

        @if($rooms->hasPages())
            <div class="rm-pagination">
                {{ $rooms->links() }}
            </div>
        @endif

    @else

        <div class="rm-empty">

            <div class="rm-empty-icon">
                <i data-lucide="bed-double"></i>
            </div>

            @if($search || $status || $roomTypeId)

                <h3>No Matching Rooms</h3>

                <p>
                    Try changing your search or filter options.
                </p>

                <a href="{{ route('admin.rooms.index') }}"
                   class="rm-secondary-btn">
                    Clear Filters
                </a>

            @else

                <h3>No Rooms Yet</h3>

                <p>
                    Add your first room unit to start managing
                    your property inventory.
                </p>

                <a href="{{ route('admin.rooms.create') }}"
                   class="rm-primary-btn">

                    <i data-lucide="plus"></i>
                    Add First Room

                </a>

            @endif

        </div>

    @endif

</div>

@endsection
