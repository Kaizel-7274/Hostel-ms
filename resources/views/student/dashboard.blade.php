@extends('layouts.student')

@section('title', 'Dashboard')

@push('styles')
<style>
    :root {
        --s-accent: #0d9488; --s-accent-light: #ccfbf1; --s-accent-dark: #0f766e;
        --s-text: #1e293b; --s-muted: #64748b; --s-border: #e2e8f0;
        --s-bg: #f8fafc; --s-white: #ffffff; --s-radius: 0.75rem;
        --s-shadow: 0 1px 4px rgba(0,0,0,0.06);
    }

    .sp-header {
        background: linear-gradient(135deg, #0f2027 0%, #203a43 50%, #2c5364 100%);
        border-radius: var(--s-radius); padding: 1.5rem 2rem; margin-bottom: 1.75rem;
        color: white; display: flex; justify-content: space-between; align-items: center;
    }
    .sp-header h1 { font-size: 1.5rem; font-weight: 700; margin: 0 0 0.2rem; }
    .sp-header p  { margin: 0; opacity: 0.6; font-size: 0.85rem; }

    .sp-stat-card {
        background: var(--s-white); border-radius: var(--s-radius);
        border: 1px solid var(--s-border); box-shadow: var(--s-shadow);
        overflow: hidden; transition: transform 0.2s, box-shadow 0.2s;
    }
    .sp-stat-card:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
    .sp-stat-inner {
        padding: 1.1rem 1.25rem; display: flex;
        justify-content: space-between; align-items: center; color: white;
    }
    .sp-stat-value { font-size: 1.7rem; font-weight: 700; line-height: 1; margin: 0; }
    .sp-stat-label { font-size: 0.78rem; margin-top: 0.2rem; font-weight: 500; opacity: 0.85; }
    .sp-stat-icon  { font-size: 1.8rem; opacity: 0.6; }

    .stat-teal    { background: linear-gradient(135deg, #0d9488, #0891b2); }
    .stat-amber   { background: linear-gradient(135deg, #f59e0b, #ef4444); }
    .stat-blue    { background: linear-gradient(135deg, #3b82f6, #6366f1); }
    .stat-slate   { background: linear-gradient(135deg, #475569, #334155); }

    .sp-card {
        background: var(--s-white); border-radius: var(--s-radius);
        border: 1px solid var(--s-border); box-shadow: var(--s-shadow);
        overflow: hidden; margin-bottom: 1.5rem;
    }
    .sp-card-header {
        padding: 1rem 1.5rem; background: var(--s-bg);
        border-bottom: 1px solid var(--s-border);
        display: flex; justify-content: space-between; align-items: center;
    }
    .sp-card-header h5 { margin: 0; font-weight: 600; color: var(--s-text); font-size: 0.95rem; }
    .sp-card-body { padding: 1.5rem; }

    .sp-badge {
        padding: 0.28rem 0.65rem; border-radius: 2rem;
        font-size: 0.74rem; font-weight: 600; display: inline-block;
    }
    .sp-badge-success { background: #dcfce7; color: #15803d; }
    .sp-badge-warning { background: #fef9c3; color: #a16207; }
    .sp-badge-info    { background: #e0f2fe; color: #0369a1; }
    .sp-badge-muted   { background: #f1f5f9; color: #64748b; }

    .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem; }
    .info-item label { font-size: 0.72rem; font-weight: 600; color: var(--s-muted); text-transform: uppercase; letter-spacing: 0.4px; display: block; margin-bottom: 0.15rem; }
    .info-item span  { font-size: 0.875rem; color: var(--s-text); font-weight: 500; }

    .room-highlight {
        background: linear-gradient(135deg, #f0fdf4, #dcfce7);
        border: 1px solid #bbf7d0; border-radius: 0.6rem; padding: 1.25rem;
    }
    .room-number { font-size: 2rem; font-weight: 800; color: #15803d; line-height: 1; }
    .room-block  { font-size: 0.82rem; color: #166534; font-weight: 500; }

    .amenity-chip {
        background: white; border: 1px solid var(--s-border);
        border-radius: 0.4rem; padding: 0.25rem 0.6rem;
        font-size: 0.75rem; color: var(--s-muted); display: inline-flex;
        align-items: center; gap: 0.3rem;
    }
    .amenity-chip i { color: var(--s-accent); }

    .activity-item { display: flex; gap: 0.85rem; padding: 0.75rem 0; border-bottom: 1px solid #f1f5f9; }
    .activity-item:last-child { border-bottom: none; padding-bottom: 0; }
    .activity-icon {
        width: 34px; height: 34px; border-radius: 50%; display: flex;
        align-items: center; justify-content: center; font-size: 0.8rem; flex-shrink: 0;
    }
    .activity-icon.payment    { background: #dcfce7; color: #15803d; }
    .activity-icon.maintenance{ background: #e0f2fe; color: #0369a1; }
    .activity-title  { font-size: 0.85rem; font-weight: 600; color: var(--s-text); margin-bottom: 0.15rem; }
    .activity-meta   { font-size: 0.78rem; color: var(--s-muted); }

    .quick-action {
        display: flex; flex-direction: column; align-items: center; justify-content: center;
        padding: 1rem; border-radius: 0.6rem; border: 1px solid var(--s-border);
        background: white; text-decoration: none; color: var(--s-text);
        transition: all 0.2s; gap: 0.5rem; font-size: 0.82rem; font-weight: 500;
        min-height: 80px;
    }
    .quick-action i { font-size: 1.3rem; }
    .quick-action:hover { border-color: var(--s-accent); color: var(--s-accent); background: var(--s-accent-light); transform: translateY(-1px); }

    .sp-link { color: var(--s-accent); text-decoration: none; font-size: 0.82rem; font-weight: 500; }
    .sp-link:hover { color: var(--s-accent-dark); }
</style>
@endpush

@section('content')

<div class="sp-header">
    <div>
        <h1><i class="fas fa-tachometer-alt me-2"></i>Student Dashboard</h1>
        <p>Welcome back, {{ Auth::user()->name }}!</p>
    </div>
</div>

<div class="row mb-4 g-3">
    <div class="col-6 col-md-3">
        <div class="sp-stat-card">
            <div class="sp-stat-inner stat-teal">
                <div>
                    <p class="sp-stat-value">{{ Auth::user()->student->bookings()->whereIn('status', ['active','confirmed'])->count() }}</p>
                    <p class="sp-stat-label">Active Bookings</p>
                </div>
                <i class="fas fa-calendar-check sp-stat-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="sp-stat-card">
            <div class="sp-stat-inner stat-amber">
                <div>
                    <p class="sp-stat-value">{{ Auth::user()->student->payments()->where('status','pending')->count() }}</p>
                    <p class="sp-stat-label">Pending Payments</p>
                </div>
                <i class="fas fa-money-bill-wave sp-stat-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="sp-stat-card">
            <div class="sp-stat-inner stat-blue">
                <div>
                    <p class="sp-stat-value">{{ Auth::user()->student->maintenanceRequests()->where('status','pending')->count() }}</p>
                    <p class="sp-stat-label">Pending Requests</p>
                </div>
                <i class="fas fa-tools sp-stat-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="sp-stat-card">
            <div class="sp-stat-inner stat-slate">
                <div>
                    <p class="sp-stat-value">{{ Auth::user()->student->complaints()->where('status','pending')->count() }}</p>
                    <p class="sp-stat-label">Open Complaints</p>
                </div>
                <i class="fas fa-comment-dots sp-stat-icon"></i>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="sp-card">
            <div class="sp-card-header">
                <h5><i class="fas fa-user me-2" style="color:var(--s-accent)"></i>Your Profile</h5>
            </div>
            <div class="sp-card-body">
                <div class="info-grid">
                    <div class="info-item">
                        <label>Student ID</label>
                        <span>{{ Auth::user()->student->student_id }}</span>
                    </div>
                    <div class="info-item">
                        <label>Status</label>
                        <span class="sp-badge sp-badge-success">{{ ucfirst(Auth::user()->student->status) }}</span>
                    </div>
                    <div class="info-item">
                        <label>Course</label>
                        <span>{{ Auth::user()->student->course }}</span>
                    </div>
                    <div class="info-item">
                        <label>Year</label>
                        <span>{{ Auth::user()->student->year }}</span>
                    </div>
                    <div class="info-item" style="grid-column: 1/-1;">
                        <label>Email</label>
                        <span>{{ Auth::user()->email }}</span>
                    </div>
                    <div class="info-item" style="grid-column: 1/-1;">
                        <label>Phone</label>
                        <span>{{ Auth::user()->phone ?? 'Not provided' }}</span>
                    </div>
                </div>
            </div>
        </div>

        @php $activeBooking = Auth::user()->student->activeBooking; @endphp
        <div class="sp-card">
            <div class="sp-card-header">
                <h5><i class="fas fa-bed me-2" style="color:var(--s-accent)"></i>Current Room</h5>
                <a href="{{ route('student.bookings') }}" class="sp-link">View All</a>
            </div>
            <div class="sp-card-body">
                @if($activeBooking)
                    <div class="room-highlight mb-3">
                        <div class="room-number">{{ $activeBooking->room->room_number }}</div>
                        <div class="room-block">{{ $activeBooking->room->block->name }}</div>
                    </div>
                    <div class="info-grid mb-3">
                        <div class="info-item">
                            <label>Check-in</label>
                            <span>{{ $activeBooking->check_in_date->format('M d, Y') }}</span>
                        </div>
                        <div class="info-item">
                            <label>Monthly Rent</label>
                            <span style="color:var(--s-accent); font-weight:700;">${{ number_format($activeBooking->room->rent_per_month, 2) }}</span>
                        </div>
                        <div class="info-item">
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
                    </div>
                @else
                    <div class="sp-empty" style="padding:2rem 1rem;">
                        <i class="fas fa-bed"></i>
                        <p>No active room booking.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="sp-card">
            <div class="sp-card-header">
                <h5><i class="fas fa-history me-2" style="color:var(--s-accent)"></i>Recent Activity</h5>
            </div>
            <div class="sp-card-body" style="padding:1rem 1.5rem;">
                @php
                    $recentPayments     = Auth::user()->student->payments()->latest()->take(3)->get();
                    $recentMaintenance  = Auth::user()->student->maintenanceRequests()->latest()->take(2)->get();
                @endphp
                @if($recentPayments->count() > 0 || $recentMaintenance->count() > 0)
                    @foreach($recentPayments as $payment)
                        <div class="activity-item">
                            <div class="activity-icon payment"><i class="fas fa-money-bill-wave"></i></div>
                            <div>
                                <div class="activity-title">Payment — {{ ucfirst($payment->type) }}</div>
                                <div class="activity-meta">
                                    ${{ number_format($payment->amount, 2) }} &middot;
                                    <span class="sp-badge {{ $payment->status == 'completed' ? 'sp-badge-success' : 'sp-badge-warning' }}">
                                        {{ ucfirst($payment->status) }}
                                    </span>
                                </div>
                                <div class="activity-meta">{{ $payment->created_at->format('M d, Y') }}</div>
                            </div>
                        </div>
                    @endforeach
                    @foreach($recentMaintenance as $req)
                        <div class="activity-item">
                            <div class="activity-icon maintenance"><i class="fas fa-tools"></i></div>
                            <div>
                                <div class="activity-title">{{ $req->title }}</div>
                                <div class="activity-meta">
                                    <span class="sp-badge sp-badge-info">{{ ucfirst($req->status) }}</span>
                                </div>
                                <div class="activity-meta">{{ $req->created_at->format('M d, Y') }}</div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="sp-empty" style="padding:2rem 1rem;">
                        <i class="fas fa-history"></i>
                        <p>No recent activity.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="sp-card">
            <div class="sp-card-header">
                <h5><i class="fas fa-bolt me-2" style="color:var(--s-accent)"></i>Quick Actions</h5>
            </div>
            <div class="sp-card-body">
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:0.65rem;">
                    <a href="{{ route('student.maintenance.create') }}" class="quick-action">
                        <i class="fas fa-tools" style="color:#0369a1;"></i>
                        Request Maintenance
                    </a>
                    <a href="{{ route('student.complaints.create') }}" class="quick-action">
                        <i class="fas fa-comment-dots" style="color:#a16207;"></i>
                        File Complaint
                    </a>
                    <a href="{{ route('student.payments') }}" class="quick-action">
                        <i class="fas fa-money-check" style="color:#15803d;"></i>
                        View Payments
                    </a>
                    <a href="{{ route('notices.public') }}" class="quick-action">
                        <i class="fas fa-bullhorn" style="color:var(--s-accent);"></i>
                        View Notices
                    </a>
                    <a href="{{ route('student.bookings') }}" class="quick-action" style="grid-column:1/-1;">
                        <i class="fas fa-calendar-check" style="color:#6366f1;"></i>
                        My Bookings
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection