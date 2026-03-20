@extends('layouts.admin')

@section('title', 'Payment Report')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="mb-0"><i class="fas fa-chart-line text-primary"></i> Payment Report</h1>
        <p class="text-muted mb-0">Financial overview and collection summary</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.reports.occupancy') }}" class="btn btn-outline-primary">
            <i class="fas fa-chart-bar"></i> Occupancy Report
        </a>
        <button onclick="window.print()" class="btn btn-outline-secondary">
            <i class="fas fa-print"></i> Print
        </button>
    </div>
</div>

{{-- Date Filter --}}
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.reports.payments') }}">
            <div class="row g-2 align-items-end">
                <div class="col-md-2">
                    <label class="form-label small text-muted">From</label>
                    <input type="date" name="from" class="form-control"
                           value="{{ request('from', now()->startOfMonth()->format('Y-m-d')) }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label small text-muted">To</label>
                    <input type="date" name="to" class="form-control"
                           value="{{ request('to', now()->format('Y-m-d')) }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label small text-muted">Type</label>
                    <select name="type" class="form-select">
                        <option value="">All Types</option>
                        <option value="rent"    {{ request('type') == 'rent'    ? 'selected' : '' }}>Rent</option>
                        <option value="deposit" {{ request('type') == 'deposit' ? 'selected' : '' }}>Deposit</option>
                        <option value="fine"    {{ request('type') == 'fine'    ? 'selected' : '' }}>Fine</option>
                        <option value="other"   {{ request('type') == 'other'   ? 'selected' : '' }}>Other</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-filter"></i> Apply Filter
                    </button>
                </div>
                <div class="col-md-2">
                    <a href="{{ route('admin.reports.payments') }}" class="btn btn-outline-secondary w-100">
                        <i class="fas fa-times"></i> Reset
                    </a>
                </div>
                <div class="col-md-2">
                    <div class="text-end">
                        <small class="text-muted">
                            {{ \Carbon\Carbon::parse(request('from', now()->startOfMonth()))->format('M d') }}
                            —
                            {{ \Carbon\Carbon::parse(request('to', now()))->format('M d, Y') }}
                        </small>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Financial Summary Cards --}}
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body text-center">
                <i class="fas fa-check-circle fa-2x mb-2"></i>
                <h3>${{ number_format($summary['collected'], 2) }}</h3>
                <p class="mb-0">Collected</p>
                <small class="opacity-75">{{ $summary['collected_count'] }} transactions</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body text-center">
                <i class="fas fa-clock fa-2x mb-2"></i>
                <h3>${{ number_format($summary['pending'], 2) }}</h3>
                <p class="mb-0">Pending</p>
                <small class="opacity-75">{{ $summary['pending_count'] }} transactions</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-danger text-white">
            <div class="card-body text-center">
                <i class="fas fa-exclamation-circle fa-2x mb-2"></i>
                <h3>${{ number_format($summary['overdue'], 2) }}</h3>
                <p class="mb-0">Overdue</p>
                <small class="opacity-75">{{ $summary['overdue_count'] }} transactions</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body text-center">
                <i class="fas fa-dollar-sign fa-2x mb-2"></i>
                <h3>${{ number_format($summary['expected'], 2) }}</h3>
                <p class="mb-0">Expected Total</p>
                <small class="opacity-75">{{ $summary['collection_rate'] }}% collected</small>
            </div>
        </div>
    </div>
</div>

{{-- Collection Rate Bar --}}
<div class="card mb-4">
    <div class="card-body">
        <div class="d-flex justify-content-between mb-2">
            <h5 class="mb-0">Collection Rate</h5>
            <h4 class="mb-0 text-{{ $summary['collection_rate'] >= 80 ? 'success' : ($summary['collection_rate'] >= 50 ? 'warning' : 'danger') }}">
                {{ $summary['collection_rate'] }}%
            </h4>
        </div>
        <div class="progress mb-2" style="height: 24px; border-radius: 12px;">
            @php $cr = $summary['collection_rate']; @endphp
            <div class="progress-bar bg-{{ $cr >= 80 ? 'success' : ($cr >= 50 ? 'warning' : 'danger') }} fw-bold"
                 style="width: {{ $cr }}%; border-radius: 12px;">
                {{ $cr }}%
            </div>
        </div>
        <div class="d-flex justify-content-between small text-muted">
            <span>Collected: ${{ number_format($summary['collected'], 2) }}</span>
            <span>Outstanding: ${{ number_format($summary['pending'] + $summary['overdue'], 2) }}</span>
        </div>
    </div>
</div>

<div class="row">
    {{-- Monthly Trend Table --}}
    <div class="col-md-6 mb-4">
        <div class="card h-100">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-calendar-alt"></i> Monthly Breakdown</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Month</th>
                                <th>Collected</th>
                                <th>Pending</th>
                                <th>Rate</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($monthlyBreakdown as $month)
                            @php
                                $mRate = $month['expected'] > 0
                                    ? round(($month['collected'] / $month['expected']) * 100)
                                    : 0;
                            @endphp
                            <tr>
                                <td>{{ $month['month'] }}</td>
                                <td class="text-success fw-semibold">
                                    ${{ number_format($month['collected'], 2) }}
                                </td>
                                <td class="text-warning">
                                    ${{ number_format($month['pending'], 2) }}
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="progress flex-grow-1" style="height:6px;">
                                            <div class="progress-bar bg-{{ $mRate >= 80 ? 'success' : ($mRate >= 50 ? 'warning' : 'danger') }}"
                                                 style="width:{{ $mRate }}%"></div>
                                        </div>
                                        <small>{{ $mRate }}%</small>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-3">No data for selected period</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Payment Type Breakdown --}}
    <div class="col-md-6 mb-4">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-tags"></i> By Payment Type</h5>
            </div>
            <div class="card-body">
                @foreach($typeBreakdown as $type => $data)
                @php
                    $typeColor = match($type) {
                        'rent'    => 'primary',
                        'deposit' => 'info',
                        'fine'    => 'danger',
                        default   => 'secondary'
                    };
                @endphp
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <div>
                            <span class="badge bg-{{ $typeColor }}">{{ ucfirst($type) }}</span>
                            <small class="text-muted ms-2">{{ $data['count'] }} transactions</small>
                        </div>
                        <strong>${{ number_format($data['total'], 2) }}</strong>
                    </div>
                    @php
                        $typeMax = collect($typeBreakdown)->max('total');
                        $typePct = $typeMax > 0 ? ($data['total'] / $typeMax) * 100 : 0;
                    @endphp
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar bg-{{ $typeColor }}"
                             style="width: {{ $typePct }}%;"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Payment Method Breakdown --}}
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-credit-card"></i> By Payment Method</h5>
            </div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Method</th>
                            <th>Count</th>
                            <th>Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($methodBreakdown as $method => $data)
                        <tr>
                            <td>{{ ucfirst(str_replace('_', ' ', $method)) }}</td>
                            <td>{{ $data['count'] }}</td>
                            <td class="fw-semibold">${{ number_format($data['total'], 2) }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="text-center text-muted">No data</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Top Debtors --}}
@if($topDebtors->count() > 0)
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="fas fa-exclamation-triangle text-danger"></i> Outstanding Balances</h5>
        <a href="{{ route('admin.payments.overdue') }}" class="btn btn-sm btn-outline-danger">
            View All Overdue
        </a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Student</th>
                        <th>Room</th>
                        <th>Pending Amount</th>
                        <th>Oldest Due</th>
                        <th>Transactions</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($topDebtors as $debtor)
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ $debtor->student->user->name }}</div>
                            <small class="text-muted">{{ $debtor->student->student_id }}</small>
                        </td>
                        <td>{{ $debtor->student->activeBooking?->room?->room_number ?? '—' }}</td>
                        <td class="fw-bold text-danger">${{ number_format($debtor->total_owed, 2) }}</td>
                        <td>
                            <span class="badge bg-{{ $debtor->oldest_due && \Carbon\Carbon::parse($debtor->oldest_due)->diffInDays() > 30 ? 'danger' : 'warning' }}">
                                {{ $debtor->oldest_due ? \Carbon\Carbon::parse($debtor->oldest_due)->format('M d, Y') : '—' }}
                            </span>
                        </td>
                        <td>{{ $debtor->transaction_count }}</td>
                        <td>
                            <a href="{{ route('admin.students.show', $debtor->student) }}"
                               class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-eye"></i> View
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif

{{-- Recent Transactions --}}
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="fas fa-list"></i> Recent Transactions</h5>
        <a href="{{ route('admin.payments.index') }}" class="btn btn-sm btn-outline-primary">
            View All
        </a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-sm mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Receipt</th>
                        <th>Student</th>
                        <th>Type</th>
                        <th>Amount</th>
                        <th>Method</th>
                        <th>Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentTransactions as $payment)
                    <tr>
                        <td><code>{{ $payment->receipt_number ?? '#'.$payment->id }}</code></td>
                        <td>{{ $payment->student->user->name }}</td>
                        <td>
                            <span class="badge bg-{{ $payment->type == 'rent' ? 'primary' : 'secondary' }}">
                                {{ ucfirst($payment->type) }}
                            </span>
                        </td>
                        <td class="fw-semibold">${{ number_format($payment->amount, 2) }}</td>
                        <td>{{ ucfirst(str_replace('_', ' ', $payment->payment_method ?? '—')) }}</td>
                        <td>{{ $payment->paid_date ? $payment->paid_date->format('M d, Y') : $payment->created_at->format('M d, Y') }}</td>
                        <td>
                            <span class="badge bg-{{ $payment->status == 'completed' ? 'success' : ($payment->status == 'overdue' ? 'danger' : 'warning') }}">
                                {{ ucfirst($payment->status) }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-3">No transactions found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="text-muted small text-end">
    <i class="fas fa-clock"></i> Report generated on {{ now()->format('M d, Y h:i A') }}
</div>

<style>
@media print {
    .btn, .navbar, nav, form { display: none !important; }
    .card { break-inside: avoid; }
    body { font-size: 12px; }
}
</style>
@endsection