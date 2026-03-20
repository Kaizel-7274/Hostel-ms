@extends('layouts.student')

@section('title', 'Notices')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="mb-0"><i class="fas fa-bullhorn text-primary"></i> Notices</h1>
        <p class="text-muted mb-0">Announcements from hostel management</p>
    </div>
</div>

{{-- Pinned Notices --}}
@php $pinned = $notices->where('is_pinned', true); @endphp
@if($pinned->count() > 0)
<div class="mb-4">
    <h5 class="text-muted mb-3"><i class="fas fa-thumbtack text-danger"></i> Pinned</h5>
    @foreach($pinned as $notice)
    @php
        $categoryColor = match($notice->category) {
            'emergency'   => 'danger',
            'payment'     => 'warning',
            'maintenance' => 'info',
            'rules'       => 'dark',
            'event'       => 'success',
            default       => 'primary'
        };
        $categoryIcon = match($notice->category) {
            'emergency'   => 'fa-exclamation-triangle',
            'payment'     => 'fa-money-bill-wave',
            'maintenance' => 'fa-tools',
            'rules'       => 'fa-gavel',
            'event'       => 'fa-calendar',
            default       => 'fa-bullhorn'
        };
    @endphp
    <div class="card border-{{ $categoryColor }} border-2 mb-3">
        <div class="card-header bg-{{ $categoryColor }} text-white d-flex justify-content-between align-items-center">
            <div>
                <i class="fas {{ $categoryIcon }}"></i>
                <strong class="ms-1">{{ ucfirst($notice->category) }}</strong>
                <span class="badge bg-white text-{{ $categoryColor }} ms-2">
                    <i class="fas fa-thumbtack"></i> Pinned
                </span>
            </div>
            <small class="opacity-75">{{ $notice->created_at->format('M d, Y') }}</small>
        </div>
        <div class="card-body">
            <h5>{{ $notice->title }}</h5>
            <p class="mb-0">{{ $notice->content }}</p>
            @if($notice->expires_at)
            <div class="mt-2">
                <small class="text-{{ now()->gt($notice->expires_at) ? 'danger' : 'muted' }}">
                    <i class="fas fa-clock"></i>
                    Valid until {{ $notice->expires_at->format('M d, Y') }}
                </small>
            </div>
            @endif
        </div>
    </div>
    @endforeach
</div>
@endif

{{-- Category Filter --}}
<div class="d-flex gap-2 flex-wrap mb-4">
    <a href="{{ route('notices.public') }}"
       class="btn {{ !request('category') ? 'btn-primary' : 'btn-outline-primary' }} btn-sm">
        All
    </a>
    @foreach(['general','maintenance','payment','rules','event','emergency'] as $cat)
    <a href="{{ route('notices.public', ['category' => $cat]) }}"
       class="btn btn-outline-secondary btn-sm {{ request('category') == $cat ? 'active' : '' }}">
        {{ ucfirst($cat) }}
    </a>
    @endforeach
</div>

{{-- All Notices --}}
@php $unpinned = $notices->where('is_pinned', false); @endphp
@if($unpinned->count() > 0)
    <div class="row">
        @foreach($unpinned->sortByDesc('created_at') as $notice)
        @php
            $categoryColor = match($notice->category) {
                'emergency'   => 'danger',
                'payment'     => 'warning',
                'maintenance' => 'info',
                'rules'       => 'dark',
                'event'       => 'success',
                default       => 'primary'
            };
            $categoryIcon = match($notice->category) {
                'emergency'   => 'fa-exclamation-triangle',
                'payment'     => 'fa-money-bill-wave',
                'maintenance' => 'fa-tools',
                'rules'       => 'fa-gavel',
                'event'       => 'fa-calendar',
                default       => 'fa-bullhorn'
            };
            $isNew = $notice->created_at->gt(now()->subDays(3));
        @endphp
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span class="badge bg-{{ $categoryColor }}">
                        <i class="fas {{ $categoryIcon }}"></i>
                        {{ ucfirst($notice->category) }}
                    </span>
                    <div class="d-flex align-items-center gap-2">
                        @if($isNew)
                            <span class="badge bg-danger">NEW</span>
                        @endif
                        <small class="text-muted">{{ $notice->created_at->format('M d, Y') }}</small>
                    </div>
                </div>
                <div class="card-body">
                    <h6 class="fw-bold">{{ $notice->title }}</h6>
                    <p class="text-muted small">{{ Str::limit($notice->content, 200) }}</p>

                    @if(strlen($notice->content) > 200)
                    <button class="btn btn-sm btn-link p-0"
                            type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#notice-{{ $notice->id }}">
                        Read more
                    </button>
                    <div class="collapse mt-2" id="notice-{{ $notice->id }}">
                        <p class="text-muted small">{{ $notice->content }}</p>
                    </div>
                    @endif
                </div>

                @if($notice->expires_at)
                <div class="card-footer">
                    <small class="text-{{ now()->gt($notice->expires_at) ? 'danger' : 'muted' }}">
                        <i class="fas fa-clock"></i>
                        {{ now()->gt($notice->expires_at) ? 'Expired' : 'Expires' }}
                        {{ $notice->expires_at->format('M d, Y') }}
                    </small>
                </div>
                @endif
            </div>
        </div>
        @endforeach
    </div>
@elseif($pinned->count() == 0)
    <div class="text-center py-5">
        <i class="fas fa-bullhorn fa-3x text-muted mb-3"></i>
        <h5 class="text-muted">No notices yet</h5>
        <p class="text-muted">Management has not posted any announcements.</p>
    </div>
@endif

@if($notices->hasPages())
    {{ $notices->withQueryString()->links() }}
@endif
@endsection