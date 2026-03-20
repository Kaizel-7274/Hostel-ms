@extends('layouts.admin')

@section('title', 'Pending Payments')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="mb-0"><i class="fas fa-clock text-warning"></i> Pending Payments</h1>
        <p class="text-muted mb-0">Payments awaiting collection</p>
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

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card bg-warning text-white">
            <div class="card-body text-center">
                <h3>{{ $payments->total() }}</h3>
                <p class="mb-0">Pending Transactions</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-danger text-white">
            <div class="card-body text-center">
                <h3>${{ number_format($totalPending, 2) }}</h3>
                <p class="mb-0">Total Amount Due</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-info text-white">
            <div class="card-body text-center">
                <h3>{{ $payments->getCollection()->unique('student_id')->count() }}</h3>
                <p class="mb-0">Students Owing</p>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Pending Payments
            <span class="badge bg-warning text-dark ms-2">{{ $payments->total() }}</span>
        </h5>
    </div>
    <div class="card-body p-0">
        @if($payments->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Student</th><th>Room</th><th>Type</th><th>Amount</th>
                        <th>Period</th><th>Due Date</th><th>Days Left</th><th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($payments as $payment)
                    @php
                        $daysOverdue = $payment->due_date ? now()->diffInDays($payment->due_date, false) : null;
                        $isLate      = $daysOverdue !== null && $daysOverdue < 0;
                    @endphp
                    <tr class="{{ $isLate ? 'table-warning' : '' }}">
                        <td>
                            <div class="fw-semibold">{{ $payment->student->user->name }}</div>
                            <small class="text-muted">{{ $payment->student->student_id }}</small>
                        </td>
                        <td>{{ $payment->booking->room->room_number ?? '—' }}</td>
                        <td>
                            <span class="badge bg-{{ $payment->type == 'rent' ? 'primary' : 'secondary' }}">
                                {{ ucfirst($payment->type) }}
                            </span>
                        </td>
                        <td class="fw-semibold text-danger">${{ number_format($payment->amount, 2) }}</td>
                        <td>{{ $payment->period ?? '—' }}</td>
                        <td>
                            @if($payment->due_date)
                                <span class="{{ $isLate ? 'text-danger fw-semibold' : '' }}">
                                    {{ $payment->due_date->format('M d, Y') }}
                                </span>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td>
                            @if($isLate)
                                <span class="badge bg-danger">{{ abs((int)$daysOverdue) }} days late</span>
                            @elseif($daysOverdue !== null)
                                <span class="badge bg-success">{{ (int)$daysOverdue }} days left</span>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <form action="{{ route('admin.payments.markPaid', $payment) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-success"
                                            onclick="return confirm('Mark this payment as paid?')"
                                            title="Mark as Paid">
                                        <i class="fas fa-check"></i> Mark Paid
                                    </button>
                                </form>
                                <a href="{{ route('admin.payments.receipt', $payment) }}"
                                   class="btn btn-sm btn-outline-info" title="Receipt" target="_blank">
                                    <i class="fas fa-receipt"></i>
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
            <h5 class="text-success">All caught up!</h5>
            <p class="text-muted">No pending payments at the moment.</p>
        </div>
        @endif
    </div>
</div>
@endsection