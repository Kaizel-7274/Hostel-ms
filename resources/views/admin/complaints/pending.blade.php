@extends('layouts.admin')

@section('title', 'Pending Complaints')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="mb-0"><i class="fas fa-clock text-warning"></i> Pending Complaints</h1>
        <p class="text-muted mb-0">Complaints awaiting review or resolution</p>
    </div>
    <a href="{{ route('admin.complaints.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-list"></i> All Complaints
    </a>
</div>

<div class="row mb-4">
    <div class="col-md-6">
        <div class="card bg-warning text-white">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h3>{{ $pendingCount }}</h3>
                    <p class="mb-0">Awaiting Review</p>
                </div>
                <i class="fas fa-clock fa-3x opacity-75"></i>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card bg-info text-white">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h3>{{ $underReviewCount }}</h3>
                    <p class="mb-0">Under Review</p>
                </div>
                <i class="fas fa-search fa-3x opacity-75"></i>
            </div>
        </div>
    </div>
</div>

@if($complaints->count() > 0)
    <div class="row">
        @foreach($complaints as $complaint)
        @php
            $catBadge = match($complaint->category) {
                'noise'       => 'warning',
                'cleanliness' => 'info',
                'facilities'  => 'primary',
                'safety'      => 'danger',
                'harassment'  => 'dark',
                default       => 'secondary',
            };
            $statusBadge = match($complaint->status) {
                'pending'      => 'warning',
                'under_review' => 'info',
                default        => 'secondary',
            };
            $daysOld = $complaint->complaint_date->diffInDays(now());
        @endphp
        <div class="col-md-6 mb-4">
            <div class="card h-100 border-start border-4 border-{{ $catBadge }}">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="badge bg-{{ $catBadge }}">{{ ucfirst($complaint->category) }}</span>
                        <span class="badge bg-{{ $statusBadge }}">
                            {{ ucfirst(str_replace('_', ' ', $complaint->status)) }}
                        </span>
                    </div>

                    <h6 class="fw-bold mb-3">{{ $complaint->title }}</h6>

                    <div class="row mb-3">
                        <div class="col-6">
                            <small class="text-muted"><i class="fas fa-user"></i> Student</small>
                            <p class="mb-0 fw-semibold">{{ $complaint->student->user->name }}</p>
                            <small class="text-muted">{{ $complaint->student->student_id }}</small>
                        </div>
                        <div class="col-6">
                            <small class="text-muted"><i class="fas fa-calendar"></i> Filed</small>
                            <p class="mb-0">{{ $complaint->complaint_date->format('M d, Y') }}</p>
                            <small class="text-{{ $daysOld > 5 ? 'danger' : 'muted' }}">
                                {{ $daysOld }} day(s) ago
                            </small>
                        </div>
                    </div>

                    <p class="text-muted small mb-3 border-start ps-2">
                        {{ Str::limit($complaint->description, 120) }}
                    </p>

                    <form action="{{ route('admin.complaints.respond', $complaint) }}" method="POST" class="mb-3">
                        @csrf @method('PATCH')
                        <div class="input-group input-group-sm">
                            <input type="text" name="admin_response" class="form-control"
                                   placeholder="Quick response...">
                            <button type="submit" class="btn btn-outline-primary">
                                <i class="fas fa-reply"></i>
                            </button>
                        </div>
                    </form>

                    <div class="d-flex gap-2">
                        @if($complaint->status == 'pending')
                        <form action="{{ route('admin.complaints.updateStatus', $complaint) }}"
                              method="POST" class="flex-fill">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="under_review">
                            <button type="submit" class="btn btn-info btn-sm w-100">
                                <i class="fas fa-search"></i> Review
                            </button>
                        </form>
                        @endif

                        <form action="{{ route('admin.complaints.updateStatus', $complaint) }}"
                              method="POST" class="flex-fill">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="resolved">
                            <button type="submit" class="btn btn-success btn-sm w-100"
                                    onclick="return confirm('Mark as resolved?')">
                                <i class="fas fa-check"></i> Resolve
                            </button>
                        </form>

                        <form action="{{ route('admin.complaints.updateStatus', $complaint) }}"
                              method="POST">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="dismissed">
                            <button type="submit" class="btn btn-outline-secondary btn-sm"
                                    onclick="return confirm('Dismiss this complaint?')"
                                    title="Dismiss">
                                <i class="fas fa-times"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    <div>{{ $complaints->links() }}</div>
@else
    <div class="text-center py-5">
        <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
        <h5 class="text-success">No pending complaints!</h5>
        <p class="text-muted">All complaints have been addressed.</p>
    </div>
@endif
@endsection