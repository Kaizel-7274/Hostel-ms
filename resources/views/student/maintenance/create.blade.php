@extends('layouts.student')

@section('title', 'Submit Maintenance Request')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="mb-0"><i class="fas fa-tools text-primary"></i> Submit Maintenance Request</h1>
        <p class="text-muted mb-0">Report an issue in your room</p>
    </div>
    <a href="{{ route('student.maintenance') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left"></i> Back
    </a>
</div>

<div class="row">
    <div class="col-md-7">
        <form method="POST" action="{{ route('student.maintenance.store') }}">
            @csrf

            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-edit"></i> Request Details</h5>
                </div>
                <div class="card-body">

                    <div class="mb-3">
                        <label class="form-label">Issue Title <span class="text-danger">*</span></label>
                        <input type="text" name="title"
                               class="form-control @error('title') is-invalid @enderror"
                               value="{{ old('title') }}"
                               placeholder="e.g. Leaking tap in bathroom"
                               required>
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Category <span class="text-danger">*</span></label>
                                <select name="category"
                                        class="form-select @error('category') is-invalid @enderror" required>
                                    <option value="">Select Category</option>
                                    <option value="plumbing"   {{ old('category') == 'plumbing'   ? 'selected' : '' }}>
                                        🔧 Plumbing
                                    </option>
                                    <option value="electrical" {{ old('category') == 'electrical' ? 'selected' : '' }}>
                                        ⚡ Electrical
                                    </option>
                                    <option value="furniture"  {{ old('category') == 'furniture'  ? 'selected' : '' }}>
                                        🪑 Furniture
                                    </option>
                                    <option value="cleaning"   {{ old('category') == 'cleaning'   ? 'selected' : '' }}>
                                        🧹 Cleaning
                                    </option>
                                    <option value="appliance"  {{ old('category') == 'appliance'  ? 'selected' : '' }}>
                                        📺 Appliance
                                    </option>
                                    <option value="structural" {{ old('category') == 'structural' ? 'selected' : '' }}>
                                        🏗️ Structural
                                    </option>
                                    <option value="other"      {{ old('category') == 'other'      ? 'selected' : '' }}>
                                        📝 Other
                                    </option>
                                </select>
                                @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Priority <span class="text-danger">*</span></label>
                                <select name="priority"
                                        class="form-select @error('priority') is-invalid @enderror" required>
                                    <option value="">Select Priority</option>
                                    <option value="low"    {{ old('priority') == 'low'    ? 'selected' : '' }}>
                                        Low — Can wait a few days
                                    </option>
                                    <option value="medium" {{ old('priority') == 'medium' ? 'selected' : '' }}>
                                        Medium — Needs attention soon
                                    </option>
                                    <option value="high"   {{ old('priority') == 'high'   ? 'selected' : '' }}>
                                        High — Affects daily use
                                    </option>
                                    <option value="urgent" {{ old('priority') == 'urgent' ? 'selected' : '' }}>
                                        🚨 Urgent — Immediate danger
                                    </option>
                                </select>
                                @error('priority')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description <span class="text-danger">*</span></label>
                        <textarea name="description" rows="5"
                                  class="form-control @error('description') is-invalid @enderror"
                                  placeholder="Describe the issue in detail. Include when it started, how severe it is, and any other relevant information..."
                                  required>{{ old('description') }}</textarea>
                        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Preferred Time for Inspection</label>
                        <select name="preferred_time" class="form-select">
                            <option value="">No preference</option>
                            <option value="morning"   {{ old('preferred_time') == 'morning'   ? 'selected' : '' }}>Morning (8am – 12pm)</option>
                            <option value="afternoon" {{ old('preferred_time') == 'afternoon' ? 'selected' : '' }}>Afternoon (12pm – 5pm)</option>
                            <option value="evening"   {{ old('preferred_time') == 'evening'   ? 'selected' : '' }}>Evening (5pm – 8pm)</option>
                            <option value="weekend"   {{ old('preferred_time') == 'weekend'   ? 'selected' : '' }}>Weekend only</option>
                        </select>
                        <small class="text-muted">We'll try to schedule within your preferred time</small>
                    </div>

                </div>
                <div class="card-footer d-flex gap-2 justify-content-end">
                    <a href="{{ route('student.maintenance') }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane"></i> Submit Request
                    </button>
                </div>
            </div>

        </form>
    </div>

    {{-- Info Panel --}}
    <div class="col-md-5">
        {{-- Your Room --}}
        @php $activeBooking = Auth::user()->student->activeBooking; @endphp
        @if($activeBooking)
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="mb-0"><i class="fas fa-bed"></i> Your Room</h6>
            </div>
            <div class="card-body">
                <p class="mb-1"><strong>Room:</strong> {{ $activeBooking->room->room_number }}</p>
                <p class="mb-1"><strong>Block:</strong> {{ $activeBooking->room->block->name }}</p>
                <p class="mb-0"><strong>Floor:</strong> {{ $activeBooking->room->floor == 0 ? 'Ground' : 'Floor '.$activeBooking->room->floor }}</p>
            </div>
        </div>
        @endif

        {{-- Guidelines --}}
        <div class="card mb-4">
            <div class="card-header">
                <h6 class="mb-0"><i class="fas fa-info-circle text-info"></i> Submission Guidelines</h6>
            </div>
            <div class="card-body small">
                <ul class="mb-0 ps-3">
                    <li class="mb-2">Be as specific as possible about the issue location and nature.</li>
                    <li class="mb-2">Only submit requests for your assigned room.</li>
                    <li class="mb-2">For emergencies (fire, flooding, gas leak), contact staff directly.</li>
                    <li class="mb-2">You can track the status of your requests on this page.</li>
                    <li>Duplicate requests for the same issue may be rejected.</li>
                </ul>
            </div>
        </div>

        {{-- Priority Guide --}}
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0"><i class="fas fa-flag"></i> Priority Guide</h6>
            </div>
            <div class="card-body small">
                <div class="mb-2">
                    <span class="badge bg-secondary">Low</span>
                    <span class="text-muted ms-2">Cosmetic issues, minor inconveniences</span>
                </div>
                <div class="mb-2">
                    <span class="badge bg-info">Medium</span>
                    <span class="text-muted ms-2">Affects comfort but not urgent</span>
                </div>
                <div class="mb-2">
                    <span class="badge bg-warning text-dark">High</span>
                    <span class="text-muted ms-2">Disrupts daily routine</span>
                </div>
                <div>
                    <span class="badge bg-danger">Urgent</span>
                    <span class="text-muted ms-2">Safety risk or major disruption</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection