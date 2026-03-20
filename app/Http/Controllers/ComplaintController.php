<?php

namespace App\Http\Controllers;

use App\Models\{Complaint, Student};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ComplaintController extends Controller
{
    public function index(Request $request)
    {
        $complaints = Complaint::with('student.user')
            ->when($request->search, fn($q) =>
                $q->whereHas('student.user', fn($q) =>
                    $q->where('name', 'like', "%{$request->search}%"))
                  ->orWhere('title', 'like', "%{$request->search}%"))
            ->when($request->status,   fn($q) => $q->where('status',   $request->status))
            ->when($request->category, fn($q) => $q->where('category', $request->category))
            ->latest()->paginate(15);

        $stats = [
            'pending'      => Complaint::where('status', 'pending')->count(),
            'under_review' => Complaint::where('status', 'under_review')->count(),
            'resolved'     => Complaint::where('status', 'resolved')->count(),
            'total'        => Complaint::count(),
        ];

        return view('admin.complaints.index', compact('complaints', 'stats'));
    }

    public function create()
    {
        $students = Student::with('user')->where('status', 'active')->get();
        return view('admin.complaints.create', compact('students'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id'  => 'required|exists:students,id',
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'category'    => 'required|in:noise,cleanliness,facilities,safety,harassment,staff,other',
        ]);

        Complaint::create([
            'student_id'     => $request->student_id,
            'title'          => $request->title,
            'description'    => $request->description,
            'category'       => $request->category,
            'complaint_date' => now(),
            'status'         => 'pending',
        ]);

        return redirect()->route('admin.complaints.index')
            ->with('success', 'Complaint created successfully.');
    }

    public function show(Complaint $complaint)
    {
        $complaint->load('student.user');
        return view('admin.complaints.show', compact('complaint'));
    }

    // FIX #4 — the original called $complaint->update($request->all()) with no
    // validation, allowing any column (including student_id) to be overwritten.
    public function update(Request $request, Complaint $complaint)
    {
        $request->validate([
            'status'         => 'sometimes|in:pending,under_review,resolved,dismissed',
            'admin_response' => 'sometimes|nullable|string',
        ]);

        $data = $request->only(['status', 'admin_response']);

        if (($data['status'] ?? null) === 'resolved' && ! $complaint->resolved_date) {
            $data['resolved_date'] = now();
        }

        $complaint->update($data);

        return redirect()->route('admin.complaints.index')
            ->with('success', 'Complaint updated successfully.');
    }

    public function destroy(Complaint $complaint)
    {
        $complaint->delete();
        return redirect()->route('admin.complaints.index')
            ->with('success', 'Complaint deleted.');
    }

    public function pending()
    {
        $complaints = Complaint::with('student.user')
            ->whereIn('status', ['pending', 'under_review'])
            ->latest()->paginate(12);

        $pendingCount     = Complaint::where('status', 'pending')->count();
        $underReviewCount = Complaint::where('status', 'under_review')->count();

        return view('admin.complaints.pending',
            compact('complaints', 'pendingCount', 'underReviewCount'));
    }

    // FIX #32 — route admin.complaints.updateStatus was called by every action
    // button in complaints/index and complaints/pending views, but this method
    // did not exist in the original controller, so every status-change button
    // threw a fatal "Method not found" error.
    public function updateStatus(Request $request, Complaint $complaint)
    {
        $request->validate([
            'status' => 'required|in:pending,under_review,resolved,dismissed',
        ]);

        $data = ['status' => $request->status];

        if ($request->status === 'resolved') {
            $data['resolved_date'] = now();
        }

        $complaint->update($data);

        return redirect()->back()->with('success', 'Complaint status updated.');
    }

    // FIX #33 — route admin.complaints.respond was called by every respond form
    // in complaints/index and complaints/pending views, but this method did not
    // exist. Every admin response attempt threw a fatal error.
    // Also note: this only works now that admin_response is in $fillable (FIX #10).
    public function respond(Request $request, Complaint $complaint)
    {
        $request->validate([
            'admin_response' => 'required|string',
        ]);

        $complaint->update(['admin_response' => $request->admin_response]);

        return redirect()->back()->with('success', 'Response sent.');
    }

    // FIX #28 — routes admin.complaints.review, .resolve, and .reject were all
    // registered in web.php but none of the corresponding methods existed,
    // making those three routes permanently broken.
    public function review(Complaint $complaint)
    {
        $complaint->update(['status' => 'under_review']);
        return redirect()->back()->with('success', 'Complaint marked as under review.');
    }

    public function resolve(Complaint $complaint)
    {
        $complaint->update(['status' => 'resolved', 'resolved_date' => now()]);
        return redirect()->back()->with('success', 'Complaint resolved.');
    }

    public function reject(Complaint $complaint)
    {
        $complaint->update(['status' => 'dismissed']);
        return redirect()->back()->with('success', 'Complaint dismissed.');
    }

    // ── Student-facing ────────────────────────────────────────────────────────

    public function studentIndex()
    {
        $complaints = Auth::user()->student->complaints()->latest()->get();
        return view('student.complaints.index', compact('complaints'));
    }

    public function studentCreate()
    {
        return view('student.complaints.create');
    }

    // FIX #51 — the inline web.php closure validated categories as
    // 'in:room,facility,staff,food,other', but the student complaints/create
    // view submits 'noise,cleanliness,facilities,safety,harassment,staff,other'.
    // Almost every submission was rejected by the wrong validation rule.
    // This controller method uses the correct category list that matches the view.
    public function studentStore(Request $request)
    {
        $request->validate([
            'category'           => 'required|in:noise,cleanliness,facilities,safety,harassment,staff,other',
            'title'              => 'required|string|max:255',
            'complaint_date'     => 'required|date|before_or_equal:today',
            'description'        => 'required|string',
            'desired_resolution' => 'nullable|string',
            'is_anonymous'       => 'nullable|boolean',
        ]);

        Complaint::create([
            'student_id'         => Auth::user()->student->id,
            'category'           => $request->category,
            'title'              => $request->title,
            'complaint_date'     => $request->complaint_date,
            'description'        => $request->description,
            'desired_resolution' => $request->desired_resolution,
            'is_anonymous'       => $request->boolean('is_anonymous'),
            'status'             => 'pending',
        ]);

        return redirect()->route('student.complaints')
            ->with('success', 'Complaint submitted successfully.');
    }
}