<?php

namespace App\Http\Controllers;

use App\Models\{MaintenanceRequest, Room, Student};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MaintenanceController extends Controller
{
    public function index(Request $request)
    {
        $requests = MaintenanceRequest::with(['student.user', 'room'])
            ->when($request->search, fn($q) =>
                $q->where('title', 'like', "%{$request->search}%")
                  ->orWhereHas('room', fn($q) =>
                    $q->where('room_number', 'like', "%{$request->search}%")))
            ->when($request->status,   fn($q) => $q->where('status',   $request->status))
            ->when($request->priority, fn($q) => $q->where('priority', $request->priority))
            ->when($request->category, fn($q) => $q->where('category', $request->category))
            ->latest()->paginate(15);

        $stats = [
            'pending'     => MaintenanceRequest::where('status', 'pending')->count(),
            'in_progress' => MaintenanceRequest::where('status', 'in_progress')->count(),
            'completed'   => MaintenanceRequest::where('status', 'completed')->count(),
            'urgent'      => MaintenanceRequest::where('priority', 'urgent')
                                ->where('status', 'pending')->count(),
        ];

        return view('admin.maintenance.index', compact('requests', 'stats'));
    }

    public function create()
    {
        $students = Student::with('user')->where('status', 'active')->get();
        $rooms    = Room::with('block')->get();
        return view('admin.maintenance.create', compact('students', 'rooms'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id'  => 'required|exists:students,id',
            'room_id'     => 'required|exists:rooms,id',
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'priority'    => 'required|in:low,medium,high,urgent',
            // FIX #57 — validate category against allowed values to prevent arbitrary data
            'category'    => 'required|in:plumbing,electrical,furniture,cleaning,pest_control,safety,other',
        ]);

        MaintenanceRequest::create([
            'student_id'    => $request->student_id,
            'room_id'       => $request->room_id,
            'title'         => $request->title,
            'description'   => $request->description,
            'priority'      => $request->priority,
            'category'      => $request->category,
            'reported_date' => now(),
            'status'        => 'pending',
        ]);

        return redirect()->route('admin.maintenance.index')
            ->with('success', 'Maintenance request created successfully.');
    }

    public function show(MaintenanceRequest $maintenanceRequest)
    {
        $maintenanceRequest->load(['student.user', 'room']);
        return view('admin.maintenance.show', compact('maintenanceRequest'));
    }

    // FIX #5 — the original called $maintenanceRequest->update($request->all())
    // with zero validation. Any field, including student_id and room_id, could
    // be overwritten. Now only the safe, validated subset is written.
    public function update(Request $request, MaintenanceRequest $maintenanceRequest)
    {
        $request->validate([
            'status'      => 'sometimes|in:pending,in_progress,completed,cancelled',
            'priority'    => 'sometimes|in:low,medium,high,urgent',
            'admin_notes' => 'nullable|string',
        ]);

        $data = $request->only(['status', 'priority', 'admin_notes']);

        if (($data['status'] ?? null) === 'completed' && ! $maintenanceRequest->resolved_date) {
            $data['resolved_date'] = now();
        }

        $maintenanceRequest->update($data);

        return redirect()->route('admin.maintenance.index')
            ->with('success', 'Maintenance request updated successfully.');
    }

    public function destroy(MaintenanceRequest $maintenanceRequest)
    {
        $maintenanceRequest->delete();
        return redirect()->route('admin.maintenance.index')
            ->with('success', 'Maintenance request deleted.');
    }

    public function pending(Request $request)
    {
        $requests = MaintenanceRequest::with(['student.user', 'room'])
            ->where('status', 'pending')
            ->when($request->priority, fn($q) => $q->where('priority', $request->priority))
            // Correct priority ordering using CASE (same fix as DashboardController #7)
            ->orderByRaw("CASE priority
                WHEN 'urgent' THEN 1
                WHEN 'high'   THEN 2
                WHEN 'medium' THEN 3
                ELSE               4
            END")
            ->orderBy('reported_date', 'asc')
            ->paginate(12);

        return view('admin.maintenance.pending', compact('requests'));
    }

    // FIX #26 — route admin.maintenance.in_progress was registered but this
    // method was absent, causing a fatal error on every visit.
    public function inProgress(Request $request)
    {
        $requests = MaintenanceRequest::with(['student.user', 'room'])
            ->where('status', 'in_progress')
            ->orderByRaw("CASE priority
                WHEN 'urgent' THEN 1
                WHEN 'high'   THEN 2
                WHEN 'medium' THEN 3
                ELSE               4
            END")
            ->paginate(15);

        return view('admin.maintenance.in_progress', compact('requests'));
    }

    public function updateStatus(Request $request, MaintenanceRequest $maintenanceRequest)
    {
        $request->validate([
            'status' => 'required|in:pending,in_progress,completed,cancelled',
        ]);

        $data = ['status' => $request->status];

        if ($request->status === 'completed') {
            $data['resolved_date'] = now();
        }

        if ($request->filled('admin_notes')) {
            $data['admin_notes'] = $request->admin_notes;
        }

        $maintenanceRequest->update($data);

        return redirect()->back()->with('success', 'Request status updated.');
    }

    // FIX #26 — route admin.maintenance.complete was registered but this
    // method was absent.
    public function complete(MaintenanceRequest $maintenanceRequest)
    {
        $maintenanceRequest->update([
            'status'        => 'completed',
            'resolved_date' => now(),
        ]);

        return redirect()->back()->with('success', 'Request marked as completed.');
    }

    // ── Student-facing ────────────────────────────────────────────────────────

    public function studentIndex()
    {
        $requests = Auth::user()->student
            ->maintenanceRequests()->with('room')->latest()->get();

        return view('student.maintenance.index', compact('requests'));
    }

    // FIX #53 — the original inline web.php closure showed the form to any
    // authenticated student regardless of whether they had an active booking.
    // The actual store checks for a booking, so the form would submit then
    // immediately fail. Now we redirect early with a clear message.
    public function studentCreate()
    {
        $student       = Auth::user()->student;
        $activeBooking = $student->activeBooking;

        if (! $activeBooking) {
            return redirect()->route('student.maintenance')
                ->withErrors(['error' => 'You must have an active booking to submit a maintenance request.']);
        }

        return view('student.maintenance.create', compact('activeBooking'));
    }

    // FIX #53 — the inline web.php closure required room_id as a form field,
    // but the student create form has no room_id input (the room is derived from
    // the student's active booking). The closure would always fail validation.
    // This method derives room_id from the booking instead.
    public function studentStore(Request $request)
    {
        $request->validate([
            'title'          => 'required|string|max:255',
            // FIX #57 — validate category against allowed values for data integrity
            'category'       => 'required|in:plumbing,electrical,furniture,cleaning,pest_control,safety,other',
            'priority'       => 'required|in:low,medium,high,urgent',
            'description'    => 'required|string',
            // FIX #58 — add maximum length to preferred_time field
            'preferred_time' => 'nullable|string|max:255',
        ]);

        $student = Auth::user()->student;
        $booking = $student->activeBooking;

        if (! $booking) {
            return back()->withErrors(['error' => 'You must have an active booking to submit a request.']);
        }

        MaintenanceRequest::create([
            'student_id'     => $student->id,
            'room_id'        => $booking->room_id,
            'title'          => $request->title,
            'category'       => $request->category,
            'priority'       => $request->priority,
            'description'    => $request->description,
            'preferred_time' => $request->preferred_time,
            'reported_date'  => now(),
            'status'         => 'pending',
        ]);

        return redirect()->route('student.maintenance')
            ->with('success', 'Maintenance request submitted successfully.');
    }

    public function studentCancel(MaintenanceRequest $maintenanceRequest)
    {
        if ($maintenanceRequest->student_id !== Auth::user()->student->id) {
            abort(403);
        }

        $maintenanceRequest->update(['status' => 'cancelled']);

        return redirect()->route('student.maintenance')
            ->with('success', 'Request cancelled.');
    }
}