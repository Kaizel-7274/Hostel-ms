@extends('layouts.student')

@section('title', 'Notices')

@push('styles')
<style>
    :root {
        --s-accent:#0d9488; --s-accent-light:#ccfbf1; --s-accent-dark:#0f766e;
        --s-text:#1e293b; --s-muted:#64748b; --s-border:#e2e8f0;
        --s-bg:#f8fafc; --s-radius:0.75rem; --s-shadow:0 1px 4px rgba(0,0,0,0.06);
    }
    .sp-header { background:linear-gradient(135deg,#0f2027 0%,#203a43 50%,#2c5364 100%); border-radius:var(--s-radius); padding:1.5rem 2rem; margin-bottom:1.75rem; color:white; }
    .sp-header h1 { font-size:1.5rem; font-weight:700; margin:0 0 0.2rem; }
    .sp-header p  { margin:0; opacity:0.6; font-size:0.85rem; }

    .filter-bar { display:flex; align-items:center; gap:0.5rem; flex-wrap:wrap; margin-bottom:1.75rem; }
    .filter-btn { padding:0.35rem 0.9rem; border-radius:2rem; font-size:0.8rem; font-weight:600; text-decoration:none; border:1px solid var(--s-border); color:var(--s-muted); background:white; transition:all 0.15s; }
    .filter-btn:hover { border-color:var(--s-accent); color:var(--s-accent); }
    .filter-btn.active { background:var(--s-accent); color:white; border-color:var(--s-accent); }

    .pinned-section { margin-bottom:2rem; }
    .pinned-label { font-size:0.78rem; font-weight:700; color:var(--s-muted); text-transform:uppercase; letter-spacing:0.5px; margin-bottom:0.75rem; display:flex; align-items:center; gap:0.4rem; }
    .pinned-label i { color:#ef4444; }

    .pinned-card { border-radius:var(--s-radius); overflow:hidden; margin-bottom:1rem; box-shadow:var(--s-shadow); }
    .pinned-card-header { padding:0.85rem 1.25rem; color:white; display:flex; justify-content:space-between; align-items:center; }
    .pinned-card-body { background:white; padding:1.25rem; border:1px solid var(--s-border); border-top:none; border-radius:0 0 var(--s-radius) var(--s-radius); }
    .pinned-title { font-weight:600; color:var(--s-text); font-size:0.9rem; margin-bottom:0.5rem; }
    .pinned-content { font-size:0.85rem; color:var(--s-muted); }

    .notice-card { background:white; border-radius:var(--s-radius); border:1px solid var(--s-border); box-shadow:var(--s-shadow); overflow:hidden; height:100%; display:flex; flex-direction:column; transition:box-shadow 0.2s; }
    .notice-card:hover { box-shadow:0 4px 12px rgba(0,0,0,0.08); }
    .notice-card-header { padding:0.75rem 1.1rem; background:var(--s-bg); border-bottom:1px solid var(--s-border); display:flex; justify-content:space-between; align-items:center; }
    .notice-card-body { padding:1.1rem; flex:1; }
    .notice-card-footer { padding:0.65rem 1.1rem; background:var(--s-bg); border-top:1px solid var(--s-border); }
    .notice-title { font-weight:600; color:var(--s-text); font-size:0.875rem; margin-bottom:0.5rem; }
    .notice-content { font-size:0.82rem; color:var(--s-muted); }

    .sp-badge { padding:0.25rem 0.6rem; border-radius:2rem; font-size:0.73rem; font-weight:600; display:inline-block; }
    .badge-general     { background:#eff6ff; color:#1d4ed8; }
    .badge-maintenance { background:#e0f2fe; color:#0369a1; }
    .badge-payment     { background:#fef9c3; color:#a16207; }
    .badge-rules       { background:#1e293b; color:#f8fafc; }
    .badge-event       { background:#dcfce7; color:#15803d; }
    .badge-emergency   { background:#fee2e2; color:#dc2626; }

    .header-general     { background:linear-gradient(135deg,#3b82f6,#6366f1); }
    .header-maintenance { background:linear-gradient(135deg,#0ea5e9,#0d9488); }
    .header-payment     { background:linear-gradient(135deg,#f59e0b,#ef4444); }
    .header-rules       { background:linear-gradient(135deg,#334155,#1e293b); }
    .header-event       { background:linear-gradient(135deg,#22c55e,#0d9488); }
    .header-emergency   { background:linear-gradient(135deg,#ef4444,#7c3aed); }

    .new-dot { display:inline-block; width:7px; height:7px; background:#ef4444; border-radius:50%; margin-right:0.25rem; }
    .expiry-note { font-size:0.75rem; }
    .expiry-note.expired { color:#ef4444; }
    .expiry-note.valid   { color:var(--s-muted); }

    .read-more-btn { background:none; border:none; color:var(--s-accent); font-size:0.78rem; font-weight:600; cursor:pointer; padding:0; }
    .read-more-btn:hover { color:var(--s-accent-dark); }

    .sp-empty { text-align:center; padding:4rem 2rem; color:var(--s-muted); background:white; border-radius:var(--s-radius); border:1px solid var(--s-border); }
    .sp-empty i { font-size:2.8rem; opacity:0.3; display:block; margin-bottom:1rem; }
    .sp-empty h5 { color:var(--s-muted); font-size:1rem; margin-bottom:0.5rem; }
    .sp-empty p  { font-size:0.85rem; }
</style>
@endpush

@section('content')

<div class="sp-header">
    <h1><i class="fas fa-bullhorn me-2"></i>Notices</h1>
    <p>Announcements from hostel management</p>
</div>

<div class="filter-bar">
    <a href="{{ route('notices.public') }}" class="filter-btn {{ !request('category') ? 'active' : '' }}">All</a>
    @foreach(['general','maintenance','payment','rules','event','emergency'] as $cat)
        <a href="{{ route('notices.public', ['category' => $cat]) }}"
           class="filter-btn {{ request('category') == $cat ? 'active' : '' }}">
            {{ ucfirst($cat) }}
        </a>
    @endforeach
</div>

@php $pinned = $notices->where('is_pinned', true); @endphp
@if($pinned->count() > 0)
<div class="pinned-section">
    <div class="pinned-label"><i class="fas fa-thumbtack"></i> Pinned Announcements</div>
    @foreach($pinned as $notice)
    @php
        $hdrClass = 'header-'.($notice->category ?? 'general');
        $badgeClass = 'badge-'.($notice->category ?? 'general');
    @endphp
    <div class="pinned-card">
        <div class="pinned-card-header {{ $hdrClass }}">
            <div style="display:flex; align-items:center; gap:0.5rem;">
                <span class="sp-badge" style="background:rgba(255,255,255,0.2); color:white;">{{ ucfirst($notice->category) }}</span>
                <span style="font-size:0.78rem; opacity:0.8;"><i class="fas fa-thumbtack me-1"></i>Pinned</span>
            </div>
            <small style="opacity:0.75;">{{ $notice->created_at->format('M d, Y') }}</small>
        </div>
        <div class="pinned-card-body">
            <div class="pinned-title">{{ $notice->title }}</div>
            <div class="pinned-content">{{ $notice->content }}</div>
            @if($notice->expires_at)
                <div class="expiry-note mt-2 {{ now()->gt($notice->expires_at) ? 'expired' : 'valid' }}">
                    <i class="fas fa-clock me-1"></i>
                    {{ now()->gt($notice->expires_at) ? 'Expired' : 'Valid until' }} {{ $notice->expires_at->format('M d, Y') }}
                </div>
            @endif
        </div>
    </div>
    @endforeach
</div>
@endif

@php $unpinned = $notices->where('is_pinned', false); @endphp
@if($unpinned->count() > 0)
    <div class="row g-3">
        @foreach($unpinned->sortByDesc('created_at') as $notice)
        @php
            $badgeClass = 'badge-'.($notice->category ?? 'general');
            $isNew = $notice->created_at->gt(now()->subDays(3));
        @endphp
        <div class="col-md-6 col-lg-4">
            <div class="notice-card">
                <div class="notice-card-header">
                    <span class="sp-badge {{ $badgeClass }}">{{ ucfirst($notice->category) }}</span>
                    <div style="display:flex; align-items:center; gap:0.5rem;">
                        @if($isNew)<span><span class="new-dot"></span><span style="font-size:0.72rem; font-weight:700; color:#ef4444;">NEW</span></span>@endif
                        <small style="color:var(--s-muted); font-size:0.75rem;">{{ $notice->created_at->format('M d, Y') }}</small>
                    </div>
                </div>
                <div class="notice-card-body">
                    <div class="notice-title">{{ $notice->title }}</div>
                    <div class="notice-content">{{ Str::limit($notice->content, 180) }}</div>
                    @if(strlen($notice->content) > 180)
                        <button class="read-more-btn mt-2" type="button" data-bs-toggle="collapse" data-bs-target="#notice-{{ $notice->id }}">
                            Read more <i class="fas fa-chevron-down" style="font-size:0.65rem;"></i>
                        </button>
                        <div class="collapse" id="notice-{{ $notice->id }}">
                            <div class="notice-content mt-2">{{ $notice->content }}</div>
                        </div>
                    @endif
                </div>
                @if($notice->expires_at)
                <div class="notice-card-footer">
                    <div class="expiry-note {{ now()->gt($notice->expires_at) ? 'expired' : 'valid' }}">
                        <i class="fas fa-clock me-1"></i>
                        {{ now()->gt($notice->expires_at) ? 'Expired' : 'Expires' }} {{ $notice->expires_at->format('M d, Y') }}
                    </div>
                </div>
                @endif
            </div>
        </div>
        @endforeach
    </div>
@elseif($pinned->count() == 0)
    <div class="sp-empty">
        <i class="fas fa-bullhorn"></i>
        <h5>No notices yet</h5>
        <p>Management has not posted any announcements.</p>
    </div>
@endif

@if($notices->hasPages())
    <div class="mt-3">{{ $notices->withQueryString()->links() }}</div>
@endif
@endsection