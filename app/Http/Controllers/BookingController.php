<?php

namespace App\Http\Controllers;

use App\Models\{Booking, Room, Student};
use App\Services\BookingService;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    protected BookingService $bookingService;

    public function __construct(BookingService $bookingService)
    {
        $this->bookingService = $bookingService;
    }

    public function index(Request $request)
    {
        $bookings = Booking::with(['student.user', 'room.block'])
            ->when($request->search, fn($q) =>
                $q->whereHas('student.user', fn($q) =>
                    $q->where('name', 'like', "%{$request->search}%"))
                  ->orWhereHas('room', fn($q) =>
                    $q->where('room_number', 'like', "%{$request->search}%")))
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->from,   fn($q) => $q->whereDate('check_in_date', '>=', $request->from))
            ->when($request->to,     fn($q) => $q->whereDate('check_in_date', '<=', $request->to))
            ->latest()->paginate(15);

        return view('admin.bookings.index', compact('bookings'));
    }

    public function create(Request $request)
    {
        $students = Student::with('user')->where('status', 'active')->get();

        $availableRooms = Room::with('block')
            ->where('status', 'available')
            ->whereRaw('occupied < capacity')
            ->get();

        return view('admin.bookings.create', compact('students', 'availableRooms'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id'     => 'required|exists:students,id',
            'room_id'        => 'required|exists:rooms,id',
            'check_in_date'  => 'required|date|after_or_equal:today',
            'check_out_date' => 'nullable|date|after:check_in_date',
            'status'         => 'required|in:pending,confirmed,active',
            'notes'          => 'nullable|string',
        ]);

        $result = $this->bookingService->createBooking($request->all());

        if ($result['success']) {
            return redirect()->route('admin.bookings.index')
                ->with('success', 'Booking created successfully.');
        }

        return back()->withErrors(['error' => $result['message']])->withInput();
    }

    public function show(Booking $booking)
    {
        $booking->load(['student.user', 'room.block', 'payments']);
        return view('admin.bookings.show', compact('booking'));
    }

    public function update(Request $request, Booking $booking)
    {
        $request->validate([
            'status'         => 'required|in:pending,confirmed,active,completed,cancelled',
            'check_out_date' => 'nullable|date|after:check_in_date',
            'notes'          => 'nullable|string',
        ]);

        $booking->update($request->only('status', 'check_out_date', 'notes'));

        return redirect()->route('admin.bookings.index')
            ->with('success', 'Booking updated successfully.');
    }

    public function destroy(Booking $booking)
    {
        // FIX #6 — the original deleted bookings unconditionally, which could
        // orphan related payments and leave room.occupied incorrectly elevated
        // for active/confirmed bookings. Force the admin to cancel first so
        // BookingService::cancelBooking() can properly decrement the room count.
        if (in_array($booking->getRawOriginal('status'), ['active', 'confirmed'])) {
            return back()->withErrors([
                'error' => 'Cannot delete an active or confirmed booking. Cancel it first.',
            ]);
        }

        $booking->delete();

        return redirect()->route('admin.bookings.index')
            ->with('success', 'Booking deleted successfully.');
    }

    public function cancel(Booking $booking)
    {
        $this->bookingService->cancelBooking($booking);

        return redirect()->back()->with('success', 'Booking cancelled successfully.');
    }

    // FIX #24 — this method was completely missing. The route admin.bookings.confirm
    // pointed here but the controller had no confirm() method, causing a fatal error
    // every time the confirm button was clicked.
    public function confirm(Booking $booking)
    {
        try {
            $this->bookingService->confirmBooking($booking);
            return redirect()->back()->with('success', 'Booking confirmed successfully.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}