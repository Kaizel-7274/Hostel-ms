<?php

namespace App\Http\Controllers;

use App\Models\{Booking, Payment, Student};
use App\Services\PaymentService;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    protected PaymentService $paymentService;

    public function __construct(PaymentService $paymentService)
    {
        $this->paymentService = $paymentService;
    }

    public function index(Request $request)
    {
        $payments = Payment::with(['student.user', 'booking.room'])
            ->when($request->search, fn($q) =>
                $q->whereHas('student.user', fn($q) =>
                    $q->where('name', 'like', "%{$request->search}%"))
                  ->orWhere('receipt_number', 'like', "%{$request->search}%"))
            ->when($request->type,   fn($q) => $q->where('type',   $request->type))
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->month, fn($q) =>
                $q->whereYear('created_at',  substr($request->month, 0, 4))
                  ->whereMonth('created_at', substr($request->month, 5, 2)))
            ->latest()->paginate(20);

        $stats = [
            'total_collected'    => Payment::where('status', 'completed')->sum('amount'),
            'total_pending'      => Payment::where('status', 'pending')->sum('amount'),
            'total_overdue'      => Payment::where('status', 'overdue')->sum('amount'),
            'total_transactions' => Payment::count(),
        ];

        return view('admin.payments.index', compact('payments', 'stats'));
    }

    public function create()
    {
        $students = Student::with('user', 'activeBooking.room')->get();

        $bookings = Booking::with(['student.user', 'room'])
            ->whereIn('status', ['active', 'confirmed'])
            ->get();

        return view('admin.payments.create', compact('students', 'bookings'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id'     => 'required|exists:students,id',
            'booking_id'     => 'required|exists:bookings,id',
            'amount'         => 'required|numeric|min:0',
            'type'           => 'required|in:rent,deposit,fine,other',
            'payment_method' => 'required|string',
            'status'         => 'required|in:completed,pending',
            'due_date'       => 'nullable|date',
            'paid_date'      => 'nullable|date',
            'period'         => 'nullable|string',
            'reference'      => 'nullable|string',
            'notes'          => 'nullable|string',
        ]);

        $result = $this->paymentService->createPayment($request->all());

        if ($result['success']) {
            return redirect()->route('admin.payments.index')
                ->with('success', 'Payment recorded successfully.');
        }

        return back()->withErrors(['error' => $result['message']])->withInput();
    }

    public function show(Payment $payment)
    {
        $payment->load(['student.user', 'booking.room']);
        return view('admin.payments.show', compact('payment'));
    }

    // FIX #3 — the original called $payment->update($request->all()) with zero
    // validation, meaning any field (including receipt_number, student_id,
    // booking_id) could be overwritten via a crafted POST request. Now only
    // the explicitly-listed, validated fields are written.
    public function update(Request $request, Payment $payment)
    {
        $request->validate([
            'amount'         => 'sometimes|numeric|min:0',
            'type'           => 'sometimes|in:rent,deposit,fine,other',
            'status'         => 'sometimes|in:pending,completed,overdue,cancelled',
            'payment_method' => 'sometimes|string',
            'due_date'       => 'nullable|date',
            'paid_date'      => 'nullable|date',
            'period'         => 'nullable|string',
            'reference'      => 'nullable|string',
            'notes'          => 'nullable|string',
        ]);

        $payment->update($request->only([
            'amount', 'type', 'status', 'payment_method',
            'due_date', 'paid_date', 'period', 'reference', 'notes',
        ]));

        return redirect()->route('admin.payments.index')
            ->with('success', 'Payment updated successfully.');
    }

    public function destroy(Payment $payment)
    {
        $payment->delete();
        return redirect()->route('admin.payments.index')
            ->with('success', 'Payment deleted successfully.');
    }

    public function pending()
    {
        $payments = Payment::with(['student.user', 'booking.room'])
            ->where('status', 'pending')
            ->orderBy('due_date', 'asc')
            ->paginate(20);

        $totalPending = Payment::where('status', 'pending')->sum('amount');

        return view('admin.payments.pending', compact('payments', 'totalPending'));
    }

    public function overdue()
    {
        $payments = Payment::with(['student.user', 'booking.room'])
            ->where(fn($q) =>
                $q->where('status', 'overdue')
                  ->orWhere(fn($q) =>
                      $q->where('status', 'pending')
                        ->where('due_date', '<', now())))
            ->orderBy('due_date', 'asc')
            ->paginate(20);

        $totalOverdue = $payments->sum('amount');

        return view('admin.payments.overdue', compact('payments', 'totalOverdue'));
    }

    public function receipt(Payment $payment)
    {
        $payment->load(['student.user', 'booking.room.block']);
        return view('admin.payments.receipt', compact('payment'));
    }

    // FIX #34 — this method existed in the original controller but was never
    // registered as a named route. Every "Mark Paid" button across the payment
    // views called route('admin.payments.markPaid') which threw a RouteNotFoundException.
    // The route is now registered in web.php as PATCH /payments/{payment}/mark-paid.
    public function markPaid(Payment $payment)
    {
        $payment->update([
            'status'    => 'completed',
            'paid_date' => now(),
        ]);

        return redirect()->back()->with('success', 'Payment marked as paid.');
    }

    // FIX #25 — the route admin.payments.complete was registered in web.php but
    // this method did not exist, causing a fatal error on every click. Maps to
    // the same action as markPaid so both route names work.
    public function complete(Payment $payment)
    {
        return $this->markPaid($payment);
    }
}