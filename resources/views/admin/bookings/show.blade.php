@extends('layouts.admin')
@section('title', 'Booking Details')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="mb-0"><i class="fas fa-calendar-check text-info"></i> Booking #{{ $booking->id }}</h1>
        <p class="text-muted mb-0">Full details for this booking</p>
    </div>
    <div class="d-flex gap-2">
        {{-- FIX #11 — use enum method isCancellable() --}}
        @if($booking->status->isCancellable())
        <form action="{{ route('admin.bookings.cancel', $booking) }}" method="POST"
              onsubmit="return confirm('Cancel this booking?')">
            @csrf @method('POST')
            <button type="submit" class="btn btn-danger">
                <i class="fas fa-times"></i> Cancel Booking
            </button>
        </form>
        @endif
        {{-- FIX #24 — confirm button now works since confirm() exists in the controller --}}
        @if($booking->status->value === 'pending')
        <form action="{{ route('admin.bookings.confirm', $booking) }}" method="POST"
              onsubmit="return confirm('Confirm this booking?')">
            @csrf @method('POST')
            <button type="submit" class="btn btn-success">
                <i class="fas fa-check"></i> Confirm Booking
            </button>
        </form>
        @endif
        <a href="{{ route('admin.bookings.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>
</div>

<div class="row">
    {{-- Booking Summary --}}
    <div class="col-md-4 mb-4">
        <div class="card">
            <div class="card-header"><h5 class="mb-0"><i class="fas fa-info-circle"></i> Summary</h5></div>
            <div class="card-body">
                <table class="table table-sm mb-0">
                    <tr><th>Booking ID</th><td><code>#{{ $booking->id }}</code></td></tr>
                    <tr>
                        <th>Status</th>
                        <td>
                            {{-- FIX #11 — enum getColor()/getLabel() --}}
                            <span class="badge bg-{{ $booking->status->getColor() }}">
                                {{ $booking->status->getLabel() }}
                            </span>
                        </td>
                    </tr>
                    <tr><th>Check-in</th><td>{{ $booking->check_in_date->format('M d, Y') }}</td></tr>
                    <tr>
                        <th>Check-out</th>
                        <td>{{ $booking->check_out_date?->format('M d, Y') ?? 'Open-ended' }}</td>
                    </tr>
                    <tr>
                        <th>Duration</th>
                        <td>
                            @if($booking->check_out_date)
                                {{ $booking->check_in_date->diffInDays($booking->check_out_date) }} days
                            @else
                                {{ $booking->check_in_date->diffInDays(now()) }} days (ongoing)
                            @endif
                        </td>
                    </tr>
                    <tr><th>Created</th><td>{{ $booking->created_at->format('M d, Y') }}</td></tr>
                </table>
            </div>
        </div>

        @if($booking->notes)
        <div class="card mt-3">
            <div class="card-header"><h6 class="mb-0"><i class="fas fa-sticky-note"></i> Notes</h6></div>
            <div class="card-body"><p class="mb-0">{{ $booking->notes }}</p></div>
        </div>
        @endif
    </div>

    {{-- Student & Room --}}
    <div class="col-md-8 mb-4">
        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-header"><h5 class="mb-0"><i class="fas fa-user"></i> Student</h5></div>
                    <div class="card-body">
                        <div class="text-center mb-3">
                            <div class="bg-primary text-white rounded-circle d-inline-flex
                                        align-items-center justify-content-center mb-2"
                                 style="width:50px;height:50px;font-size:20px;">
                                {{ strtoupper(substr($booking->student->user->name, 0, 1)) }}
                            </div>
                            <h6>{{ $booking->student->user->name }}</h6>
                            <small class="text-muted">{{ $booking->student->student_id }}</small>
                        </div>
                        <table class="table table-sm mb-0">
                            <tr><th>Email</th><td>{{ $booking->student->user->email }}</td></tr>
                            <tr><th>Course</th><td>{{ $booking->student->course }}</td></tr>
                            <tr><th>Year</th><td>{{ $booking->student->year }}</td></tr>
                        </table>
                        <div class="mt-3">
                            <a href="{{ route('admin.students.show', $booking->student) }}"
                               class="btn btn-sm btn-outline-primary w-100">
                                <i class="fas fa-eye"></i> View Full Profile
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-header"><h5 class="mb-0"><i class="fas fa-door-open"></i> Room</h5></div>
                    <div class="card-body">
                        <div class="text-center mb-3">
                            <div class="bg-success text-white rounded-circle d-inline-flex
                                        align-items-center justify-content-center mb-2"
                                 style="width:50px;height:50px;">
                                <i class="fas fa-door-open"></i>
                            </div>
                            <h6>Room {{ $booking->room->room_number }}</h6>
                            <small class="text-muted">{{ $booking->room->block->name }}</small>
                        </div>
                        <table class="table table-sm mb-0">
                            <tr><th>Type</th><td>{{ ucfirst($booking->room->type) }}</td></tr>
                            <tr><th>Floor</th><td>Floor {{ $booking->room->floor }}</td></tr>
                            <tr><th>Rent</th>
                                <td class="text-success fw-bold">
                                    ${{ number_format($booking->room->rent_per_month, 2) }}/mo
                                </td>
                            </tr>
                            <tr>
                                <th>Amenities</th>
                                <td>
                                    @if($booking->room->has_ac)<i class="fas fa-snowflake text-info" title="AC"></i>@endif
                                    @if($booking->room->has_wifi)<i class="fas fa-wifi text-primary ms-1" title="WiFi"></i>@endif
                                </td>
                            </tr>
                        </table>
                        <div class="mt-3">
                            <a href="{{ route('admin.rooms.edit', $booking->room) }}"
                               class="btn btn-sm btn-outline-warning w-100">
                                <i class="fas fa-edit"></i> Edit Room
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Payments --}}
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="fas fa-money-bill-wave"></i> Payment History</h5>
                        <a href="{{ route('admin.payments.create', ['booking_id' => $booking->id]) }}"
                           class="btn btn-sm btn-outline-success">
                            <i class="fas fa-plus"></i> Record Payment
                        </a>
                    </div>
                    <div class="card-body p-0">
                        @if($booking->payments && $booking->payments->count() > 0)
                        <table class="table table-sm mb-0">
                            <thead class="table-light">
                                <tr><th>Type</th><th>Amount</th><th>Status</th><th>Date</th></tr>
                            </thead>
                            <tbody>
                                @foreach($booking->payments as $payment)
                                <tr>
                                    <td>{{ ucfirst($payment->type) }}</td>
                                    <td>${{ number_format($payment->amount, 2) }}</td>
                                    <td>
                                        {{-- FIX #11 — enum getColor()/getLabel() --}}
                                        <span class="badge bg-{{ $payment->status->getColor() }}">
                                            {{ $payment->status->getLabel() }}
                                        </span>
                                    </td>
                                    <td>{{ $payment->created_at->format('M d, Y') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        @else
                        <p class="text-muted text-center py-3 mb-0">No payments recorded yet.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection