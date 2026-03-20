@extends('layouts.student')

@section('title', 'Payments')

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

    .sp-stat-card { background:white; border-radius:var(--s-radius); border:1px solid var(--s-border); box-shadow:var(--s-shadow); overflow:hidden; transition:transform 0.2s, box-shadow 0.2s; }
    .sp-stat-card:hover { transform:translateY(-2px); box-shadow:0 4px 12px rgba(0,0,0,0.08); }
    .sp-stat-inner { padding:1.1rem 1.25rem; display:flex; justify-content:space-between; align-items:center; }
    .sp-stat-value { font-size:1.6rem; font-weight:700; line-height:1; margin:0; }
    .sp-stat-label { font-size:0.78rem; margin-top:0.2rem; font-weight:500; }
    .sp-stat-icon  { font-size:1.8rem; opacity:0.55; }

    .stat-green { background:linear-gradient(135deg,#0d9488,#22c55e); color:white; }
    .stat-amber { background:linear-gradient(135deg,#f59e0b,#ef4444); color:white; }
    .stat-blue  { background:linear-gradient(135deg,#3b82f6,#6366f1); color:white; }
    .stat-red   { background:linear-gradient(135deg,#ef4444,#7c3aed); color:white; }

    .sp-card { background:white; border-radius:var(--s-radius); border:1px solid var(--s-border); box-shadow:var(--s-shadow); overflow:hidden; margin-bottom:1.5rem; }
    .sp-card-header { padding:1rem 1.5rem; background:var(--s-bg); border-bottom:1px solid var(--s-border); display:flex; justify-content:space-between; align-items:center; }
    .sp-card-header h5 { margin:0; font-weight:600; color:var(--s-text); font-size:0.95rem; }

    .sp-table { font-size:0.875rem; width:100%; margin:0; }
    .sp-table thead th { background:var(--s-bg); color:var(--s-muted); font-weight:600; font-size:0.75rem; text-transform:uppercase; letter-spacing:0.5px; padding:0.8rem 1.25rem; border-bottom:1px solid var(--s-border); border-top:none; white-space:nowrap; }
    .sp-table tbody tr { border-bottom:1px solid #f1f5f9; transition:background 0.15s; }
    .sp-table tbody tr:hover { background:var(--s-bg); }
    .sp-table tbody tr:last-child { border-bottom:none; }
    .sp-table tbody td { padding:0.85rem 1.25rem; vertical-align:middle; color:var(--s-text); }

    .sp-badge { padding:0.28rem 0.65rem; border-radius:2rem; font-size:0.74rem; font-weight:600; display:inline-block; }
    .sp-badge-success { background:#dcfce7; color:#15803d; }
    .sp-badge-warning { background:#fef9c3; color:#a16207; }
    .sp-badge-danger  { background:#fee2e2; color:#dc2626; }
    .sp-badge-info    { background:#e0f2fe; color:#0369a1; }
    .sp-badge-muted   { background:#f1f5f9; color:#64748b; }
    .sp-badge-primary { background:#eff6ff; color:#1d4ed8; }

    .type-chip { font-size:0.78rem; color:var(--s-muted); display:inline-flex; align-items:center; gap:0.3rem; }
    .type-chip i { color:var(--s-accent); }

    .overdue-row { background:#fff7f7 !important; }
    .overdue-row:hover { background:#fee2e2 !important; }

    .amount-cell { font-weight:700; color:var(--s-text); }
    .amount-paid { color:#15803d; }
    .amount-pending { color:#a16207; }
    .amount-overdue { color:#dc2626; }

    .overdue-banner {
        background:linear-gradient(135deg,#fee2e2,#fef9c3);
        border:1px solid #fca5a5; border-radius:var(--s-radius);
        padding:1rem 1.25rem; margin-bottom:1.5rem;
        display:flex; align-items:center; gap:0.85rem;
    }
    .overdue-banner i { font-size:1.4rem; color:#dc2626; flex-shrink:0; }
    .overdue-banner-title { font-weight:600; color:#991b1b; font-size:0.9rem; margin-bottom:0.1rem; }
    .overdue-banner-sub   { font-size:0.8rem; color:#b91c1c; }

    .count-badge { background:#e0e7ff; color:#4f46e5; font-size:0.75rem; font-weight:600; padding:0.2rem 0.6rem; border-radius:2rem; }

    .filter-bar { display:flex; align-items:center; gap:0.5rem; flex-wrap:wrap; }
    .filter-btn { padding:0.3rem 0.8rem; border-radius:2rem; font-size:0.78rem; font-weight:600; border:1px solid var(--s-border); color:var(--s-muted); background:white; cursor:pointer; transition:all 0.15s; text-decoration:none; }
    .filter-btn:hover { border-color:var(--s-accent); color:var(--s-accent); }
    .filter-btn.active { background:var(--s-accent); color:white; border-color:var(--s-accent); }

    .sp-empty { text-align:center; padding:4rem 2rem; color:var(--s-muted); }
    .sp-empty i { font-size:2.8rem; opacity:0.3; display:block; margin-bottom:1rem; }
    .sp-empty p { font-size:0.9rem; margin-bottom:0; }

    .summary-row { background:var(--s-bg); border-top:2px solid var(--s-border); }
    .summary-row td { padding:0.85rem 1.25rem; font-weight:600; color:var(--s-text); font-size:0.875rem; }

    code.ref { background:#f1f5f9; color:#475569; padding:0.15rem 0.45rem; border-radius:0.3rem; font-size:0.78rem; }
</style>
@endpush

@section('content')

<div class="sp-header">
    <div>
        <h1><i class="fas fa-money-bill-wave me-2"></i>Payments</h1>
        <p>Your payment history and outstanding balances</p>
    </div>
</div>

@php
    $totalPaid    = $payments->where('status','completed')->sum('amount');
    $totalPending = $payments->where('status','pending')->sum('amount');
    $totalOverdue = $payments->where('status','overdue')->sum('amount');
    $countOverdue = $payments->where('status','overdue')->count();
@endphp

<div class="row mb-4 g-3">
    <div class="col-6 col-md-3">
        <div class="sp-stat-card">
            <div class="sp-stat-inner stat-green">
                <div>
                    <p class="sp-stat-value">${{ number_format($totalPaid, 0) }}</p>
                    <p class="sp-stat-label">Total Paid</p>
                </div>
                <i class="fas fa-check-circle sp-stat-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="sp-stat-card">
            <div class="sp-stat-inner stat-amber">
                <div>
                    <p class="sp-stat-value">${{ number_format($totalPending, 0) }}</p>
                    <p class="sp-stat-label">Pending</p>
                </div>
                <i class="fas fa-clock sp-stat-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="sp-stat-card">
            <div class="sp-stat-inner stat-red">
                <div>
                    <p class="sp-stat-value">${{ number_format($totalOverdue, 0) }}</p>
                    <p class="sp-stat-label">Overdue</p>
                </div>
                <i class="fas fa-exclamation-circle sp-stat-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="sp-stat-card">
            <div class="sp-stat-inner stat-blue">
                <div>
                    <p class="sp-stat-value">{{ $payments->count() }}</p>
                    <p class="sp-stat-label">Total Records</p>
                </div>
                <i class="fas fa-receipt sp-stat-icon"></i>
            </div>
        </div>
    </div>
</div>

@if($countOverdue > 0)
<div class="overdue-banner">
    <i class="fas fa-exclamation-triangle"></i>
    <div>
        <div class="overdue-banner-title">You have {{ $countOverdue }} overdue payment{{ $countOverdue > 1 ? 's' : '' }}</div>
        <div class="overdue-banner-sub">Total outstanding: ${{ number_format($totalOverdue, 2) }} — please contact management to settle.</div>
    </div>
</div>
@endif

<div class="sp-card">
    <div class="sp-card-header">
        <h5>Payment History <span class="count-badge ms-2">{{ $payments->count() }}</span></h5>
        <div class="filter-bar">
            <a href="{{ route('student.payments') }}" class="filter-btn {{ !request('status') ? 'active' : '' }}">All</a>
            <a href="{{ route('student.payments', ['status' => 'completed']) }}" class="filter-btn {{ request('status') == 'completed' ? 'active' : '' }}">Paid</a>
            <a href="{{ route('student.payments', ['status' => 'pending']) }}"   class="filter-btn {{ request('status') == 'pending'   ? 'active' : '' }}">Pending</a>
            <a href="{{ route('student.payments', ['status' => 'overdue']) }}"   class="filter-btn {{ request('status') == 'overdue'   ? 'active' : '' }}">Overdue</a>
        </div>
    </div>

    @if($payments->count() > 0)
    <div class="table-responsive">
        <table class="table sp-table">
            <thead>
                <tr>
                    <th>Reference</th>
                    <th>Type</th>
                    <th>Amount</th>
                    <th>Due Date</th>
                    <th>Paid Date</th>
                    <th>Method</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($payments->sortByDesc('created_at') as $payment)
                @php
                    $badgeClass = match($payment->status) {
                        'completed' => 'sp-badge-success',
                        'pending'   => 'sp-badge-warning',
                        'overdue'   => 'sp-badge-danger',
                        'cancelled' => 'sp-badge-muted',
                        default     => 'sp-badge-muted'
                    };
                    $amountClass = match($payment->status) {
                        'completed' => 'amount-paid',
                        'overdue'   => 'amount-overdue',
                        default     => 'amount-pending'
                    };
                    $isOverdue = $payment->status == 'overdue';
                @endphp
                <tr class="{{ $isOverdue ? 'overdue-row' : '' }}">
                    <td><code class="ref">#{{ str_pad($payment->id, 5, '0', STR_PAD_LEFT) }}</code></td>
                    <td>
                        <span class="type-chip">
                            <i class="fas fa-{{ $payment->type == 'rent' ? 'home' : ($payment->type == 'deposit' ? 'shield-alt' : 'file-invoice') }}"></i>
                            {{ ucfirst($payment->type) }}
                        </span>
                    </td>
                    <td class="amount-cell {{ $amountClass }}">${{ number_format($payment->amount, 2) }}</td>
                    <td style="color:var(--s-muted); font-size:0.82rem;">
                        {{ $payment->due_date ? $payment->due_date->format('M d, Y') : '—' }}
                    </td>
                    <td style="color:var(--s-muted); font-size:0.82rem;">
                        {{ $payment->paid_date ? $payment->paid_date->format('M d, Y') : '—' }}
                    </td>
                    <td style="color:var(--s-muted); font-size:0.82rem;">
                        {{ $payment->payment_method ? ucfirst(str_replace('_',' ',$payment->payment_method)) : '—' }}
                    </td>
                    <td><span class="sp-badge {{ $badgeClass }}">{{ ucfirst($payment->status) }}</span></td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="summary-row">
                    <td colspan="2">Total Paid</td>
                    <td class="amount-paid">${{ number_format($totalPaid, 2) }}</td>
                    <td colspan="4"></td>
                </tr>
            </tfoot>
        </table>
    </div>
    @else
    <div class="sp-empty">
        <i class="fas fa-receipt"></i>
        <p>No payment records found.</p>
    </div>
    @endif
</div>
@endsection