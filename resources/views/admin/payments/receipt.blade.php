<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt #{{ $payment->receipt_number ?? $payment->id }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background: #f0f2f5; font-family: 'Segoe UI', sans-serif; }
        .receipt-wrapper { max-width: 600px; margin: 30px auto; }
        .receipt-card {
            background: #fff; border-radius: 12px; overflow: hidden;
            box-shadow: 0 4px 20px rgba(0,0,0,.08);
        }
        .receipt-header {
            background: linear-gradient(135deg, #1a73e8, #0d47a1);
            color: white; padding: 30px; text-align: center;
        }
        .receipt-header h2 { margin: 0; font-size: 22px; font-weight: 700; letter-spacing: 1px; }
        .receipt-header p  { margin: 5px 0 0; opacity: .85; font-size: 13px; }
        .receipt-number {
            background: rgba(255,255,255,.15); display: inline-block;
            padding: 4px 16px; border-radius: 20px; font-size: 13px; margin-top: 10px;
        }
        .receipt-body { padding: 30px; }
        .status-badge {
            display: inline-block; padding: 6px 20px;
            border-radius: 20px; font-weight: 600; font-size: 14px;
        }
        .status-completed { background: #d4edda; color: #155724; }
        .status-pending   { background: #fff3cd; color: #856404; }
        .status-overdue   { background: #f8d7da; color: #721c24; }
        .status-cancelled { background: #e2e3e5; color: #383d41; }
        .amount-box {
            background: #f8f9fa; border-left: 4px solid #1a73e8;
            border-radius: 8px; padding: 20px; margin: 20px 0; text-align: center;
        }
        .amount-box .amount { font-size: 36px; font-weight: 700; color: #1a73e8; }
        .amount-box .label  { color: #6c757d; font-size: 13px; text-transform: uppercase; letter-spacing: 1px; }
        .detail-row {
            display: flex; justify-content: space-between;
            padding: 10px 0; border-bottom: 1px solid #f0f2f5; font-size: 14px;
        }
        .detail-row:last-child { border-bottom: none; }
        .detail-row .label { color: #6c757d; }
        .detail-row .value { font-weight: 500; text-align: right; }
        .receipt-footer {
            background: #f8f9fa; padding: 20px 30px; text-align: center;
            font-size: 12px; color: #6c757d; border-top: 1px dashed #dee2e6;
        }
        .print-actions { text-align: center; margin-bottom: 20px; }
        @media print {
            body { background: white; }
            .receipt-wrapper { margin: 0; max-width: 100%; }
            .print-actions { display: none !important; }
            .receipt-card { box-shadow: none; }
        }
    </style>
</head>
<body>
<div class="receipt-wrapper">

    <div class="print-actions">
        <button onclick="window.print()" class="btn btn-primary me-2">
            <i class="fas fa-print"></i> Print Receipt
        </button>
        <a href="{{ route('admin.payments.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>

    <div class="receipt-card">
        <div class="receipt-header">
            <i class="fas fa-building fa-2x mb-2"></i>
            <h2>{{ config('hostel.name', 'Hostel Management') }}</h2>
            <p>Official Payment Receipt</p>
            <div class="receipt-number">
                Receipt #{{ $payment->receipt_number ?? str_pad($payment->id, 6, '0', STR_PAD_LEFT) }}
            </div>
        </div>

        <div class="receipt-body">
            <div class="text-center mb-3">
                {{-- FIX #11 & #38 — use enum value for CSS class; all statuses now have a matching style --}}
                <span class="status-badge status-{{ $payment->status->value }}">
                    @if($payment->status->isPaid())
                        <i class="fas fa-check-circle"></i>
                    @elseif($payment->status->isOverdue())
                        <i class="fas fa-exclamation-circle"></i>
                    @else
                        <i class="fas fa-clock"></i>
                    @endif
                    {{ $payment->status->getLabel() }}
                </span>
            </div>

            <div class="amount-box">
                <div class="label">Amount</div>
                <div class="amount">${{ number_format($payment->amount, 2) }}</div>
                <div class="label mt-1">{{ ucfirst($payment->type) }} Payment</div>
            </div>

            <div class="detail-row">
                <span class="label">Student Name</span>
                <span class="value">{{ $payment->student->user->name }}</span>
            </div>
            <div class="detail-row">
                <span class="label">Student ID</span>
                <span class="value">{{ $payment->student->student_id }}</span>
            </div>
            <div class="detail-row">
                <span class="label">Room</span>
                <span class="value">
                    {{ $payment->booking->room->room_number ?? '—' }}
                    @if($payment->booking?->room?->block)
                        — {{ $payment->booking->room->block->name }}
                    @endif
                </span>
            </div>
            <div class="detail-row">
                <span class="label">Payment Type</span>
                <span class="value">{{ ucfirst($payment->type) }}</span>
            </div>
            <div class="detail-row">
                <span class="label">Payment Method</span>
                <span class="value">{{ ucfirst(str_replace('_', ' ', $payment->payment_method ?? '—')) }}</span>
            </div>
            @if($payment->period)
            <div class="detail-row">
                <span class="label">Period Covered</span>
                <span class="value">{{ $payment->period }}</span>
            </div>
            @endif
            @if($payment->reference)
            <div class="detail-row">
                <span class="label">Reference / Txn ID</span>
                <span class="value"><code>{{ $payment->reference }}</code></span>
            </div>
            @endif
            <div class="detail-row">
                <span class="label">Due Date</span>
                <span class="value">{{ $payment->due_date?->format('M d, Y') ?? '—' }}</span>
            </div>
            <div class="detail-row">
                <span class="label">Date Paid</span>
                <span class="value">{{ $payment->paid_date?->format('M d, Y') ?? '—' }}</span>
            </div>
            <div class="detail-row">
                <span class="label">Issued On</span>
                <span class="value">{{ $payment->created_at->format('M d, Y h:i A') }}</span>
            </div>
            @if($payment->notes)
            <div class="detail-row">
                <span class="label">Notes</span>
                <span class="value">{{ $payment->notes }}</span>
            </div>
            @endif
        </div>

        <div class="receipt-footer">
            <p class="mb-1">
                <i class="fas fa-shield-alt"></i>
                This is an official receipt. Please keep it for your records.
            </p>
            <p class="mb-0">
                Generated on {{ now()->format('M d, Y h:i A') }} ·
                {{ config('hostel.name', 'Hostel Management System') }}
            </p>
        </div>
    </div>
</div>
</body>
</html>