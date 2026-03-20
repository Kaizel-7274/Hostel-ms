@extends('layouts.admin')

@section('title', 'Students')

@push('styles')
<style>
    .page-header {
        background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
        border-radius: 1rem;
        padding: 1.75rem 2rem;
        margin-bottom: 1.75rem;
        color: white;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .page-header h1 {
        font-size: 1.6rem;
        font-weight: 700;
        margin: 0 0 0.25rem;
        letter-spacing: -0.3px;
    }

    .page-header p {
        margin: 0;
        opacity: 0.65;
        font-size: 0.88rem;
    }

    .page-header .btn-add {
        background: rgba(255,255,255,0.15);
        border: 1px solid rgba(255,255,255,0.25);
        color: white;
        padding: 0.55rem 1.25rem;
        border-radius: 0.6rem;
        font-size: 0.88rem;
        font-weight: 500;
        transition: all 0.2s;
        white-space: nowrap;
        text-decoration: none;
    }

    .page-header .btn-add:hover {
        background: rgba(255,255,255,0.25);
        color: white;
    }

    .filter-card {
        background: white;
        border-radius: 0.75rem;
        border: 1px solid #e9ecef;
        box-shadow: 0 1px 4px rgba(0,0,0,0.05);
        padding: 1.25rem 1.5rem;
        margin-bottom: 1.5rem;
    }

    .filter-card .form-control,
    .filter-card .form-select {
        border: 1px solid #e2e8f0;
        border-radius: 0.5rem;
        font-size: 0.875rem;
        padding: 0.5rem 0.85rem;
        color: #374151;
        background-color: #f9fafb;
        transition: all 0.2s;
    }

    .filter-card .form-control:focus,
    .filter-card .form-select:focus {
        background: white;
        border-color: #6366f1;
        box-shadow: 0 0 0 3px rgba(99,102,241,0.1);
        outline: none;
    }

    .main-card {
        background: white;
        border-radius: 0.75rem;
        border: 1px solid #e9ecef;
        box-shadow: 0 1px 4px rgba(0,0,0,0.05);
        overflow: hidden;
    }

    .main-card-header {
        padding: 1rem 1.5rem;
        border-bottom: 1px solid #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: #fafbfc;
    }

    .main-card-header h5 {
        margin: 0;
        font-size: 0.95rem;
        font-weight: 600;
        color: #1e293b;
    }

    .students-table {
        font-size: 0.875rem;
        width: 100%;
        margin: 0;
    }

    .students-table thead th {
        background: #f8fafc;
        color: #64748b;
        font-weight: 600;
        font-size: 0.78rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 0.85rem 1.25rem;
        border-bottom: 1px solid #e9ecef;
        border-top: none;
        white-space: nowrap;
    }

    .students-table tbody tr {
        border-bottom: 1px solid #f1f5f9;
        transition: background 0.15s;
    }

    .students-table tbody tr:hover {
        background: #f8fafc;
    }

    .students-table tbody tr:last-child {
        border-bottom: none;
    }

    .students-table tbody td {
        padding: 0.9rem 1.25rem;
        vertical-align: middle;
        color: #374151;
    }

    .avatar {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: linear-gradient(135deg, #6366f1, #8b5cf6);
        color: white;
        font-size: 0.8rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .student-name {
        font-weight: 600;
        color: #1e293b;
        font-size: 0.875rem;
    }

    .student-email {
        font-size: 0.78rem;
        color: #94a3b8;
    }

    .student-id code {
        background: #f1f5f9;
        color: #475569;
        padding: 0.2rem 0.5rem;
        border-radius: 0.35rem;
        font-size: 0.78rem;
        font-family: 'Courier New', monospace;
    }

    .badge-status {
        padding: 0.3rem 0.7rem;
        border-radius: 2rem;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .badge-active    { background: #dcfce7; color: #15803d; }
    .badge-inactive  { background: #f1f5f9; color: #64748b; }
    .badge-suspended { background: #fee2e2; color: #dc2626; }

    .badge-room {
        background: #eff6ff;
        color: #2563eb;
        padding: 0.25rem 0.65rem;
        border-radius: 0.4rem;
        font-size: 0.8rem;
        font-weight: 600;
    }

    .actions-group {
        display: flex;
        gap: 0.35rem;
    }

    .btn-action {
        width: 32px;
        height: 32px;
        border-radius: 0.45rem;
        border: 1px solid #e2e8f0;
        background: white;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.75rem;
        transition: all 0.15s;
        cursor: pointer;
        text-decoration: none;
    }

    .btn-action.view   { color: #0ea5e9; }
    .btn-action.edit   { color: #f59e0b; }
    .btn-action.delete { color: #ef4444; }

    .btn-action.view:hover   { background: #e0f2fe; border-color: #7dd3fc; color: #0284c7; }
    .btn-action.edit:hover   { background: #fef3c7; border-color: #fcd34d; color: #d97706; }
    .btn-action.delete:hover { background: #fee2e2; border-color: #fca5a5; color: #dc2626; }

    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        color: #94a3b8;
    }

    .empty-state i {
        font-size: 3rem;
        margin-bottom: 1rem;
        opacity: 0.4;
        display: block;
    }

    .empty-state p {
        margin-bottom: 1.25rem;
        font-size: 0.9rem;
    }

    .pagination-wrapper {
        padding: 1rem 1.5rem;
        border-top: 1px solid #f1f5f9;
        background: #fafbfc;
    }

    .pagination-wrapper .pagination {
        margin: 0;
        font-size: 0.85rem;
    }

    .total-badge {
        background: #e0e7ff;
        color: #4f46e5;
        font-size: 0.75rem;
        font-weight: 600;
        padding: 0.2rem 0.6rem;
        border-radius: 2rem;
    }
</style>
@endpush

@section('content')

<div class="page-header">
    <div>
        <h1><i class="fas fa-users me-2"></i>Students</h1>
        <p>Manage all registered students</p>
    </div>
    <a href="{{ route('admin.students.create') }}" class="btn-add">
        <i class="fas fa-user-plus me-1"></i> Add Student
    </a>
</div>

<div class="filter-card">
    <form method="GET" action="{{ route('admin.students.index') }}">
        <div style="display:flex; align-items:center; gap:0.5rem; flex-wrap:wrap;">
            <input type="text" name="search" class="form-control"
                   placeholder="Search by name, email or student ID..."
                   value="{{ request('search') }}"
                   style="flex:1; min-width:200px;">

            <select name="status" class="form-select" style="width:140px; flex-shrink:0;">
                <option value="">All Status</option>
                <option value="active"    {{ request('status') == 'active'    ? 'selected' : '' }}>Active</option>
                <option value="inactive"  {{ request('status') == 'inactive'  ? 'selected' : '' }}>Inactive</option>
                <option value="suspended" {{ request('status') == 'suspended' ? 'selected' : '' }}>Suspended</option>
            </select>

            <select name="year" class="form-select" style="width:140px; flex-shrink:0;">
                <option value="">All Years</option>
                @foreach(['1st Year','2nd Year','3rd Year','4th Year','5th Year'] as $yr)
                    <option value="{{ $yr }}" {{ request('year') == $yr ? 'selected' : '' }}>{{ $yr }}</option>
                @endforeach
            </select>

            <button type="submit" class="btn btn-primary" style="flex-shrink:0;">
                <i class="fas fa-search me-1"></i> Filter
            </button>

            <a href="{{ route('admin.students.index') }}" class="btn btn-outline-secondary" style="flex-shrink:0;">
                <i class="fas fa-times me-1"></i> Clear
            </a>
        </div>
    </form>
</div>

<div class="main-card">
    <div class="main-card-header">
        <h5>
            All Students
            <span class="total-badge ms-2">{{ $students->total() }}</span>
        </h5>
    </div>

    @if($students->count() > 0)
        <div class="table-responsive">
            <table class="table students-table">
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Student ID</th>
                        <th>Course</th>
                        <th>Year</th>
                        <th>Room</th>
                        <th>Status</th>
                        <th>Joined</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($students as $student)
                    <tr>
                        <td>
                            <div style="display:flex; align-items:center; gap:0.6rem;">
                                <div class="avatar">
                                    {{ strtoupper(substr($student->user->name, 0, 1)) }}
                                </div>
                                <div>
                                    <div class="student-name">{{ $student->user->name }}</div>
                                    <div class="student-email">{{ $student->user->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="student-id"><code>{{ $student->student_id }}</code></td>
                        <td>{{ $student->course }}</td>
                        <td>{{ $student->year }}</td>
                        <td>
                            @if($student->activeBooking)
                                <span class="badge-room">{{ $student->activeBooking->room->room_number }}</span>
                            @else
                                <span style="color:#94a3b8;">—</span>
                            @endif
                        </td>
                        <td>
                            @php
                                $badgeClass = match($student->status) {
                                    'active'    => 'badge-active',
                                    'inactive'  => 'badge-inactive',
                                    'suspended' => 'badge-suspended',
                                    default     => 'badge-inactive',
                                };
                            @endphp
                            <span class="badge-status {{ $badgeClass }}">{{ ucfirst($student->status) }}</span>
                        </td>
                        <td style="color:#94a3b8; font-size:0.82rem;">{{ $student->created_at->format('M d, Y') }}</td>
                        <td>
                            <div class="actions-group">
                                <a href="{{ route('admin.students.show', $student) }}" class="btn-action view" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.students.edit', $student) }}" class="btn-action edit" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button type="button" class="btn-action delete"
                                        onclick="confirmDelete('{{ $student->id }}','{{ addslashes($student->user->name) }}')"
                                        title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                            <form id="delete-{{ $student->id }}"
                                  action="{{ route('admin.students.destroy', $student) }}"
                                  method="POST" class="d-none">
                                @csrf @method('DELETE')
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="pagination-wrapper">
            {{ $students->withQueryString()->links() }}
        </div>

    @else
        <div class="empty-state">
            <i class="fas fa-users"></i>
            <p>No students found matching your criteria.</p>
            <a href="{{ route('admin.students.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-user-plus me-1"></i> Add First Student
            </a>
        </div>
    @endif
</div>

@push('scripts')
<script>
function confirmDelete(id, name) {
    if (confirm('Are you sure you want to delete "' + name + '"? This action cannot be undone.')) {
        document.getElementById('delete-' + id).submit();
    }
}
</script>
@endpush
@endsection