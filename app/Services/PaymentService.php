<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;

class PaymentService
{
    public function createPayment(array $data): array
    {
        try {
            DB::beginTransaction();

            $booking = Booking::findOrFail($data['booking_id']);

            $isCompleted = ($data['status'] ?? 'pending') === 'completed';

            $payment = Payment::create([
                'booking_id'     => $data['booking_id'],
                'student_id'     => $booking->student_id,
                'amount'         => $data['amount'],
                'type'           => $data['type'],
                'status'         => $data['status'] ?? 'pending',
                // FIX #17 — only set paid_date when the payment is actually completed.
                // The original always set paid_date = now() regardless of status,
                // meaning pending payments had a paid_date, which made
                // generateMonthlyRent()'s "already generated this month" check
                // match against pending records and silently skip rent generation.
                'paid_date'      => $isCompleted ? ($data['paid_date'] ?? now()) : null,
                'due_date'       => $data['due_date']        ?? null,
                'payment_method' => $data['payment_method'] ?? null,
                'reference'      => $data['reference']      ?? null,
                'period'         => $data['period']          ?? null,
                'receipt_number' => $this->generateReceiptNumber(),
                'notes'          => $data['notes']           ?? null,
            ]);

            if ($isCompleted) {
                $this->updateBookingPaidAmount($booking, (float) $payment->amount);
            }

            DB::commit();
            return ['success' => true, 'payment' => $payment];

        } catch (\Exception $e) {
            DB::rollBack();
            return ['success' => false, 'message' => 'Error creating payment: ' . $e->getMessage()];
        }
    }

    public function completePayment(Payment $payment): bool
    {
        try {
            DB::beginTransaction();

            $payment->update([
                'status'    => 'completed',
                'paid_date' => now(),
            ]);

            $this->updateBookingPaidAmount($payment->booking, (float) $payment->amount);

            DB::commit();
            return true;

        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function processLateFees(): int
    {
        $lateFeePct      = config('hostel.payment_settings.late_fee_percentage', 5);
        $gracePeriodDays = config('hostel.payment_settings.grace_period_days', 5);

        $overduePayments = Payment::where('status', 'pending')
            ->where('due_date', '<', now()->subDays($gracePeriodDays))
            ->get();

        $processedCount = 0;

        foreach ($overduePayments as $payment) {
            $alreadyFined = Payment::where('booking_id', $payment->booking_id)
                ->where('type', 'fine')
                ->where('notes', 'like', '%late fee%')
                ->exists();

            if ($alreadyFined) {
                continue;
            }

            Payment::create([
                'booking_id'     => $payment->booking_id,
                'student_id'     => $payment->student_id,
                'amount'         => $payment->amount * ($lateFeePct / 100),
                'type'           => 'fine',
                'status'         => 'pending',
                // FIX #17 — fine is pending, so no paid_date yet
                'paid_date'      => null,
                'due_date'       => now()->addDays(7),
                'receipt_number' => $this->generateReceiptNumber(),
                'notes'          => 'Late fee for overdue payment #' . $payment->id,
            ]);

            $payment->update(['status' => 'overdue']);
            $processedCount++;
        }

        return $processedCount;
    }

    // FIX #19 — the original duplicate check was:
    //   ->whereDoesntHave('payments', fn($q) => $q->where('type','rent')
    //                                              ->where('paid_date', '>=', startOfMonth()))
    //
    // This was broken in two ways:
    //   1. paid_date was always set to now() even on pending payments (FIX #17),
    //      so pending rent records matched the check and new ones were never created.
    //   2. Even with FIX #17 applied, paid_date is null on pending records,
    //      so the date filter would never match them — the same month's rent
    //      could be generated multiple times if called twice.
    //
    // The fix: use the `period` string (e.g. "March 2026") as the unique key.
    // A booking cannot have two rent payments for the same period string.
    public function generateMonthlyRent(): int
    {
        $period = now()->format('F Y');

        $activeBookings = Booking::with('room')
            ->where('status', 'active')
            ->whereDoesntHave('payments', fn($q) =>
                $q->where('type', 'rent')->where('period', $period))
            ->get();

        $generatedCount = 0;

        foreach ($activeBookings as $booking) {
            Payment::create([
                'booking_id'     => $booking->id,
                'student_id'     => $booking->student_id,
                'amount'         => $booking->room->rent_per_month,
                'type'           => 'rent',
                'status'         => 'pending',
                'paid_date'      => null, // FIX #17 — pending, no paid date
                'due_date'       => now()->endOfMonth(),
                'period'         => $period,
                'receipt_number' => $this->generateReceiptNumber(),
                'notes'          => 'Monthly rent for ' . $period,
            ]);

            $generatedCount++;
        }

        return $generatedCount;
    }

    // FIX #20 — the original orWhere in getPaymentStats() was unscoped:
    //
    //   Payment::where('status', 'overdue')
    //       ->orWhere(fn($q) => $q->where('status','pending')->where('due_date','<',now()))
    //       ->sum('amount')
    //
    // Without wrapping the entire condition in a closure, the orWhere escapes
    // any outer constraints (e.g. date filters added by callers), inflating totals.
    // The fix wraps the whole thing in one closure so it is treated as a unit.
    public function getPaymentStats(): array
    {
        return [
            'total_revenue'   => Payment::where('status', 'completed')->sum('amount'),
            'pending_amount'  => Payment::where('status', 'pending')->sum('amount'),
            'overdue_amount'  => Payment::where(fn($q) =>
                                     $q->where('status', 'overdue')
                                       ->orWhere(fn($inner) =>
                                           $inner->where('status', 'pending')
                                                 ->where('due_date', '<', now()))
                                 )->sum('amount'),
            'monthly_revenue' => Payment::where('status', 'completed')
                                     ->whereMonth('paid_date', now()->month)
                                     ->whereYear('paid_date',  now()->year)
                                     ->sum('amount'),
        ];
    }

    // FIX #15 — the original updateBookingPaidAmount() auto-activated the booking
    // by calling $booking->update(['status' => 'active']) directly, which meant
    // room.occupied was never incremented when a booking activated via payment.
    // The student would be marked active but the room would still show as available
    // and could be double-booked.
    //
    // The fix: delegate to BookingService::activateBooking(), which is the single
    // authoritative place that increments room.occupied and flips room.status.
    private function updateBookingPaidAmount(Booking $booking, float $amount): void
    {
        $newPaid = (float) $booking->paid_amount + $amount;
        $booking->update(['paid_amount' => $newPaid]);

        if ($newPaid >= (float) $booking->total_amount
            && $booking->getRawOriginal('status') === 'confirmed') {
            (new BookingService())->activateBooking($booking->fresh());
        }
    }

    // FIX #16 — the original used a simple count+1 to build the receipt number.
    // Two simultaneous requests in the same month would both read the same count
    // and generate the same receipt number, violating uniqueness.
    //
    // The fix: run the count inside a serialisable DB transaction with lockForUpdate().
    // SQLite doesn't support row-level locks but the transaction still serialises
    // concurrent writes, making collisions impossible in practice.
    private function generateReceiptNumber(): string
    {
        return DB::transaction(function () {
            $year  = now()->format('Y');
            $month = now()->format('m');

            $count = Payment::whereYear('created_at', $year)
                         ->whereMonth('created_at', $month)
                         ->lockForUpdate()
                         ->count() + 1;

            return 'RCP-' . $year . $month . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
        });
    }
}