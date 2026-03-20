@extends('layouts.admin')

@section('title', 'New Booking')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="mb-0"><i class="fas fa-calendar-plus text-primary"></i> New Booking</h1>
        <p class="text-muted mb-0">Assign a room to a student</p>
    </div>
    <a href="{{ route('admin.bookings.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left"></i> Back to Bookings
    </a>
</div>

<form method="POST" action="{{ route('admin.bookings.store') }}">
    @csrf

    <div class="row">
        <div class="col-md-7 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-calendar-check"></i> Booking Details</h5>
                </div>
                <div class="card-body">

                    <div class="mb-3">
                        <label class="form-label">Student <span class="text-danger">*</span></label>
                        <select name="student_id" id="studentSelect"
                                class="form-select @error('student_id') is-invalid @enderror" required>
                            <option value="">Select Student</option>
                            @foreach($students as $student)
                                <option value="{{ $student->id }}"
                                    {{ old('student_id', request('student_id')) == $student->id ? 'selected' : '' }}>
                                    {{ $student->user->name }} — {{ $student->student_id }}
                                </option>
                            @endforeach
                        </select>
                        @error('student_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Room <span class="text-danger">*</span></label>
                        <select name="room_id" id="roomSelect"
                                class="form-select @error('room_id') is-invalid @enderror" required>
                            <option value="">Select Room</option>
                            @foreach($availableRooms as $room)
                                <option value="{{ $room->id }}"
                                        data-rent="{{ $room->rent_per_month }}"
                                        data-block="{{ $room->block->name }}"
                                        data-type="{{ $room->type }}"
                                        data-capacity="{{ $room->capacity }}"
                                    {{ old('room_id', request('room_id')) == $room->id ? 'selected' : '' }}>
                                    {{ $room->room_number }} — {{ $room->block->name }}
                                    ({{ ucfirst($room->type) }}, ${{ number_format($room->rent_per_month,2) }}/mo)
                                </option>
                            @endforeach
                        </select>
                        @error('room_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Check-in Date <span class="text-danger">*</span></label>
                                <input type="date" name="check_in_date"
                                       class="form-control @error('check_in_date') is-invalid @enderror"
                                       value="{{ old('check_in_date', date('Y-m-d')) }}" required>
                                @error('check_in_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Check-out Date <small class="text-muted">(optional)</small></label>
                                <input type="date" name="check_out_date"
                                       class="form-control @error('check_out_date') is-invalid @enderror"
                                       value="{{ old('check_out_date') }}">
                                @error('check_out_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="confirmed" {{ old('status','confirmed') == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                            <option value="pending"   {{ old('status') == 'pending'   ? 'selected' : '' }}>Pending</option>
                            <option value="active"    {{ old('status') == 'active'    ? 'selected' : '' }}>Active</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Notes</label>
                        <textarea name="notes" rows="3" class="form-control"
                                  placeholder="Any additional notes...">{{ old('notes') }}</textarea>
                    </div>

                </div>
            </div>
        </div>

        <div class="col-md-5 mb-4">
            <div class="card" id="roomPreview" style="display:none;">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="fas fa-door-open"></i> Selected Room</h5>
                </div>
                <div class="card-body">
                    <table class="table table-sm mb-0">
                        <tr><th>Room</th><td id="prev-room">—</td></tr>
                        <tr><th>Block</th><td id="prev-block">—</td></tr>
                        <tr><th>Type</th><td id="prev-type">—</td></tr>
                        <tr><th>Capacity</th><td id="prev-capacity">—</td></tr>
                        <tr><th>Monthly Rent</th><td id="prev-rent" class="text-success fw-bold">—</td></tr>
                    </table>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-info-circle"></i> Booking Notes</h5>
                </div>
                <div class="card-body">
                    <ul class="mb-0 small text-muted">
                        <li>Only available rooms are shown in the room list</li>
                        <li>Student must not have an active booking already</li>
                        <li>Check-out date is optional for open-ended stays</li>
                        <li>A deposit payment record is created automatically</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex gap-2 justify-content-end">
        <a href="{{ route('admin.bookings.index') }}" class="btn btn-secondary">Cancel</a>
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-save"></i> Create Booking
        </button>
    </div>

</form>

@push('scripts')
<script>
document.getElementById('roomSelect').addEventListener('change', function () {
    const opt = this.options[this.selectedIndex];
    if (!this.value) {
        document.getElementById('roomPreview').style.display = 'none';
        return;
    }
    document.getElementById('prev-room').textContent     = opt.text.split('—')[0].trim();
    document.getElementById('prev-block').textContent    = opt.dataset.block;
    document.getElementById('prev-type').textContent     = opt.dataset.type.charAt(0).toUpperCase() + opt.dataset.type.slice(1);
    document.getElementById('prev-capacity').textContent = opt.dataset.capacity + ' person(s)';
    document.getElementById('prev-rent').textContent     = '$' + parseFloat(opt.dataset.rent).toFixed(2) + '/month';
    document.getElementById('roomPreview').style.display = 'block';
});
</script>
@endpush
@endsection