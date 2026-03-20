@extends('layouts.student')

@section('title', 'Maintenance Requests')

@push('styles')
<style>
    :root {
        --s-accent:#0d9488; --s-accent-light:#ccfbf1; --s-accent-dark:#0f766e;
        --s-text:#1e293b; --s-muted:#64748b; --s-border:#e2e8f0;
        --s-bg:#f8fafc; --s-radius:0.75rem; --s-shadow:0 1px 4px rgba(0,0,0,0.06);
    }
    .sp-header { background:linear-gradient(135deg,#0f2027 0%,#203a43 50%,#2c5364 100%); border-radius:var(--s-radius); padding:1.5rem 2rem; margin-bottom:1.75rem; color:white; display:flex; justify-content:space-between; align-items:center; }
    .sp-header h1 { font-size:1.5rem; font-weight:700; margin:0 0 0.2rem; }
    .sp-header p  { margin:0; opacity:0.6; font-size:0.85rem; }
    .sp-btn-primary { background:rgba(255,255,255,0.15); border:1px solid rgba(255,255,255,0.25); color:white; padding:0.5rem 1.15rem; border-radius:0.55rem; font-size:0.85rem; font-weight:500; text-decoration:none; transition:all 0.2s; display:inline-flex; align-items:center; gap:0.4rem; }
    .sp-btn-primary:hover { background:rgba(255,255,255,0.25); color:white; }

    .sp-stat-card { background:white; border-radius:var(--s-radius); border:1px solid var(--s-border); box-shadow:var(--s-shadow); overflow:hidden; }
    .sp-stat-inner { padding:1rem 1.25rem; display:flex; justify-content:space-between; align-items:center; }
    .sp-stat-value { font-size:1.6rem; font-weight:700; line-height:1; margin:0; }
    .sp-stat-label { font-size:0.78rem; margin-top:0.15rem; font-weight:500; }
    .sp-stat-icon  { font-size:1.6rem; opacity:0.5; }

    .stat-amber { background:#fef9c3; color:#a16207; }
    .stat-blue  { background:#e0f2fe; color:#0369a1; }
    .stat-green { background:#dcfce7; color:#15803d; }
    .stat-slate { background:#f1f5f9; color:#475569; }

    .request-card { background:white; border-radius:var(--s-radius); border:1px solid var(--s-border); box-shadow:var(--s-shadow); margin-bottom:1rem; overflow:hidden; transition:box-shadow 0.2s; }
    .request-card:hover { box-shadow:0 4px 12px rgba(0,0,0,0.08); }
    .request-card-body { padding:1.25rem; }
    .request-card-footer { padding:0.75rem 1.25rem; background:var(--s-bg); border-top:1px solid var(--s-border); display:flex; justify-content:space-between; align-items:center; }

    .request-title { font-weight:600; color:var(--s-text); font-size:0.9rem; margin-bottom:0.5rem; }
    .request-meta  { display:flex; flex-wrap:wrap; gap:0.5rem; margin-bottom:0.75rem; }
    .request-desc  { font-size:0.82rem; color:var(--s-muted); border-left:3px solid var(--s-border); padding-left:0.75rem; margin:0; }

    .sp-badge { padding:0.28rem 0.65rem; border-radius:2rem; font-size:0.74rem; font-weight:600; display:inline-block; }
    .sp-badge-success { background:#dcfce7; color:#15803d; }
    .sp-badge-warning { background:#fef9c3; color:#a16207; }
    .sp-badge-danger  { background:#fee2e2; color:#dc2626; }
    .sp-badge-info    { background:#e0f2fe; color:#0369a1; }
    .sp-badge-muted   { background:#f1f5f9; color:#64748b; }

    .meta-chip { font-size:0.75rem; color:var(--s-muted); display:inline-flex; align-items:center; gap:0.3rem; }
    .meta-chip i { color:var(--s-accent); }

    .btn-cancel { background:none; border:1px solid #fca5a5; color:#dc2626; padding:0.3rem 0.75rem; border-radius:0.45rem; font-size:0.78rem; cursor:pointer; transition:all 0.15s; display:inline-flex; align-items:center; gap:0.3rem; }
    .btn-cancel:hover { background:#fee2e2; }

    .resolved-note { background:#dcfce7; color:#15803d; border-radius:0.4rem; padding:0.4rem 0.75rem; font-size:0.78rem; margin-top:0.75rem; }
    .admin-note    { background:#e0f2fe; color:#0369a1; border-radius:0.4rem; padding:0.4rem 0.75rem; font-size:0.78rem; margin-top:0.5rem; }

    .status-border-pending     { border-left:4px solid #f59e0b; }
    .status-border-in_progress { border-left:4px solid #0ea5e9; }
    .status-border-completed   { border-left:4px solid #22c55e; }
    .status-border-cancelled   { border-left:4px solid #94a3b8; }

    .sp-empty { text-align:center; padding:4rem 2rem; color:var(--s-muted); }
    .sp-empty i { font-size:2.8rem; opacity:0.3; display:block; margin-bottom:1rem; }
    .sp-empty p { font-size:0.9rem; margin-bottom:1.25rem; }
</style>
@endpush

@section('content')

<div class="sp-header">
    <div>
        <h1><i class="fas fa-tools me-2"></i>Maintenance Requests</h1>
        <p>Track your submitted maintenance requests</p>
    </div>
    <a href="{{ route('student.maintenance.create') }}" class="sp-btn-primary">
        <i class="fas fa-plus"></i> New Request
    </a>
</div>

<div class="row mb-4 g-3">
    <div class="col-6 col-md-3">
        <div class="sp-stat-card">
            <div class="sp-stat-inner stat-amber">
                <div>
                    <p class="sp-stat-value">{{ $requests->where('status','pending')->count() }}</p>
                    <p class="sp-stat-label">Pending</p>
                </div>
                <i class="fas fa-clock sp-stat-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="sp-stat-card">
            <div class="sp-stat-inner stat-blue">
                <div>
                    <p class="sp-stat-value">{{ $requests->where('status','in_progress')->count() }}</p>
                    <p class="sp-stat-label">In Progress</p>
                </div>
                <i class="fas fa-spinner sp-stat-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="sp-stat-card">
            <div class="sp-stat-inner stat-green">
                <div>
                    <p class="sp-stat-value">{{ $requests->where('status','completed')->count() }}</p>
                    <p class="sp-stat-label">Completed</p>
                </div>
                <i class="fas fa-check-circle sp-stat-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="sp-stat-card">
            <div class="sp-stat-inner stat-slate">
                <div>
                    <p class="sp-stat-value">{{ $requests->count() }}</p>
                    <p class="sp-stat-label">Total</p>
                </div>
                <i class="fas fa-list sp-stat-icon"></i>
            </div>
        </div>
    </div>
</div>

@if($requests->count() > 0)
    <div class="row">
        @foreach($requests->sortByDesc('created_at') as $request)
        @php
            $statusBadge = match($request->status) {
                'pending'     => 'sp-badge-warning',
                'in_progress' => 'sp-badge-info',
                'completed'   => 'sp-badge-success',
                'cancelled'   => 'sp-badge-muted',
                default       => 'sp-badge-muted'
            };
            $priorityBadge = match($request->priority) {
                'urgent' => 'sp-badge-danger',
                'high'   => 'sp-badge-warning',
                'medium' => 'sp-badge-info',
                default  => 'sp-badge-muted'
            };
            $borderClass = 'status-border-'.str_replace('_','-',$request->status ?? 'cancelled');
        @endphp
        <div class="col-md-6">
            <div class="request-card {{ $borderClass }}">
                <div class="request-card-body">
                    <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:0.5rem;">
                        <div class="request-title">{{ $request->title }}</div>
                        <span class="sp-badge {{ $statusBadge }} ms-2" style="flex-shrink:0;">
                            {{ ucfirst(str_replace('_',' ',$request->status)) }}
                        </span>
                    </div>
                    <div class="request-meta">
                        <span class="sp-badge {{ $priorityBadge }}">{{ ucfirst($request->priority) }}</span>
                        <span class="meta-chip"><i class="fas fa-tag"></i>{{ ucfirst($request->category ?? '—') }}</span>
                        <span class="meta-chip"><i class="fas fa-door-open"></i>{{ $request->room->room_number }}</span>
                        <span class="meta-chip"><i class="fas fa-calendar"></i>{{ $request->reported_date->format('M d, Y') }}</span>
                    </div>
                    <p class="request-desc">{{ Str::limit($request->description, 100) }}</p>
                    @if($request->status == 'completed' && $request->resolved_date)
                        <div class="resolved-note"><i class="fas fa-check-circle me-1"></i>Resolved {{ $request->resolved_date->format('M d, Y') }}</div>
                    @endif
                    @if($request->admin_notes)
                        <div class="admin-note"><strong>Admin:</strong> {{ $request->admin_notes }}</div>
                    @endif
                </div>
                <div class="request-card-footer">
                    <small style="color:var(--s-muted);">{{ $request->created_at->diffForHumans() }}</small>
                    @if($request->status == 'pending')
                        <form action="{{ route('student.maintenance.cancel',$request) }}" method="POST" onsubmit="return confirm('Cancel this request?')">
                            @csrf @method('PATCH')
                            <button type="submit" class="btn-cancel"><i class="fas fa-times"></i> Cancel</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>
@else
    <div style="background:white; border-radius:var(--s-radius); border:1px solid var(--s-border); box-shadow:var(--s-shadow);">
        <div class="sp-empty">
            <i class="fas fa-tools"></i>
            <p>No maintenance requests yet. Submit one if something needs fixing.</p>
            <a href="{{ route('student.maintenance.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus me-1"></i> Submit Request
            </a>
        </div>
    </div>
@endif
@endsection