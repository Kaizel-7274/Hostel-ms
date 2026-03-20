<?php

namespace App\Services;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\Room;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class BookingService
{
    public function createBooking(array $data): array
    {
        try {
            DB::beginTransaction();

            $room = Room::findOrFail($data['room_id']);

            if (! $room->isAvailable()) {
                return ['success' => false, 'message' => 'Room is not available for booking.'];
            }

            $existingBooking = Booking::where('student_id', $data['student_id'])
                ->whereIn('status', ['pending', 'confirmed', 'active'])
                ->first();

            if ($existingBooking) {
                return ['success' => false, 'message' => 'Student already has an active booking.'];
            }

            $checkInDate  = Carbon::parse($data['check_in_date']);
            $checkOutDate = ! empty($data['check_out_date'])
                ? Carbon::parse($data['check_out_date'])
                : $checkInDate->copy()->addMonths(1);

            $months      = max(1, $checkInDate->diffInMonths($checkOutDate));
            $totalAmount = $room->rent_per_month * $months;

            $booking = Booking::create([
                'student_id'     => $data['student_id'],
                'room_id'        => $data['room_id'],
                'check_in_date'  => $data['check_in_date'],
                'check_out_date' => $data['check_out_date'] ?? null,
                'total_amount'   => $totalAmount,
                'paid_amount'    => 0,
                'status'         => $data['status'] ?? 'pending',
                'notes'          => $data['notes'] ?? null,
            ]);

            $advancePct    = config('hostel.booking_settings.advance_payment_percentage', 30);
            $advanceAmount = $totalAmount * ($advancePct / 100);

            Payment::create([
                'booking_id' => $booking->id,
                'student_id' => $data['student_id'],
                'amount'     => $advanceAmount,
                'type'       => 'deposit',
                'status'     => 'pending',
                // FIX #17 — a pending payment has no paid date yet.
                // The original code set paid_date = now() on a pending record,
                // which also broke generateMonthlyRent()'s duplicate check.
                'paid_date'  => null,
                'due_date'   => now()->addDays(7),
                'notes'      => 'Advance deposit for booking #' . $booking->id,
            ]);

            DB::commit();
            return ['success' => true, 'booking' => $booking];

        } catch (\Exception $e) {
            DB::rollBack();
            return ['success' => false, 'message' => 'Error creating booking: ' . $e->getMessage()];
        }
    }

    // FIX #14 — confirmBooking() NO LONGER increments room.occupied.
    //
    // The original code had BOTH confirmBooking() and activateBooking() calling
    // $room->increment('occupied'). A booking going pending → confirmed → active
    // would increment occupied TWICE for the same student, making rooms appear
    // full when they weren't, and making the occupied count permanently wrong.
    //
    // The correct model is:
    //   confirm  = admin approves the booking (status only, no room change)
    //   activate = student physically checks in (status + room.occupied++)
    public function confirmBooking(Booking $booking): bool
    {
        try {
            DB::beginTransaction();

            if (! $booking->room->isAvailable()) {
                throw new \Exception('Room is no longer available.');
            }

            // Status change only — room occupancy is untouched here.
            $booking->update(['status' => 'confirmed']);

            DB::commit();
            return true;

        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    // This is the single place that increments room.occupied.
    public function activateBooking(Booking $booking): bool
    {
        try {
            DB::beginTransaction();

            // Guard: idempotent — calling activate on an already-active booking
            // must not double-increment the room count.
            if ($booking->status === BookingStatus::ACTIVE) {
                DB::commit();
                return true;
            }

            $booking->update(['status' => 'active']);

            $room = $booking->room;
            $room->increment('occupied');

            if ($room->occupied >= $room->capacity) {
                $room->update(['status' => 'occupied']);
            }

            DB::commit();
            return true;

        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function cancelBooking(Booking $booking): bool
    {
        try {
            DB::beginTransaction();

            // Capture the raw status string before the update changes it.
            // Using getRawOriginal() works whether status is cast to an enum or not.
            $originalStatus = $booking->getRawOriginal('status') ?? $booking->status->value;

            $booking->update(['status' => 'cancelled']);

            // Only decrement if the student was actually taking up a slot.
            if (in_array($originalStatus, ['active', 'confirmed'])) {
                $room = $booking->room;

                // FIX #18 — the original code called $room->decrement('occupied')
                // with no lower bound. If occupied was already 0 (e.g. data error
                // or double-cancel), it would go negative, permanently corrupting
                // the occupancy count for that room.
                $newOccupied = max(0, $room->occupied - 1);
                $room->update(['occupied' => $newOccupied]);

                if ($newOccupied < $room->capacity) {
                    $room->update(['status' => 'available']);
                }
            }

            // Issue a refund record if the cancellation is within the deadline.
            $refundDeadlineDays = config('hostel.booking_settings.refund_deadline_days', 7);

            if ($booking->created_at->diffInDays(now()) <= $refundDeadlineDays) {
                $paidAmount = $booking->payments()
                    ->where('status', 'completed')
                    ->sum('amount');

                if ($paidAmount > 0) {
                    Payment::create([
                        'booking_id' => $booking->id,
                        'student_id' => $booking->student_id,
                        'amount'     => $paidAmount,
                        'type'       => 'other',
                        'status'     => 'completed',
                        'paid_date'  => now(),
                        'due_date'   => now(),
                        'notes'      => 'Refund for cancelled booking #' . $booking->id,
                    ]);
                }
            }

            DB::commit();
            return true;

        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
}