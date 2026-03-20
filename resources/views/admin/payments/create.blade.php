@extends('layouts.admin')

@section('title', 'Record Payment')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="mb-0"><i class="fas fa-money-check text-primary"></i> Record Payment</h1>
        <p class="text-muted mb-0">Log a new payment transaction</p>
    </div>
    <a href="{{ route('admin.payments.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left"></i> Back to Payments
    </a>
</div>

<form method="POST" action="{{ route('admin.payments.store') }}">
    @csrf

    <div class="row">
        <div class="col-md-7 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-receipt"></i> Payment Details</h5>
                </div>
                <div class="card-body">

                    <div class="mb-3">
                        <label class="form-label">Student <span class="text-danger">*</span></label>
                        <select name="student_id" id="studentSelect"
                                class="form-select @error('student_id') is-invalid @enderror" required>
                            <option value="">Select Student</option>
                            @foreach($students as $student)
                                <option value="{{ $student->id }}"
                                        data-booking="{{ $student->activeBooking?->id }}"
                                        data-room="{{ $student->activeBooking?->room?->room_number }}"
                                        data-rent="{{ $student->activeBooking?->room?->rent_per_month }}"
                                    {{ old('student_id', request('student_id')) == $student->id ? 'selected' : '' }}>
                                    {{ $student->user->name }} — {{ $student->student_id }}
                                </option>
                            @endforeach
                        </select>
                        @error('student_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Booking <span class="text-danger">*</span></label>
                        <select name="booking_id"
                                class="form-select @error('booking_id') is-invalid @enderror" required>
                            <option value="">Select Booking</option>
                            @foreach($bookings as $booking)
                                <option value="{{ $booking->id }}"
                                    {{ old('booking_id', request('booking_id')) == $booking->id ? 'selected' : '' }}>
                                    #{{ $booking->id }} — {{ $booking->student->user->name }}
                                    (Room {{ $booking->room->room_number }})
                                </option>
                            @endforeach
                        </select>
                        @error('booking_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Payment Type <span class="text-danger">*</span></label>
                                <select name="type" id="paymentType"
                                        class="form-select @error('type') is-invalid @enderror" required>
                                    <option value="">Select Type</option>
                                    <option value="rent"    {{ old('type') == 'rent'    ? 'selected' : '' }}>Monthly Rent</option>
                                    <option value="deposit" {{ old('type') == 'deposit' ? 'selected' : '' }}>Security Deposit</option>
                                    <option value="fine"    {{ old('type') == 'fine'    ? 'selected' : '' }}>Fine</option>
                                    <option value="other"   {{ old('type') == 'other'   ? 'selected' : '' }}>Other</option>
                                </select>
                                @error('type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Amount ($) <span class="text-danger">*</span></label>
                                <input type="number" name="amount" id="amountField"
                                       step="0.01" min="0"
                                       class="form-control @error('amount') is-invalid @enderror"
                                       value="{{ old('amount') }}" required>
                                @error('amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Payment Method <span class="text-danger">*</span></label>
                                <select name="payment_method"
                                        class="form-select @error('payment_method') is-invalid @enderror" required>
                                    <option value="">Select Method</option>
                                    <option value="cash"          {{ old('payment_method') == 'cash'          ? 'selected' : '' }}>Cash</option>
                                    <option value="bank_transfer" {{ old('payment_method') == 'bank_transfer' ? 'selected' : '' }}>Bank Transfer</option>
                                    <option value="mobile_money"  {{ old('payment_method') == 'mobile_money'  ? 'selected' : '' }}>Mobile Money</option>
                                    <option value="card"          {{ old('payment_method') == 'card'          ? 'selected' : '' }}>Card</option>
                                    <option value="cheque"        {{ old('payment_method') == 'cheque'        ? 'selected' : '' }}>Cheque</option>
                                </select>
                                @error('payment_method')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Status <span class="text-danger">*</span></label>
                                <select name="status"
                                        class="form-select @error('status') is-invalid @enderror" required>
                                    <option value="completed" {{ old('status','completed') == 'completed' ? 'selected' : '' }}>Completed</option>
                                    <option value="pending"   {{ old('status') == 'pending'   ? 'selected' : '' }}>Pending</option>
                                </select>
                                @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Due Date</label>
                                <input type="date" name="due_date"
                                       class="form-control @error('due_date') is-invalid @enderror"
                                       value="{{ old('due_date') }}">
                                @error('due_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Paid Date</label>
                                <input type="date" name="paid_date"
                                       class="form-control @error('paid_date') is-invalid @enderror"
                                       value="{{ old('paid_date', date('Y-m-d')) }}">
                                @error('paid_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Period <small class="text-muted">(e.g. January 2025)</small></label>
                        <input type="text" name="period"
                               class="form-control @error('period') is-invalid @enderror"
                               value="{{ old('period') }}" placeholder="Month/period this payment covers">
                        @error('period')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Reference / Transaction ID</label>
                        <input type="text" name="reference"
                               class="form-control @error('reference') is-invalid @enderror"
                               value="{{ old('reference') }}" placeholder="Bank ref, M-Pesa code, etc.">
                        @error('reference')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Notes</label>
                        <textarea name="notes" rows="2" class="form-control">{{ old('notes') }}</textarea>
                    </div>

                </div>
            </div>
        </div>

        <div class="col-md-5 mb-4">
            <div class="card mb-4" id="studentInfo" style="display:none;">
                <div class="card-header bg-primary text-white">
                    <h6 class="mb-0"><i class="fas fa-user"></i> Student Info</h6>
                </div>
                <div class="card-body">
                    <table class="table table-sm mb-0">
                        <tr><th>Room</th><td id="info-room">—</td></tr>
                        <tr><th>Monthly Rent</th><td id="info-rent" class="text-success fw-bold">—</td></tr>
                    </table>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header">
                    <h6 class="mb-0"><i class="fas fa-info-circle"></i> Payment Types</h6>
                </div>
                <div class="card-body">
                    <div class="mb-2"><span class="badge bg-primary">Rent</span>
                        <small class="ms-2 text-muted">Monthly room rent payment</small></div>
                    <div class="mb-2"><span class="badge bg-info">Deposit</span>
                        <small class="ms-2 text-muted">One-time security deposit</small></div>
                    <div class="mb-2"><span class="badge bg-danger">Fine</span>
                        <small class="ms-2 text-muted">Penalty or rule violation fee</small></div>
                    <div><span class="badge bg-secondary">Other</span>
                        <small class="ms-2 text-muted">Miscellaneous charges</small></div>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex gap-2 justify-content-end">
        <a href="{{ route('admin.payments.index') }}" class="btn btn-secondary">Cancel</a>
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-save"></i> Record Payment
        </button>
    </div>

</form>

@push('scripts')
<script>
document.getElementById('studentSelect').addEventListener('change', function () {
    const opt = this.options[this.selectedIndex];
    if (!this.value) {
        document.getElementById('studentInfo').style.display = 'none';
        return;
    }
    const room = opt.dataset.room;
    const rent = opt.dataset.rent;
    if (room) {
        document.getElementById('info-room').textContent = room;
        document.getElementById('info-rent').textContent = '$' + parseFloat(rent).toFixed(2);
        document.getElementById('studentInfo').style.display = 'block';
        if (document.getElementById('paymentType').value === 'rent') {
            document.getElementById('amountField').value = parseFloat(rent).toFixed(2);
        }
    }
});
document.getElementById('paymentType').addEventListener('change', function () {
    const studentOpt = document.getElementById('studentSelect')
        .options[document.getElementById('studentSelect').selectedIndex];
    if (this.value === 'rent' && studentOpt.dataset.rent) {
        document.getElementById('amountField').value = parseFloat(studentOpt.dataset.rent).toFixed(2);
    }
});
</script>
@endpush
@endsection