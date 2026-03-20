@extends('layouts.admin')
@section('title', 'Bookings')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="mb-0"><i class="fas fa-calendar-check text-primary"></i> Bookings</h1>
        <p class="text-muted mb-0">Manage all room bookings</p>
    </div>
    <a href="{{ route('admin.bookings.create') }}" class="btn btn-primary">
        <i class="fas fa-calendar-plus"></i> New Booking
    </a>
</div>

{{-- Filters --}}
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.bookings.index') }}">
            <div class="row g-2">
                <div class="col-md-3">
                    <input type="text" name="search" class="form-control"
                           placeholder="Student name or room number..."
                           value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <select name="status" class="form-select">
                        <option value="">All Status</option>
                        @foreach(['active','confirmed','pending','cancelled','completed'] as $s)
                            <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>
                                {{ ucfirst($s) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <input type="date" name="from" class="form-control" value="{{ request('from') }}">
                </div>
                <div class="col-md-2">
                    <input type="date" name="to" class="form-control" value="{{ request('to') }}">
                </div>
                <div class="col-md-1">
                    <button type="submit" class="btn btn-outline-primary w-100">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
                <div class="col-md-2">
                    <a href="{{ route('admin.bookings.index') }}" class="btn btn-outline-secondary w-100">
                        <i class="fas fa-times"></i> Clear
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Table --}}
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">All Bookings
            <span class="badge bg-secondary ms-2">{{ $bookings->total() }}</span>
        </h5>
    </div>
    <div class="card-body p-0">
        @if($bookings->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th><th>Student</th><th>Room</th><th>Block</th>
                        <th>Check-in</th><th>Check-out</th><th>Rent/Mo</th>
                        <th>Status</th><th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bookings as $booking)
                    <tr>
                        <td>{{ $booking->id }}</td>
                        <td>
                            <div class="fw-semibold">{{ $booking->student->user->name }}</div>
                            <small class="text-muted">{{ $booking->student->student_id }}</small>
                        </td>
                        <td><strong>{{ $booking->room->room_number }}</strong></td>
                        <td>{{ $booking->room->block->name }}</td>
                        <td>{{ $booking->check_in_date->format('M d, Y') }}</td>
                        <td>{{ $booking->check_out_date?->format('M d, Y') ?? '—' }}</td>
                        <td>${{ number_format($booking->room->rent_per_month, 2) }}</td>
                        <td>
                            {{-- FIX #11 — status is now a BookingStatus enum; use getColor()/getLabel() --}}
                            <span class="badge bg-{{ $booking->status->getColor() }}">
                                {{ $booking->status->getLabel() }}
                            </span>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('admin.bookings.show', $booking) }}"
                                   class="btn btn-outline-info" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                                {{-- FIX #11 — use enum method isCancellable() instead of in_array() on string --}}
                                @if($booking->status->isCancellable())
                                <button type="button" class="btn btn-outline-danger"
                                        onclick="confirmCancel('{{ $booking->id }}')" title="Cancel">
                                    <i class="fas fa-times"></i>
                                </button>
                                <form id="cancel-{{ $booking->id }}"
                                      action="{{ route('admin.bookings.cancel', $booking) }}"
                                      method="POST" class="d-none">
                                    @csrf @method('POST')
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-3 py-2">{{ $bookings->withQueryString()->links() }}</div>
        @else
        <div class="text-center py-5">
            <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
            <p class="text-muted">No bookings found.</p>
            <a href="{{ route('admin.bookings.create') }}" class="btn btn-primary">
                <i class="fas fa-calendar-plus"></i> Create First Booking
            </a>
        </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
function confirmCancel(id) {
    if (confirm('Are you sure you want to cancel this booking?')) {
        document.getElementById('cancel-' + id).submit();
    }
}
</script>
@endpush
@endsection