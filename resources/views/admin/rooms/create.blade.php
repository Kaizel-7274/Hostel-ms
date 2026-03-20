@extends('layouts.admin')

@section('title', 'Add Room')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="mb-0"><i class="fas fa-plus text-primary"></i> Add Room</h1>
        <p class="text-muted mb-0">Create a new room in the hostel</p>
    </div>
    <a href="{{ route('admin.rooms.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left"></i> Back to Rooms
    </a>
</div>

<form method="POST" action="{{ route('admin.rooms.store') }}">
    @csrf

    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-door-open"></i> Room Details</h5>
                </div>
                <div class="card-body">

                    <div class="mb-3">
                        <label class="form-label">Block <span class="text-danger">*</span></label>
                        <select name="block_id"
                                class="form-select @error('block_id') is-invalid @enderror" required>
                            <option value="">Select Block</option>
                            @foreach($blocks as $block)
                                <option value="{{ $block->id }}"
                                    {{ old('block_id') == $block->id ? 'selected' : '' }}>
                                    {{ $block->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('block_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Room Number <span class="text-danger">*</span></label>
                        <input type="text" name="room_number"
                               class="form-control @error('room_number') is-invalid @enderror"
                               value="{{ old('room_number') }}" placeholder="e.g. A101" required>
                        @error('room_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Floor <span class="text-danger">*</span></label>
                        <select name="floor"
                                class="form-select @error('floor') is-invalid @enderror" required>
                            <option value="">Select Floor</option>
                            @for($i = 0; $i <= 10; $i++)
                                <option value="{{ $i }}" {{ old('floor') == $i ? 'selected' : '' }}>
                                    {{ $i == 0 ? 'Ground Floor' : "Floor $i" }}
                                </option>
                            @endfor
                        </select>
                        @error('floor')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Room Type <span class="text-danger">*</span></label>
                        <select name="type"
                                class="form-select @error('type') is-invalid @enderror" required>
                            <option value="">Select Type</option>
                            @foreach(['single','double','triple'] as $t)
                                <option value="{{ $t }}" {{ old('type') == $t ? 'selected' : '' }}>
                                    {{ ucfirst($t) }}
                                </option>
                            @endforeach
                        </select>
                        @error('type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Capacity <span class="text-danger">*</span></label>
                        <input type="number" name="capacity" min="1" max="6"
                               class="form-control @error('capacity') is-invalid @enderror"
                               value="{{ old('capacity', 1) }}" required>
                        @error('capacity')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Monthly Rent ($) <span class="text-danger">*</span></label>
                        <input type="number" name="rent_per_month" step="0.01" min="0"
                               class="form-control @error('rent_per_month') is-invalid @enderror"
                               value="{{ old('rent_per_month') }}" required>
                        @error('rent_per_month')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="available"   {{ old('status','available') == 'available'   ? 'selected' : '' }}>Available</option>
                            <option value="maintenance" {{ old('status') == 'maintenance' ? 'selected' : '' }}>Under Maintenance</option>
                        </select>
                    </div>

                </div>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-star"></i> Amenities</h5>
                </div>
                <div class="card-body">
                    @php
                        $amenities = [
                            'has_ac'                => ['icon' => 'fa-snowflake text-info',    'label' => 'Air Conditioning'],
                            'has_wifi'              => ['icon' => 'fa-wifi text-primary',       'label' => 'WiFi'],
                            'has_attached_bathroom' => ['icon' => 'fa-bath text-secondary',     'label' => 'Attached Bathroom'],
                            'has_wardrobe'          => ['icon' => 'fa-tshirt text-success',     'label' => 'Wardrobe'],
                            'has_study_table'       => ['icon' => 'fa-book text-warning',       'label' => 'Study Table'],
                        ];
                    @endphp
                    @foreach($amenities as $field => $meta)
                    <div class="form-check mb-2">
                        <input type="checkbox" name="{{ $field }}" id="{{ $field }}"
                               class="form-check-input" value="1"
                               {{ old($field) ? 'checked' : '' }}>
                        <label class="form-check-label" for="{{ $field }}">
                            <i class="fas {{ $meta['icon'] }}"></i> {{ $meta['label'] }}
                        </label>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-sticky-note"></i> Additional Notes</h5>
                </div>
                <div class="card-body">
                    <textarea name="description" rows="5" class="form-control"
                              placeholder="Any additional notes about this room...">{{ old('description') }}</textarea>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex gap-2 justify-content-end">
        <a href="{{ route('admin.rooms.index') }}" class="btn btn-secondary">Cancel</a>
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-save"></i> Save Room
        </button>
    </div>

</form>
@endsection