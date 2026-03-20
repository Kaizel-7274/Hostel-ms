@extends('layouts.student')

@section('title', 'My Bookings')

@push('styles')
<style>
    :root {
        --s-accent:#0d9488; --s-accent-light:#ccfbf1; --s-accent-dark:#0f766e;
        --s-text:#1e293b; --s-muted:#64748b; --s-border:#e2e8f0;
        --s-bg:#f8fafc; --s-radius:0.75rem; --s-shadow:0 1px 4px rgba(0,0,0,0.06);
    }
    .sp-header {
        background: linear-gradient(135deg,#0f2027 0%,#203a43 50%,#2c5364 100%);
        border-radius:var(--s-radius); padding:1.5rem 2rem; margin-bottom:1.75rem;
        color:white; display:flex; justify-content:space-between; align-items:center;
    }
    .sp-header h1 { font-size:1.5rem; font-weight:700; margin:0 0 0.2rem; }
    .sp-header p  { margin:0; opacity:0.6; font-size:0.85rem; }

    .sp-card { background:white; border-radius:var(--s-radius); border:1px solid var(--s-border); box-shadow:var(--s-shadow); overflow:hidden; margin-bottom:1.5rem; }
    .sp-card-header { padding:1rem 1.5rem; background:var(--s-bg); border-bottom:1px solid var(--s-border); display:flex; justify-content:space-between; align-items:center; }
    .sp-card-header h5 { margin:0; font-weight:600; color:var(--s-text); font-size:0.95rem; }
    .sp-card-body { padding:1.5rem; }

    .sp-badge { padding:0.28rem 0.65rem; border-radius:2rem; font-size:0.74rem; font-weight:600; display:inline-block; }
    .sp-badge-success  { background:#dcfce7; color:#15803d; }
    .sp-badge-warning  { background:#fef9c3; color:#a16207; }
    .sp-badge-danger   { background:#fee2e2; color:#dc2626; }
    .sp-badge-info     { background:#e0f2fe; color:#0369a1; }
    .sp-badge-muted    { background:#f1f5f9; color:#64748b; }
    .sp-badge-primary  { background:#eff6ff; color:#1d4ed8; }

    .sp-table { font-size:0.875rem; width:100%; margin:0; }
    .sp-table thead th { background:var(--s-bg); color:var(--s-muted); font-weight:600; font-size:0.75rem; text-transform:uppercase; letter-spacing:0.5px; padding:0.8rem 1.25rem; border-bottom:1px solid var(--s-border); border-top:none; white-space:nowrap; }
    .sp-table tbody tr { border-bottom:1px solid #f1f5f9; transition:background 0.15s; }
    .sp-table tbody tr:hover { background:var(--s-bg); }
    .sp-table tbody tr:last-child { border-bottom:none; }
    .sp-table tbody td { padding:0.85rem 1.25rem; vertical-align:middle; color:var(--s-text); }
    .sp-table tbody tr.active-row { background:#f0fdf4; }

    .active-room-card {
        background: linear-gradient(135deg,#f0fdf4,#dcfce7);
        border:1px solid #bbf7d0; border-radius:var(--s-radius); padding:1.5rem;
        margin-bottom:1.5rem;
    }
    .room-number { font-size:2.5rem; font-weight:800; color:#15803d; line-height:1; }
    .room-sub { font-size:0.85rem; color:#166534; font-weight:500; }
    .room-divider { width:1px; background:#bbf7d0; align-self:stretch; }

    .info-col label { font-size:0.72rem; font-weight:600; color:#166534; text-transform:uppercase; letter-spacing:0.4px; display:block; margin-bottom:0.15rem; }
    .info-col span  { font-size:0.9rem; color:#15803d; font-weight:600; }

    .amenity-chip { background:white; border:1px solid #bbf7d0; border-radius:0.4rem; padding:0.25rem 0.6rem; font-size:0.75rem; color:#166534; display:inline-flex; align-items:center; gap:0.3rem; }
    .amenity-chip i { color:var(--s-accent); }

    .count-badge { background:#e0e7ff; color:#4f46e5; font-size:0.75rem; font-weight:600; padding:0.2rem 0.6rem; border-radius:2rem; }

    .sp-empty { text-align:center; padding:4rem 2rem; color:var(--s-muted); }
    .sp-empty i { font-size:2.8rem; opacity:0.3; display:block; margin-bottom:1rem; }
    .sp-empty p { font-size:0.9rem; margin-bottom:1.25rem; }
</style>
@endpush

@section('content')

<div class="sp-header">
    <div>
        <h1><i class="fas fa-calendar-check me-2"></i>My Bookings</h1>
        <p>Your room booking history</p>
    </div>
</div>

@php $activeBooking = $bookings->firstWhere('status','active') ?? $bookings->firstWhere('status','confirmed'); @endphp

@if($activeBooking)
<div class="active-room-card">
    <div style="display:flex; gap:1.5rem; align-items:center; flex-wrap:wrap;">
        <div>
            <div style="font-size:0.72rem; font-weight:600; color:#166534; text-transform:uppercase; letter-spacing:0.4px; margin-bottom:0.25rem;">Current Room</div>
            <div class="room-number">{{ $activeBooking->room->room_number }}</div>
            <div class="room-sub">{{ $activeBooking->room->block->name }}</div>
        </div>
        <div class="room-divider"></div>
        <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(110px,1fr)); gap:1rem; flex:1;">
            <div class="info-col">
                <label>Type</label>
                <span>{{ ucfirst($activeBooking->room->type) }}</span>
            </div>
            <div class="info-col">
                <label>Floor</label>
                <span>{{ $activeBooking->room->floor == 0 ? 'Ground' : 'Floor '.$activeBooking->room->floor }}</span>
            </div>
            <div class="info-col">
                <label>Check-in</label>
                <span>{{ $activeBooking->check_in_date->format('M d, Y') }}</span>
            </div>
            <div class="info-col">
                <label>Monthly Rent</label>
                <span>${{ number_format($activeBooking->room->rent_per_month, 2) }}</span>
            </div>
            <div class="info-col">
                <label>Occupancy</label>
                <span>{{ $activeBooking->room->occupied }}/{{ $activeBooking->room->capacity }}</span>
            </div>
        </div>
        <div style="display:flex; flex-wrap:wrap; gap:0.4rem;">
            @if($activeBooking->room->has_ac)
                <span class="amenity-chip"><i class="fas fa-snowflake"></i> AC</span>
            @endif
            @if($activeBooking->room->has_wifi)
                <span class="amenity-chip"><i class="fas fa-wifi"></i> WiFi</span>
            @endif
            @if($activeBooking->room->has_attached_bathroom)
                <span class="amenity-chip"><i class="fas fa-bath"></i> Bathroom</span>
            @endif
            @if($activeBooking->room->has_wardrobe)
                <span class="amenity-chip"><i class="fas fa-tshirt"></i> Wardrobe</span>
            @endif
        </div>
    </div>
</div>
@endif

<div class="sp-card">
    <div class="sp-card-header">
        <h5>Booking History <span class="count-badge ms-2">{{ $bookings->count() }}</span></h5>
    </div>
    @if($bookings->count() > 0)
        <div class="table-responsive">
            <table class="table sp-table">
                <thead>
                    <tr>
                        <th>Booking #</th>
                        <th>Room</th>
                        <th>Block</th>
                        <th>Type</th>
                        <th>Check-in</th>
                        <th>Check-out</th>
                        <th>Rent/Mo</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bookings as $booking)
                    @php
                        $badge = match($booking->status) {
                            'active'    => 'sp-badge-success',
                            'confirmed' => 'sp-badge-primary',
                            'pending'   => 'sp-badge-warning',
                            'cancelled' => 'sp-badge-danger',
                            'completed' => 'sp-badge-muted',
                            default     => 'sp-badge-muted'
                        };
                        $isActive = in_array($booking->status, ['active','confirmed']);
                    @endphp
                    <tr class="{{ $isActive ? 'active-row' : '' }}">
                        <td><code style="background:#f1f5f9; padding:0.15rem 0.4rem; border-radius:0.3rem; font-size:0.78rem;">#{{ $booking->id }}</code></td>
                        <td><strong>{{ $booking->room->room_number }}</strong></td>
                        <td style="color:var(--s-muted);">{{ $booking->room->block->name }}</td>
                        <td>{{ ucfirst($booking->room->type) }}</td>
                        <td style="color:var(--s-muted); font-size:0.82rem;">{{ $booking->check_in_date->format('M d, Y') }}</td>
                        <td style="color:var(--s-muted); font-size:0.82rem;">{{ $booking->check_out_date ? $booking->check_out_date->format('M d, Y') : 'Ongoing' }}</td>
                        <td style="font-weight:600;">${{ number_format($booking->room->rent_per_month, 2) }}</td>
                        <td><span class="sp-badge {{ $badge }}">{{ ucfirst($booking->status) }}</span></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="sp-empty">
            <i class="fas fa-calendar-times"></i>
            <p>No bookings yet. Contact admin for assistance.</p>
        </div>
    @endif
</div>
@endsection