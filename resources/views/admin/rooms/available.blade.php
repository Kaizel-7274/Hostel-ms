@extends('layouts.admin')

@section('title', 'Available Rooms')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="mb-0"><i class="fas fa-door-open text-success"></i> Available Rooms</h1>
        <p class="text-muted mb-0">Rooms ready for booking</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.bookings.create') }}" class="btn btn-primary">
            <i class="fas fa-calendar-plus"></i> New Booking
        </a>
        <a href="{{ route('admin.rooms.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-list"></i> All Rooms
        </a>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.rooms.available') }}">
            <div class="row g-2">
                <div class="col-md-3">
                    <select name="block" class="form-select">
                        <option value="">All Blocks</option>
                        @foreach($blocks as $block)
                            <option value="{{ $block->id }}" {{ request('block') == $block->id ? 'selected' : '' }}>
                                {{ $block->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="type" class="form-select">
                        <option value="">All Types</option>
                        @foreach(['single','double','triple'] as $t)
                            <option value="{{ $t }}" {{ request('type') === $t ? 'selected' : '' }}>{{ ucfirst($t) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <input type="number" name="max_rent" class="form-control"
                           placeholder="Max rent $" value="{{ request('max_rent') }}">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-outline-primary w-100">
                        <i class="fas fa-filter"></i> Filter
                    </button>
                </div>
                <div class="col-md-2">
                    <a href="{{ route('admin.rooms.available') }}" class="btn btn-outline-secondary w-100">
                        <i class="fas fa-times"></i> Clear
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

@if($rooms->count() > 0)
<div class="row">
    @foreach($rooms as $room)
    <div class="col-md-4 mb-4">
        <div class="card h-100 border-success">
            <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                <h6 class="mb-0"><i class="fas fa-door-open"></i> Room {{ $room->room_number }}</h6>
                <span class="badge bg-light text-success">Available</span>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-6">
                        <small class="text-muted">Block</small>
                        <p class="mb-0 fw-semibold">{{ $room->block->name }}</p>
                    </div>
                    <div class="col-6">
                        <small class="text-muted">Floor</small>
                        <p class="mb-0 fw-semibold">
                            {{ $room->floor == 0 ? 'Ground' : "Floor $room->floor" }}
                        </p>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-6">
                        <small class="text-muted">Type</small>
                        <p class="mb-0 fw-semibold">{{ ucfirst($room->type) }}</p>
                    </div>
                    <div class="col-6">
                        <small class="text-muted">Capacity</small>
                        <p class="mb-0 fw-semibold">{{ $room->capacity }} person(s)</p>
                    </div>
                </div>
                <div class="mb-3">
                    <small class="text-muted">Monthly Rent</small>
                    <p class="mb-0 fw-bold fs-5 text-success">${{ number_format($room->rent_per_month, 2) }}</p>
                </div>
                <div class="d-flex gap-2 flex-wrap">
                    @if($room->has_ac)
                        <span class="badge bg-info"><i class="fas fa-snowflake"></i> AC</span>
                    @endif
                    @if($room->has_wifi)
                        <span class="badge bg-primary"><i class="fas fa-wifi"></i> WiFi</span>
                    @endif
                    @if($room->has_attached_bathroom)
                        <span class="badge bg-secondary"><i class="fas fa-bath"></i> Bathroom</span>
                    @endif
                    @if($room->has_wardrobe)
                        <span class="badge bg-success"><i class="fas fa-tshirt"></i> Wardrobe</span>
                    @endif
                    @if($room->has_study_table)
                        <span class="badge bg-warning text-dark"><i class="fas fa-book"></i> Study Table</span>
                    @endif
                </div>
            </div>
            <div class="card-footer d-flex gap-2">
                <a href="{{ route('admin.bookings.create', ['room_id' => $room->id]) }}"
                   class="btn btn-success btn-sm flex-fill">
                    <i class="fas fa-calendar-plus"></i> Book Now
                </a>
                <a href="{{ route('admin.rooms.edit', $room) }}"
                   class="btn btn-outline-warning btn-sm">
                    <i class="fas fa-edit"></i>
                </a>
            </div>
        </div>
    </div>
    @endforeach
</div>
<div>{{ $rooms->withQueryString()->links() }}</div>
@else
<div class="text-center py-5">
    <i class="fas fa-door-closed fa-3x text-muted mb-3"></i>
    <h5 class="text-muted">No rooms available at the moment</h5>
    <p class="text-muted">All rooms are currently occupied or under maintenance.</p>
    <a href="{{ route('admin.rooms.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Add New Room
    </a>
</div>
@endif
@endsection