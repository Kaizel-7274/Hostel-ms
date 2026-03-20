@extends('layouts.admin')
@section('title', 'Rooms')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="mb-0"><i class="fas fa-door-open text-primary"></i> Rooms</h1>
        <p class="text-muted mb-0">Manage all hostel rooms</p>
    </div>
    <a href="{{ route('admin.rooms.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Add Room
    </a>
</div>

{{-- Summary Cards --}}
{{-- FIX #35 — original used $rooms->getCollection()->where() which only counts
     the current page. These counts now come from $summaryCounts passed by the
     controller, which queries the full table regardless of pagination. --}}
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body text-center">
                <h4>{{ $rooms->total() }}</h4>
                <p class="mb-0">Total Rooms</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body text-center">
                <h4>{{ $summaryCounts['available'] }}</h4>
                <p class="mb-0">Available</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-danger text-white">
            <div class="card-body text-center">
                <h4>{{ $summaryCounts['occupied'] }}</h4>
                <p class="mb-0">Occupied</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body text-center">
                <h4>{{ $summaryCounts['maintenance'] }}</h4>
                <p class="mb-0">Maintenance</p>
            </div>
        </div>
    </div>
</div>

{{-- Filters --}}
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.rooms.index') }}">
            <div class="row g-2">
                <div class="col-md-3">
                    <input type="text" name="search" class="form-control"
                           placeholder="Room number..." value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <select name="block" class="form-select">
                        <option value="">All Blocks</option>
                        @foreach($blocks as $block)
                            <option value="{{ $block->id }}"
                                {{ request('block') == $block->id ? 'selected' : '' }}>
                                {{ $block->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="status" class="form-select">
                        <option value="">All Status</option>
                        @foreach(['available','occupied','maintenance'] as $s)
                            <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>
                                {{ ucfirst($s) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="type" class="form-select">
                        <option value="">All Types</option>
                        @foreach(['single','double','triple'] as $t)
                            <option value="{{ $t }}" {{ request('type') === $t ? 'selected' : '' }}>
                                {{ ucfirst($t) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-1">
                    <button type="submit" class="btn btn-outline-primary w-100">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
                <div class="col-md-1">
                    <a href="{{ route('admin.rooms.index') }}" class="btn btn-outline-secondary w-100">
                        <i class="fas fa-times"></i>
                    </a>
                </div>
                <div class="col-md-1">
                    <a href="{{ route('admin.rooms.available') }}" class="btn btn-success w-100" title="Available rooms">
                        <i class="fas fa-check"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Table --}}
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">All Rooms
            <span class="badge bg-secondary ms-2">{{ $rooms->total() }}</span>
        </h5>
    </div>
    <div class="card-body p-0">
        @if($rooms->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Room No.</th><th>Block</th><th>Type</th><th>Floor</th>
                        <th>Capacity</th><th>Occupied</th><th>Rent/Month</th>
                        <th>Amenities</th><th>Status</th><th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($rooms as $room)
                    <tr>
                        <td><strong>{{ $room->room_number }}</strong></td>
                        <td>{{ $room->block->name }}</td>
                        <td>{{ ucfirst($room->type) }}</td>
                        <td>Floor {{ $room->floor }}</td>
                        <td>{{ $room->capacity }}</td>
                        <td>
                            @php 
                                $pct = $room->capacity > 0 ? ($room->occupied / $room->capacity) * 100 : 0;
                                $bgColor = $pct >= 100 ? '#dc3545' : ($pct > 50 ? '#ffc107' : '#28a745');
                                $progressStyle = "width:{$pct}%;background-color:{$bgColor}";
                            @endphp
                            <div class="progress" style="height:6px;width:60px;">
                                <div class="progress-bar" style="{{ $progressStyle }}"></div>
                            </div>
                            <small>{{ $room->occupied }}/{{ $room->capacity }}</small>
                        </td>
                        <td>${{ number_format($room->rent_per_month, 2) }}</td>
                        <td>
                            @if($room->has_ac)<i class="fas fa-snowflake text-info" title="AC"></i>@endif
                            @if($room->has_wifi)<i class="fas fa-wifi text-primary ms-1" title="WiFi"></i>@endif
                            @if($room->has_attached_bathroom)<i class="fas fa-bath text-secondary ms-1" title="Bathroom"></i>@endif
                        </td>
                        <td>
                            {{-- FIX #11 — enum getColor()/getLabel() --}}
                            <span class="badge bg-{{ $room->status->getColor() }}">
                                {{ $room->status->getLabel() }}
                            </span>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('admin.rooms.edit', $room) }}"
                                   class="btn btn-outline-warning" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button type="button" class="btn btn-outline-danger"
                                        onclick="confirmDelete('{{ $room->id }}','{{ $room->room_number }}')"
                                        title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                            <form id="delete-room-{{ $room->id }}"
                                  action="{{ route('admin.rooms.destroy', $room) }}"
                                  method="POST" class="d-none">
                                @csrf @method('DELETE')
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-3 py-2">{{ $rooms->withQueryString()->links() }}</div>
        @else
        <div class="text-center py-5">
            <i class="fas fa-door-open fa-3x text-muted mb-3"></i>
            <p class="text-muted">No rooms found.</p>
            <a href="{{ route('admin.rooms.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add First Room
            </a>
        </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
function confirmDelete(id, number) {
    if (confirm('Delete Room ' + number + '? This cannot be undone.')) {
        document.getElementById('delete-room-' + id).submit();
    }
}
</script>
@endpush
@endsection