@extends('layouts.admin')

@section('title', 'Rooms')

@push('styles')
<style>
    .page-header {
        background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
        border-radius: 1rem; padding: 1.75rem 2rem; margin-bottom: 1.75rem;
        color: white; display: flex; justify-content: space-between; align-items: center;
    }
    .page-header h1 { font-size: 1.6rem; font-weight: 700; margin: 0 0 0.25rem; }
    .page-header p  { margin: 0; opacity: 0.65; font-size: 0.88rem; }
    .page-header .btn-add {
        background: rgba(255,255,255,0.15); border: 1px solid rgba(255,255,255,0.25);
        color: white; padding: 0.55rem 1.25rem; border-radius: 0.6rem;
        font-size: 0.88rem; font-weight: 500; text-decoration: none;
        transition: all 0.2s; white-space: nowrap;
    }
    .page-header .btn-add:hover { background: rgba(255,255,255,0.25); color: white; }

    .stat-card {
        background: white; border-radius: 0.6rem; border: none;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08); overflow: hidden;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .stat-card:hover { transform: translateY(-2px); box-shadow: 0 6px 14px rgba(0,0,0,0.12); }
    .stat-card-inner {
        padding: 1rem 1.25rem; display: flex; justify-content: space-between;
        align-items: center; color: white;
    }
    .stat-value { font-size: 1.6rem; font-weight: 700; margin: 0; line-height: 1; color: white; }
    .stat-label { font-size: 0.78rem; margin-top: 0.2rem; opacity: 0.9; font-weight: 500; }
    .stat-icon  { font-size: 2rem; opacity: 0.7; }

    .stat-blue   { background: linear-gradient(135deg, #667eea, #764ba2); }
    .stat-green  { background: linear-gradient(135deg, #0d9488, #22c55e); }
    .stat-red    { background: linear-gradient(135deg, #ef4444, #7c3aed); }
    .stat-amber  { background: linear-gradient(135deg, #f59e0b, #ef4444); }

    .filter-card {
        background: white; border-radius: 0.75rem; border: 1px solid #e9ecef;
        box-shadow: 0 1px 4px rgba(0,0,0,0.05); padding: 1.25rem 1.5rem;
        margin-bottom: 1.5rem;
    }
    .filter-card .form-control,
    .filter-card .form-select {
        border: 1px solid #e2e8f0; border-radius: 0.5rem; font-size: 0.875rem;
        padding: 0.5rem 0.85rem; color: #374151; background-color: #f9fafb; transition: all 0.2s;
    }
    .filter-card .form-control:focus,
    .filter-card .form-select:focus {
        background: white; border-color: #6366f1; box-shadow: 0 0 0 3px rgba(99,102,241,0.1); outline: none;
    }

    .main-card {
        background: white; border-radius: 0.75rem; border: 1px solid #e9ecef;
        box-shadow: 0 1px 4px rgba(0,0,0,0.05); overflow: hidden;
    }
    .main-card-header {
        padding: 1rem 1.5rem; border-bottom: 1px solid #f1f5f9;
        display: flex; align-items: center; justify-content: space-between;
        background: #fafbfc;
    }
    .main-card-header h5 { margin: 0; font-size: 0.95rem; font-weight: 600; color: #1e293b; }

    .rooms-table { font-size: 0.875rem; width: 100%; margin: 0; }
    .rooms-table thead th {
        background: #f8fafc; color: #64748b; font-weight: 600; font-size: 0.75rem;
        text-transform: uppercase; letter-spacing: 0.5px; padding: 0.85rem 1.25rem;
        border-bottom: 1px solid #e9ecef; border-top: none; white-space: nowrap;
    }
    .rooms-table tbody tr { border-bottom: 1px solid #f1f5f9; transition: background 0.15s; }
    .rooms-table tbody tr:hover { background: #f8fafc; }
    .rooms-table tbody tr:last-child { border-bottom: none; }
    .rooms-table tbody td { padding: 0.9rem 1.25rem; vertical-align: middle; color: #374151; }

    .room-number { font-weight: 700; color: #1e293b; font-size: 0.9rem; }

    .amenity-icon { font-size: 0.85rem; margin-right: 0.3rem; }

    .badge-available   { background: #dcfce7; color: #15803d; padding: 0.3rem 0.7rem; border-radius: 2rem; font-size: 0.74rem; font-weight: 600; }
    .badge-occupied    { background: #fee2e2; color: #dc2626; padding: 0.3rem 0.7rem; border-radius: 2rem; font-size: 0.74rem; font-weight: 600; }
    .badge-maintenance { background: #fef9c3; color: #a16207; padding: 0.3rem 0.7rem; border-radius: 2rem; font-size: 0.74rem; font-weight: 600; }

    .btn-action {
        width: 32px; height: 32px; border-radius: 0.45rem; border: 1px solid #e2e8f0;
        background: white; display: inline-flex; align-items: center; justify-content: center;
        font-size: 0.75rem; transition: all 0.15s; cursor: pointer; text-decoration: none;
    }
    .btn-action.edit   { color: #f59e0b; }
    .btn-action.delete { color: #ef4444; }
    .btn-action.edit:hover   { background: #fef3c7; border-color: #fcd34d; color: #d97706; }
    .btn-action.delete:hover { background: #fee2e2; border-color: #fca5a5; color: #dc2626; }

    .total-badge { background: #e0e7ff; color: #4f46e5; font-size: 0.75rem; font-weight: 600; padding: 0.2rem 0.6rem; border-radius: 2rem; }

    .pagination-wrapper { padding: 1rem 1.5rem; border-top: 1px solid #f1f5f9; background: #fafbfc; }
    .pagination-wrapper .pagination { margin: 0; font-size: 0.85rem; }

    .sp-empty { text-align: center; padding: 4rem 2rem; color: #94a3b8; }
    .sp-empty i { font-size: 3rem; opacity: 0.3; display: block; margin-bottom: 1rem; }
    .sp-empty p { font-size: 0.9rem; margin-bottom: 1.25rem; }
</style>
@endpush

@section('content')

<div class="page-header">
    <div>
        <h1><i class="fas fa-door-open me-2"></i>Rooms</h1>
        <p>Manage all hostel rooms</p>
    </div>
    <a href="{{ route('admin.rooms.create') }}" class="btn-add">
        <i class="fas fa-plus me-1"></i> Add Room
    </a>
</div>

{{-- Stat Cards — inline flex prevents stacking without Bootstrap grid --}}
<div style="display:flex; gap:1rem; flex-wrap:wrap; margin-bottom:1.5rem;">
    <div style="flex:1; min-width:180px;">
        <div class="stat-card">
            <div class="stat-card-inner stat-blue">
                <div>
                    <p class="stat-value">{{ $rooms->total() }}</p>
                    <p class="stat-label">Total Rooms</p>
                </div>
                <i class="fas fa-door-open stat-icon"></i>
            </div>
        </div>
    </div>
    <div style="flex:1; min-width:180px;">
        <div class="stat-card">
            <div class="stat-card-inner stat-green">
                <div>
                    <p class="stat-value">{{ $summaryCounts['available'] }}</p>
                    <p class="stat-label">Available</p>
                </div>
                <i class="fas fa-check-circle stat-icon"></i>
            </div>
        </div>
    </div>
    <div style="flex:1; min-width:180px;">
        <div class="stat-card">
            <div class="stat-card-inner stat-red">
                <div>
                    <p class="stat-value">{{ $summaryCounts['occupied'] }}</p>
                    <p class="stat-label">Occupied</p>
                </div>
                <i class="fas fa-users stat-icon"></i>
            </div>
        </div>
    </div>
    <div style="flex:1; min-width:180px;">
        <div class="stat-card">
            <div class="stat-card-inner stat-amber">
                <div>
                    <p class="stat-value">{{ $summaryCounts['maintenance'] }}</p>
                    <p class="stat-label">Maintenance</p>
                </div>
                <i class="fas fa-tools stat-icon"></i>
            </div>
        </div>
    </div>
</div>

{{-- Filter bar — inline flex instead of col-md-* --}}
<div class="filter-card">
    <form method="GET" action="{{ route('admin.rooms.index') }}">
        <div style="display:flex; align-items:center; gap:0.5rem; flex-wrap:wrap;">
            <input type="text" name="search" class="form-control"
                   placeholder="Room number..."
                   value="{{ request('search') }}"
                   style="flex:1; min-width:150px;">

            <select name="block" class="form-select" style="width:140px; flex-shrink:0;">
                <option value="">All Blocks</option>
                @foreach($blocks as $block)
                    <option value="{{ $block->id }}" {{ request('block') == $block->id ? 'selected' : '' }}>
                        {{ $block->name }}
                    </option>
                @endforeach
            </select>

            <select name="status" class="form-select" style="width:140px; flex-shrink:0;">
                <option value="">All Status</option>
                @foreach(['available','occupied','maintenance'] as $s)
                    <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>
                        {{ ucfirst($s) }}
                    </option>
                @endforeach
            </select>

            <select name="type" class="form-select" style="width:130px; flex-shrink:0;">
                <option value="">All Types</option>
                @foreach(['single','double','triple'] as $t)
                    <option value="{{ $t }}" {{ request('type') === $t ? 'selected' : '' }}>
                        {{ ucfirst($t) }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="btn btn-primary" style="flex-shrink:0;">
                <i class="fas fa-search me-1"></i> Filter
            </button>

            <a href="{{ route('admin.rooms.index') }}" class="btn btn-outline-secondary" style="flex-shrink:0;">
                <i class="fas fa-times me-1"></i> Clear
            </a>

            <a href="{{ route('admin.rooms.available') }}" class="btn btn-outline-success" style="flex-shrink:0;">
                <i class="fas fa-check me-1"></i> Available
            </a>
        </div>
    </form>
</div>

<div class="main-card">
    <div class="main-card-header">
        <h5>All Rooms <span class="total-badge ms-2">{{ $rooms->total() }}</span></h5>
    </div>

    @if($rooms->count() > 0)
    <div class="table-responsive">
        <table class="table rooms-table">
            <thead>
                <tr>
                    <th>Room No.</th>
                    <th>Block</th>
                    <th>Type</th>
                    <th>Floor</th>
                    <th>Capacity</th>
                    <th>Occupied</th>
                    <th>Rent/Mo</th>
                    <th>Amenities</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rooms as $room)
                @php
                    $pct = $room->capacity > 0 ? ($room->occupied / $room->capacity) * 100 : 0;
                    $progressColor = $pct >= 100 ? '#ef4444' : ($pct > 50 ? '#f59e0b' : '#22c55e');
                @endphp
                <tr>
                    <td><span class="room-number">{{ $room->room_number }}</span></td>
                    <td style="color:#64748b;">{{ $room->block->name }}</td>
                    <td>{{ ucfirst($room->type) }}</td>
                    <td style="color:#64748b;">{{ $room->floor == 0 ? 'Ground' : 'Floor '.$room->floor }}</td>
                    <td>{{ $room->capacity }}</td>
                    <td>
                        <div style="width:60px; height:5px; background:#e2e8f0; border-radius:2rem; margin-bottom:3px;">
                            <div style="width:{{ $pct }}%; height:100%; background:{{ $progressColor }}; border-radius:2rem;"></div>
                        </div>
                        <small style="color:#64748b;">{{ $room->occupied }}/{{ $room->capacity }}</small>
                    </td>
                    <td style="font-weight:600;">${{ number_format($room->rent_per_month, 2) }}</td>
                    <td>
                        @if($room->has_ac)<i class="fas fa-snowflake amenity-icon" style="color:#0ea5e9;" title="AC"></i>@endif
                        @if($room->has_wifi)<i class="fas fa-wifi amenity-icon" style="color:#6366f1;" title="WiFi"></i>@endif
                        @if($room->has_attached_bathroom)<i class="fas fa-bath amenity-icon" style="color:#64748b;" title="Bathroom"></i>@endif
                        @if(!$room->has_ac && !$room->has_wifi && !$room->has_attached_bathroom)
                            <span style="color:#cbd5e1;">—</span>
                        @endif
                    </td>
                    <td>
                        <span class="badge-{{ $room->status->value ?? strtolower($room->status->getLabel()) }}">
                            {{ $room->status->getLabel() }}
                        </span>
                    </td>
                    <td>
                        <div style="display:flex; gap:0.35rem;">
                            <a href="{{ route('admin.rooms.edit', $room) }}" class="btn-action edit" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <button type="button" class="btn-action delete"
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
    <div class="pagination-wrapper">
        {{ $rooms->withQueryString()->links() }}
    </div>
    @else
    <div class="sp-empty">
        <i class="fas fa-door-open"></i>
        <p>No rooms found.</p>
        <a href="{{ route('admin.rooms.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus me-1"></i> Add First Room
        </a>
    </div>
    @endif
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