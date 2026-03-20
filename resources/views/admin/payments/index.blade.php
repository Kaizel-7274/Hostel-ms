@extends('layouts.admin')
@section('title', 'Payments')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="mb-0"><i class="fas fa-money-bill-wave text-primary"></i> Payments</h1>
        <p class="text-muted mb-0">Track all payment transactions</p>
    </div>
    <a href="{{ route('admin.payments.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Record Payment
    </a>
</div>

{{-- Summary Cards --}}
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h4>${{ number_format($stats['total_collected'], 2) }}</h4>
                    <p class="mb-0">Total Collected</p>
                </div>
                <i class="fas fa-check-circle fa-2x opacity-75"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h4>${{ number_format($stats['total_pending'], 2) }}</h4>
                    <p class="mb-0">Pending</p>
                </div>
                <i class="fas fa-clock fa-2x opacity-75"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-danger text-white">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h4>${{ number_format($stats['total_overdue'], 2) }}</h4>
                    <p class="mb-0">Overdue</p>
                </div>
                <i class="fas fa-exclamation-circle fa-2x opacity-75"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h4>{{ $stats['total_transactions'] }}</h4>
                    <p class="mb-0">Transactions</p>
                </div>
                <i class="fas fa-receipt fa-2x opacity-75"></i>
            </div>
        </div>
    </div>
</div>

{{-- Quick Links --}}
<div class="d-flex gap-2 mb-4">
    <a href="{{ route('admin.payments.index') }}" class="btn btn-primary">All</a>
    {{-- FIX #46 — these routes now resolve correctly since they're registered before resource() --}}
    <a href="{{ route('admin.payments.pending') }}" class="btn btn-outline-warning">
        <i class="fas fa-clock"></i> Pending
    </a>
    <a href="{{ route('admin.payments.overdue') }}" class="btn btn-outline-danger">
        <i class="fas fa-exclamation-circle"></i> Overdue
    </a>
</div>

{{-- Filters --}}
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.payments.index') }}">
            <div class="row g-2">
                <div class="col-md-3">
                    <input type="text" name="search" class="form-control"
                           placeholder="Student name or receipt no..."
                           value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <select name="type" class="form-select">
                        <option value="">All Types</option>
                        @foreach(['rent','deposit','fine','other'] as $t)
                            <option value="{{ $t }}" {{ request('type') === $t ? 'selected' : '' }}>
                                {{ ucfirst($t) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="status" class="form-select">
                        <option value="">All Status</option>
                        @foreach(['completed','pending','overdue','cancelled'] as $s)
                            <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>
                                {{ ucfirst($s) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <input type="month" name="month" class="form-control" value="{{ request('month') }}">
                </div>
                <div class="col-md-1">
                    <button type="submit" class="btn btn-outline-primary w-100">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
                <div class="col-md-2">
                    <a href="{{ route('admin.payments.index') }}" class="btn btn-outline-secondary w-100">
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
        <h5 class="mb-0">All Transactions
            <span class="badge bg-secondary ms-2">{{ $payments->total() }}</span>
        </h5>
    </div>
    <div class="card-body p-0">
        @if($payments->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Receipt</th><th>Student</th><th>Type</th><th>Amount</th>
                        <th>Method</th><th>Due Date</th><th>Paid Date</th>
                        <th>Status</th><th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($payments as $payment)
                    {{-- FIX #11 — use enum method for row highlight --}}
                    <tr class="{{ $payment->status->isOverdue() ? 'table-danger' : '' }}">
                        <td><code>{{ $payment->receipt_number ?? '—' }}</code></td>
                        <td>
                            <div class="fw-semibold">{{ $payment->student->user->name }}</div>
                            <small class="text-muted">{{ $payment->student->student_id }}</small>
                        </td>
                        <td>
                            @php
                                $typeBadge = match($payment->type) {
                                    'rent'    => 'primary',
                                    'deposit' => 'info',
                                    'fine'    => 'danger',
                                    default   => 'secondary',
                                };
                            @endphp
                            <span class="badge bg-{{ $typeBadge }}">{{ ucfirst($payment->type) }}</span>
                        </td>
                        <td class="fw-semibold">${{ number_format($payment->amount, 2) }}</td>
                        <td>{{ ucfirst(str_replace('_', ' ', $payment->payment_method ?? '—')) }}</td>
                        <td>{{ $payment->due_date?->format('M d, Y') ?? '—' }}</td>
                        <td>{{ $payment->paid_date?->format('M d, Y') ?? '—' }}</td>
                        <td>
                            {{-- FIX #11 — enum getColor()/getLabel() --}}
                            <span class="badge bg-{{ $payment->status->getColor() }}">
                                {{ $payment->status->getLabel() }}
                            </span>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('admin.payments.receipt', $payment) }}"
                                   class="btn btn-outline-info" title="Receipt" target="_blank">
                                    <i class="fas fa-receipt"></i>
                                </a>
                                {{-- FIX #34 — markPaid route now registered; buttons no longer throw RouteNotFoundException --}}
                                @if($payment->status->requiresAction())
                                <form action="{{ route('admin.payments.markPaid', $payment) }}"
                                      method="POST" class="d-inline">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="btn btn-outline-success" title="Mark as Paid">
                                        <i class="fas fa-check"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-3 py-2">{{ $payments->withQueryString()->links() }}</div>
        @else
        <div class="text-center py-5">
            <i class="fas fa-receipt fa-3x text-muted mb-3"></i>
            <p class="text-muted">No payment records found.</p>
        </div>
        @endif
    </div>
</div>
@endsection