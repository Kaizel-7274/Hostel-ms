@extends('layouts.admin')

@section('title', 'Overdue Payments')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="mb-0"><i class="fas fa-exclamation-circle text-danger"></i> Overdue Payments</h1>
        <p class="text-muted mb-0">Payments past their due date</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.payments.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Record Payment
        </a>
        <a href="{{ route('admin.payments.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-list"></i> All Payments
        </a>
    </div>
</div>

@if($payments->total() > 0)
<div class="alert alert-danger d-flex align-items-center mb-4">
    <i class="fas fa-exclamation-triangle fa-2x me-3"></i>
    <div>
        <strong>{{ $payments->total() }} overdue payment(s)</strong> totalling
        <strong>${{ number_format($totalOverdue, 2) }}</strong> need immediate attention.
    </div>
</div>
@endif

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card border-danger">
            <div class="card-body text-center">
                <h3 class="text-danger">{{ $payments->total() }}</h3>
                <p class="text-muted mb-0">Overdue Payments</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-danger">
            <div class="card-body text-center">
                <h3 class="text-danger">${{ number_format($totalOverdue, 2) }}</h3>
                <p class="text-muted mb-0">Total Overdue Amount</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-warning">
            <div class="card-body text-center">
                <h3 class="text-warning">{{ $payments->getCollection()->unique('student_id')->count() }}</h3>
                <p class="text-muted mb-0">Students Affected</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-info">
            <div class="card-body text-center">
                @php
                    $avgDays = $payments->getCollection()->avg(function($p) {
                        return $p->due_date ? now()->diffInDays($p->due_date) : 0;
                    });
                @endphp
                <h3 class="text-info">{{ round($avgDays) }}</h3>
                <p class="text-muted mb-0">Avg Days Overdue</p>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Overdue Payments
            <span class="badge bg-danger ms-2">{{ $payments->total() }}</span>
        </h5>
    </div>
    <div class="card-body p-0">
        @if($payments->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Student</th><th>Room</th><th>Type</th><th>Amount</th>
                        <th>Period</th><th>Due Date</th><th>Days Overdue</th><th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($payments as $payment)
                    @php
                        $daysOverdue  = $payment->due_date ? now()->diffInDays($payment->due_date) : 0;
                        $urgencyClass = $daysOverdue > 30 ? 'table-danger' : 'table-warning';
                    @endphp
                    <tr class="{{ $urgencyClass }}">
                        <td>
                            <div class="fw-semibold">{{ $payment->student->user->name }}</div>
                            <small class="text-muted">{{ $payment->student->student_id }}</small><br>
                            <small class="text-muted">{{ $payment->student->user->email }}</small>
                        </td>
                        <td>{{ $payment->booking->room->room_number ?? '—' }}</td>
                        <td>
                            <span class="badge bg-{{ $payment->type == 'rent' ? 'primary' : 'secondary' }}">
                                {{ ucfirst($payment->type) }}
                            </span>
                        </td>
                        <td class="fw-bold text-danger">${{ number_format($payment->amount, 2) }}</td>
                        <td>{{ $payment->period ?? '—' }}</td>
                        <td class="text-danger fw-semibold">
                            {{ $payment->due_date?->format('M d, Y') ?? '—' }}
                        </td>
                        <td>
                            <span class="badge bg-{{ $daysOverdue > 30 ? 'danger' : 'warning text-dark' }} fs-6">
                                {{ $daysOverdue }} days
                            </span>
                        </td>
                        <td>
                            <div class="d-flex flex-column gap-1">
                                <form action="{{ route('admin.payments.markPaid', $payment) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-success w-100"
                                            onclick="return confirm('Mark this payment as paid?')">
                                        <i class="fas fa-check"></i> Mark Paid
                                    </button>
                                </form>
                                <a href="{{ route('admin.payments.receipt', $payment) }}"
                                   class="btn btn-sm btn-outline-secondary w-100" target="_blank">
                                    <i class="fas fa-receipt"></i> Receipt
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-3 py-2">{{ $payments->links() }}</div>
        @else
        <div class="text-center py-5">
            <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
            <h5 class="text-success">No overdue payments!</h5>
            <p class="text-muted">All payments are up to date.</p>
        </div>
        @endif
    </div>
</div>
@endsection