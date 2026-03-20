@extends('layouts.student')

@section('title', 'My Complaints')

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

    .complaint-card { background:white; border-radius:var(--s-radius); border:1px solid var(--s-border); box-shadow:var(--s-shadow); margin-bottom:1rem; overflow:hidden; }
    .complaint-card-body { padding:1.25rem; }
    .complaint-title { font-weight:600; color:var(--s-text); font-size:0.9rem; margin-bottom:0.5rem; }
    .complaint-desc  { font-size:0.82rem; color:var(--s-muted); }

    .status-border-pending      { border-left:4px solid #f59e0b; }
    .status-border-under-review { border-left:4px solid #0ea5e9; }
    .status-border-resolved     { border-left:4px solid #22c55e; }
    .status-border-dismissed    { border-left:4px solid #94a3b8; }

    .sp-badge { padding:0.28rem 0.65rem; border-radius:2rem; font-size:0.74rem; font-weight:600; display:inline-block; }
    .sp-badge-success { background:#dcfce7; color:#15803d; }
    .sp-badge-warning { background:#fef9c3; color:#a16207; }
    .sp-badge-danger  { background:#fee2e2; color:#dc2626; }
    .sp-badge-info    { background:#e0f2fe; color:#0369a1; }
    .sp-badge-muted   { background:#f1f5f9; color:#64748b; }
    .sp-badge-dark    { background:#1e293b; color:#f8fafc; }
    .sp-badge-primary { background:#eff6ff; color:#1d4ed8; }

    .meta-chip { font-size:0.75rem; color:var(--s-muted); display:inline-flex; align-items:center; gap:0.3rem; }

    .collapse-trigger { background:none; border:1px solid var(--s-border); color:var(--s-muted); padding:0.3rem 0.75rem; border-radius:0.45rem; font-size:0.78rem; cursor:pointer; transition:all 0.15s; display:inline-flex; align-items:center; gap:0.3rem; }
    .collapse-trigger:hover { background:var(--s-bg); color:var(--s-text); }

    .admin-response  { background:#e0f2fe; color:#0369a1; border-radius:0.4rem; padding:0.75rem 1rem; font-size:0.82rem; margin-top:0.75rem; }
    .awaiting-note   { background:#f1f5f9; color:var(--s-muted); border-radius:0.4rem; padding:0.75rem 1rem; font-size:0.82rem; margin-top:0.75rem; }
    .resolved-badge  { background:#dcfce7; color:#15803d; border-radius:0.4rem; padding:0.4rem 0.75rem; font-size:0.78rem; display:inline-block; margin-bottom:0.5rem; }

    .sp-empty { text-align:center; padding:4rem 2rem; color:var(--s-muted); }
    .sp-empty i { font-size:2.8rem; opacity:0.3; display:block; margin-bottom:1rem; }
    .sp-empty p { font-size:0.9rem; margin-bottom:1.25rem; }
</style>
@endpush

@section('content')

<div class="sp-header">
    <div>
        <h1><i class="fas fa-comment-dots me-2"></i>My Complaints</h1>
        <p>Track complaints you have submitted</p>
    </div>
    <a href="{{ route('student.complaints.create') }}" class="sp-btn-primary">
        <i class="fas fa-plus"></i> File Complaint
    </a>
</div>

<div class="row mb-4 g-3">
    <div class="col-6 col-md-3">
        <div class="sp-stat-card">
            <div class="sp-stat-inner stat-amber">
                <div>
                    <p class="sp-stat-value">{{ $complaints->where('status','pending')->count() }}</p>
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
                    <p class="sp-stat-value">{{ $complaints->where('status','under_review')->count() }}</p>
                    <p class="sp-stat-label">Under Review</p>
                </div>
                <i class="fas fa-search sp-stat-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="sp-stat-card">
            <div class="sp-stat-inner stat-green">
                <div>
                    <p class="sp-stat-value">{{ $complaints->where('status','resolved')->count() }}</p>
                    <p class="sp-stat-label">Resolved</p>
                </div>
                <i class="fas fa-check-circle sp-stat-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="sp-stat-card">
            <div class="sp-stat-inner stat-slate">
                <div>
                    <p class="sp-stat-value">{{ $complaints->count() }}</p>
                    <p class="sp-stat-label">Total</p>
                </div>
                <i class="fas fa-list sp-stat-icon"></i>
            </div>
        </div>
    </div>
</div>

@if($complaints->count() > 0)
    @foreach($complaints->sortByDesc('complaint_date') as $complaint)
    @php
        $statusBadge = match($complaint->status) {
            'pending'      => 'sp-badge-warning',
            'under_review' => 'sp-badge-info',
            'resolved'     => 'sp-badge-success',
            'dismissed'    => 'sp-badge-muted',
            default        => 'sp-badge-muted'
        };
        $catBadge = match($complaint->category) {
            'noise'       => 'sp-badge-warning',
            'cleanliness' => 'sp-badge-info',
            'facilities'  => 'sp-badge-primary',
            'safety'      => 'sp-badge-danger',
            'harassment'  => 'sp-badge-dark',
            default       => 'sp-badge-muted'
        };
        $borderClass = 'status-border-'.str_replace('_','-',$complaint->status ?? 'dismissed');
    @endphp
    <div class="complaint-card {{ $borderClass }}">
        <div class="complaint-card-body">
            <div style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:0.5rem; margin-bottom:0.5rem;">
                <div>
                    <div style="display:flex; align-items:center; gap:0.5rem; flex-wrap:wrap; margin-bottom:0.35rem;">
                        <span class="sp-badge {{ $catBadge }}">{{ ucfirst($complaint->category) }}</span>
                        <span class="sp-badge {{ $statusBadge }}">{{ ucfirst(str_replace('_',' ',$complaint->status)) }}</span>
                        <span class="meta-chip"><i class="fas fa-calendar" style="color:var(--s-accent);"></i>{{ $complaint->complaint_date->format('M d, Y') }}</span>
                    </div>
                    <div class="complaint-title">{{ $complaint->title }}</div>
                </div>
                <button class="collapse-trigger" type="button" data-bs-toggle="collapse" data-bs-target="#complaint-{{ $complaint->id }}">
                    <i class="fas fa-chevron-down"></i> Details
                </button>
            </div>
            <p class="complaint-desc">{{ Str::limit($complaint->description, 150) }}</p>

            <div class="collapse" id="complaint-{{ $complaint->id }}">
                <hr style="border-color:var(--s-border); margin:0.75rem 0;">
                <p style="font-size:0.875rem; color:var(--s-text);">{{ $complaint->description }}</p>
                @if($complaint->status == 'resolved' && $complaint->resolved_date)
                    <div class="resolved-badge"><i class="fas fa-check-circle me-1"></i>Resolved {{ $complaint->resolved_date->format('M d, Y') }}</div>
                @endif
                @if($complaint->admin_response)
                    <div class="admin-response"><strong><i class="fas fa-reply me-1"></i>Admin Response:</strong><br>{{ $complaint->admin_response }}</div>
                @else
                    <div class="awaiting-note"><i class="fas fa-clock me-1"></i>Awaiting admin response</div>
                @endif
            </div>
        </div>
    </div>
    @endforeach
@else
    <div style="background:white; border-radius:var(--s-radius); border:1px solid var(--s-border); box-shadow:var(--s-shadow);">
        <div class="sp-empty">
            <i class="fas fa-comment-slash"></i>
            <p>No complaints filed yet.</p>
            <a href="{{ route('student.complaints.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus me-1"></i> File Complaint
            </a>
        </div>
    </div>
@endif
@endsection