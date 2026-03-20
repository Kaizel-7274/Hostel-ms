@extends('layouts.admin')

@section('title', 'Dashboard')

@push('styles')
<style>
    .dashboard-header {
        margin-bottom: 2rem;
    }

    .dashboard-header h1 {
        font-size: 2rem;
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 0.5rem;
    }

    .dashboard-header p {
        font-size: 1rem;
        color: #7f8c8d;
    }

    .stat-card {
        background: white;
        border-radius: 0.6rem;
        border: none;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        margin-bottom: 1rem;
        overflow: hidden;
    }

    .stat-card:hover {
        box-shadow: 0 6px 14px rgba(0, 0, 0, 0.12);
        transform: translateY(-2px);
    }

    .stat-card-inner {
        padding: 1rem 1.25rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        color: white;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    .stat-card-inner.success { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
    .stat-card-inner.warning { background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); }
    .stat-card-inner.info    { background: linear-gradient(135deg, #30cfd0 0%, #330867 100%); }

    .stat-value {
        font-size: 1.6rem;
        font-weight: 700;
        margin: 0;
        line-height: 1;
        color: white;
    }

    .stat-label {
        font-size: 0.78rem;
        margin-top: 0.2rem;
        opacity: 0.9;
        font-weight: 500;
    }

    .stat-icon {
        font-size: 2rem;
        opacity: 0.7;
    }

    .section-title {
        font-size: 1.25rem;
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 1.5rem;
        padding-bottom: 1rem;
        border-bottom: 2px solid #ecf0f1;
    }

    .content-card {
        background: white;
        border-radius: 0.75rem;
        border: none;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        margin-bottom: 2rem;
    }

    .content-card-header {
        padding: 1.5rem;
        background: #f8f9fa;
        border-bottom: 1px solid #ecf0f1;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-radius: 0.75rem 0.75rem 0 0;
    }

    .content-card-header h5 {
        margin: 0;
        color: #2c3e50;
        font-weight: 600;
    }

    .content-table {
        font-size: 0.9rem;
    }

    .content-table thead th {
        background: #f8f9fa;
        color: #2c3e50;
        font-weight: 600;
        border-top: none;
        border-bottom: 2px solid #ecf0f1;
        padding: 1rem;
    }

    .content-table tbody td {
        padding: 1rem;
        vertical-align: middle;
        border-bottom: 1px solid #ecf0f1;
    }

    .empty-state {
        text-align: center;
        padding: 2rem;
        color: #7f8c8d;
    }

    .empty-state i {
        font-size: 3rem;
        margin-bottom: 1rem;
        opacity: 0.5;
    }
</style>
@endpush

@section('content')
<div class="dashboard-header">
    <h1><i class="fas fa-tachometer-alt"></i> Admin Dashboard</h1>
    <p>Welcome back, <strong>{{ Auth::user()->name }}</strong>! Here's your overview.</p>
</div>

<div class="section-title">
    <i class="fas fa-chart-line"></i> Quick Statistics
</div>

<div class="row mb-4 g-3">
    <div class="col-md-3 col-6">
        <div class="stat-card">
            <div class="stat-card-inner">
                <div>
                    <p class="stat-value">{{ $stats['total_students'] }}</p>
                    <p class="stat-label">Total Students</p>
                </div>
                <i class="fas fa-users stat-icon"></i>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-6">
        <div class="stat-card">
            <div class="stat-card-inner success">
                <div>
                    <p class="stat-value">{{ $stats['available_rooms'] }}</p>
                    <p class="stat-label">Available Rooms</p>
                </div>
                <i class="fas fa-door-open stat-icon"></i>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-6">
        <div class="stat-card">
            <div class="stat-card-inner warning">
                <div>
                    <p class="stat-value">{{ $stats['pending_payments'] }}</p>
                    <p class="stat-label">Pending Payments</p>
                </div>
                <i class="fas fa-money-bill-wave stat-icon"></i>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-6">
        <div class="stat-card">
            <div class="stat-card-inner info">
                <div>
                    <p class="stat-value">${{ number_format($stats['total_revenue'], 0) }}</p>
                    <p class="stat-label">Total Revenue</p>
                </div>
                <i class="fas fa-chart-bar stat-icon"></i>
            </div>
        </div>
    </div>
</div>

<!-- Recent Bookings -->
<div class="row">
    <div class="col-lg-6">
        <div class="content-card">
            <div class="content-card-header">
                <h5><i class="fas fa-calendar-check"></i> Recent Bookings</h5>
                <a href="{{ route('admin.bookings.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body">
                @if($recentBookings->count() > 0)
                    <div class="table-responsive">
                        <table class="table content-table">
                            <thead>
                                <tr>
                                    <th>Student</th>
                                    <th>Room</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentBookings as $booking)
                                    <tr>
                                        <td>
                                            <i class="fas fa-user-circle" style="color: #3498db; margin-right: 0.5rem;"></i>
                                            {{ $booking->student->user->name }}
                                        </td>
                                        <td>{{ $booking->room->room_number }}</td>
                                        <td>
                                            <span class="badge bg-{{ $booking->status == 'active' ? 'success' : 'warning' }}">
                                                {{ ucfirst($booking->status) }}
                                            </span>
                                        </td>
                                        <td>{{ $booking->created_at->format('M d, Y') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="empty-state">
                        <i class="fas fa-inbox"></i>
                        <p>No recent bookings found.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Maintenance Requests -->
    <div class="col-lg-6">
        <div class="content-card">
            <div class="content-card-header">
                <h5><i class="fas fa-tools"></i> Pending Maintenance</h5>
                <a href="{{ route('admin.maintenance.pending') }}" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body">
                @if($maintenanceRequests->count() > 0)
                    <div class="table-responsive">
                        <table class="table content-table">
                            <thead>
                                <tr>
                                    <th>Room</th>
                                    <th>Issue</th>
                                    <th>Priority</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($maintenanceRequests as $request)
                                    <tr>
                                        <td>{{ $request->room->room_number }}</td>
                                        <td title="{{ $request->title }}">{{ Str::limit($request->title, 20) }}</td>
                                        <td>
                                            <span class="badge bg-{{ 
                                                $request->priority == 'urgent' ? 'danger' : 
                                                ($request->priority == 'high' ? 'warning' : 'info') 
                                            }}">
                                                {{ ucfirst($request->priority) }}
                                            </span>
                                        </td>
                                        <td>{{ $request->reported_date->format('M d') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="empty-state">
                        <i class="fas fa-check-circle"></i>
                        <p>No pending maintenance requests.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Recent Complaints & Quick Actions -->
<div class="row mt-4">
    <div class="col-lg-6">
        <div class="content-card">
            <div class="content-card-header">
                <h5><i class="fas fa-comment-dots"></i> Recent Complaints</h5>
                <a href="{{ route('admin.complaints.pending') }}" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body">
                @if($recentComplaints->count() > 0)
                    <div class="table-responsive">
                        <table class="table content-table">
                            <thead>
                                <tr>
                                    <th>Student</th>
                                    <th>Category</th>
                                    <th>Subject</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentComplaints as $complaint)
                                    <tr>
                                        <td>{{ $complaint->student->user->name }}</td>
                                        <td>
                                            <span class="badge bg-light text-dark">{{ ucfirst($complaint->category) }}</span>
                                        </td>
                                        <td title="{{ $complaint->title }}">{{ Str::limit($complaint->title, 20) }}</td>
                                        <td>{{ $complaint->complaint_date->format('M d') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="empty-state">
                        <i class="fas fa-smile"></i>
                        <p>No recent complaints found.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="col-lg-6">
        <div class="content-card">
            <div class="content-card-header">
                <h5><i class="fas fa-bolt"></i> Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-6">
                        <a href="{{ route('admin.students.create') }}" class="btn btn-outline-primary w-100">
                            <i class="fas fa-user-plus"></i><br>
                            <small>Add Student</small>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="{{ route('admin.rooms.create') }}" class="btn btn-outline-success w-100">
                            <i class="fas fa-plus"></i><br>
                            <small>Add Room</small>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="{{ route('admin.bookings.create') }}" class="btn btn-outline-warning w-100">
                            <i class="fas fa-calendar-plus"></i><br>
                            <small>New Booking</small>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="{{ route('admin.payments.index') }}" class="btn btn-outline-info w-100">
                            <i class="fas fa-money-check"></i><br>
                            <small>Payments</small>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="{{ route('admin.notices.create') }}" class="btn btn-outline-secondary w-100">
                            <i class="fas fa-bullhorn"></i><br>
                            <small>Post Notice</small>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="{{ route('admin.reports.occupancy') }}" class="btn btn-outline-dark w-100">
                            <i class="fas fa-chart-bar"></i><br>
                            <small>Reports</small>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection