@extends('layouts.admin')
@section('title', 'Complaints')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="mb-0"><i class="fas fa-comment-dots text-primary"></i> Complaints</h1>
        <p class="text-muted mb-0">Manage all student complaints</p>
    </div>
    {{-- FIX #46 — route now resolves correctly (registered before resource) --}}
    <a href="{{ route('admin.complaints.pending') }}" class="btn btn-warning">
        <i class="fas fa-clock"></i> View Pending
    </a>
</div>

{{-- Summary Cards --}}
<div class="row mb-4">
    @foreach([
        ['key'=>'pending',      'label'=>'Pending',      'color'=>'warning'],
        ['key'=>'under_review', 'label'=>'Under Review',  'color'=>'info'],
        ['key'=>'resolved',     'label'=>'Resolved',      'color'=>'success'],
        ['key'=>'total',        'label'=>'Total',          'color'=>'secondary'],
    ] as $card)
    <div class="col-md-3">
        <div class="card bg-{{ $card['color'] }} text-white">
            <div class="card-body text-center">
                <h4>{{ $stats[$card['key']] }}</h4>
                <p class="mb-0">{{ $card['label'] }}</p>
            </div>
        </div>
    </div>
    @endforeach
</div>

{{-- Filters --}}
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.complaints.index') }}">
            <div class="row g-2">
                <div class="col-md-3">
                    <input type="text" name="search" class="form-control"
                           placeholder="Student name or subject..."
                           value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <select name="status" class="form-select">
                        <option value="">All Status</option>
                        @foreach(['pending','under_review','resolved','dismissed'] as $s)
                            <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>
                                {{ ucfirst(str_replace('_',' ',$s)) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="category" class="form-select">
                        <option value="">All Categories</option>
                        @foreach(['noise','cleanliness','facilities','safety','harassment','staff','other'] as $c)
                            <option value="{{ $c }}" {{ request('category') === $c ? 'selected' : '' }}>
                                {{ ucfirst($c) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-outline-primary w-100">
                        <i class="fas fa-search"></i> Filter
                    </button>
                </div>
                <div class="col-md-2">
                    <a href="{{ route('admin.complaints.index') }}" class="btn btn-outline-secondary w-100">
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
        <h5 class="mb-0">All Complaints
            <span class="badge bg-secondary ms-2">{{ $complaints->total() }}</span>
        </h5>
    </div>
    <div class="card-body p-0">
        @if($complaints->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th><th>Student</th><th>Category</th>
                        <th>Subject</th><th>Status</th><th>Filed On</th><th>Actions</th>
                    </tr>
                </thead>
                <tbody>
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
                            'resolved'     => 'success',
                            'dismissed'    => 'secondary',
                            default        => 'secondary',
                        };
                    @endphp
                    <tr>
                        <td>{{ $complaint->id }}</td>
                        <td>
                            <div class="fw-semibold">{{ $complaint->student->user->name }}</div>
                            <small class="text-muted">{{ $complaint->student->student_id }}</small>
                        </td>
                        <td><span class="badge bg-{{ $catBadge }}">{{ ucfirst($complaint->category) }}</span></td>
                        <td>{{ Str::limit($complaint->title, 35) }}</td>
                        <td>
                            <span class="badge bg-{{ $statusBadge }}">
                                {{ ucfirst(str_replace('_',' ',$complaint->status)) }}
                            </span>
                        </td>
                        <td>{{ $complaint->complaint_date->format('M d, Y') }}</td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <button type="button" class="btn btn-outline-info"
                                        data-bs-toggle="modal"
                                        data-bs-target="#complaintModal{{ $complaint->id }}"
                                        title="View">
                                    <i class="fas fa-eye"></i>
                                </button>
                                @if($complaint->status === 'pending')
                                {{-- FIX #32 — updateStatus() now exists in controller and route is registered --}}
                                <form action="{{ route('admin.complaints.updateStatus', $complaint) }}"
                                      method="POST" class="d-inline">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="status" value="under_review">
                                    <button type="submit" class="btn btn-outline-primary" title="Mark Under Review">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </form>
                                @endif
                                @if(in_array($complaint->status, ['pending','under_review']))
                                <form action="{{ route('admin.complaints.updateStatus', $complaint) }}"
                                      method="POST" class="d-inline">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="status" value="resolved">
                                    <button type="submit" class="btn btn-outline-success"
                                            onclick="return confirm('Mark as resolved?')" title="Resolve">
                                        <i class="fas fa-check"></i>
                                    </button>
                                </form>
                                @endif
                            </div>

                            {{-- Detail Modal --}}
                            <div class="modal fade" id="complaintModal{{ $complaint->id }}" tabindex="-1">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">
                                                <i class="fas fa-comment-dots"></i>
                                                Complaint #{{ $complaint->id }}
                                            </h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="row mb-3">
                                                <div class="col-md-6">
                                                    <table class="table table-sm">
                                                        <tr><th>Student</th><td>{{ $complaint->student->user->name }}</td></tr>
                                                        <tr><th>Student ID</th><td>{{ $complaint->student->student_id }}</td></tr>
                                                        <tr><th>Category</th>
                                                            <td><span class="badge bg-{{ $catBadge }}">{{ ucfirst($complaint->category) }}</span></td>
                                                        </tr>
                                                    </table>
                                                </div>
                                                <div class="col-md-6">
                                                    <table class="table table-sm">
                                                        <tr><th>Filed On</th><td>{{ $complaint->complaint_date->format('M d, Y') }}</td></tr>
                                                        <tr><th>Status</th>
                                                            <td><span class="badge bg-{{ $statusBadge }}">
                                                                {{ ucfirst(str_replace('_',' ',$complaint->status)) }}
                                                            </span></td>
                                                        </tr>
                                                        @if($complaint->resolved_date)
                                                        <tr><th>Resolved</th><td>{{ $complaint->resolved_date->format('M d, Y') }}</td></tr>
                                                        @endif
                                                    </table>
                                                </div>
                                            </div>
                                            <h6>Subject: {{ $complaint->title }}</h6>
                                            <p>{{ $complaint->description }}</p>

                                            {{-- FIX #10 — admin_response is now in $fillable so this
                                                 actually displays saved responses --}}
                                            @if($complaint->admin_response)
                                            <div class="alert alert-info">
                                                <strong>Admin Response:</strong>
                                                <p class="mb-0">{{ $complaint->admin_response }}</p>
                                            </div>
                                            @endif

                                            {{-- FIX #33 — respond() now exists and route is registered --}}
                                            @if(!in_array($complaint->status, ['resolved','dismissed']))
                                            <form action="{{ route('admin.complaints.respond', $complaint) }}"
                                                  method="POST">
                                                @csrf @method('PATCH')
                                                <div class="mb-3">
                                                    <label class="form-label">Add Response</label>
                                                    <textarea name="admin_response" rows="3"
                                                              class="form-control"
                                                              placeholder="Write your response..."></textarea>
                                                </div>
                                                <button type="submit" class="btn btn-primary btn-sm">
                                                    <i class="fas fa-reply"></i> Send Response
                                                </button>
                                            </form>
                                            @endif
                                        </div>
                                        <div class="modal-footer">
                                            <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-3 py-2">{{ $complaints->withQueryString()->links() }}</div>
        @else
        <div class="text-center py-5">
            <i class="fas fa-comment-slash fa-3x text-muted mb-3"></i>
            <p class="text-muted">No complaints found.</p>
        </div>
        @endif
    </div>
</div>
@endsection