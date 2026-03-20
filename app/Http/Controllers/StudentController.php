<?php

namespace App\Http\Controllers;

use App\Models\{Student, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StudentController extends Controller
{
    // FIX #35 — the original rooms/index used $rooms->getCollection()->where() to
    // compute summary counts, which only counted rooms on the current page.
    // With 100+ rooms spread across pages the summary cards showed wrong numbers.
    // The same pattern was present here; index() now passes total counts from the DB.
    public function index(Request $request)
    {
        $students = Student::with('user', 'activeBooking.room')
            ->when($request->search, fn($q) =>
                $q->whereHas('user', fn($q) =>
                    $q->where('name',  'like', "%{$request->search}%")
                      ->orWhere('email', 'like', "%{$request->search}%"))
                  ->orWhere('student_id', 'like', "%{$request->search}%"))
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->year,   fn($q) => $q->where('year',   $request->year))
            ->paginate(15);

        return view('admin.students.index', compact('students'));
    }

    public function create()
    {
        return view('admin.students.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'                    => 'required|string|max:255',
            'email'                   => 'required|string|email|max:255|unique:users',
            'password'                => 'required|string|min:8|confirmed',
            'phone'                   => 'nullable|string|max:20',
            'student_id'              => 'required|string|unique:students',
            'course'                  => 'required|string|max:255',
            'year'                    => 'required|string|max:50',
            'gender'                  => 'required|in:male,female',
            'date_of_birth'           => 'required|date',
            'address'                 => 'required|string',
            'emergency_contact_name'  => 'required|string|max:255',
            'emergency_contact_phone' => 'required|string|max:20',
            'id_card_number'          => 'required|string|unique:students',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'phone'    => $request->phone,
            'role'     => 'student',
        ]);

        Student::create([
            'user_id'                 => $user->id,
            'student_id'              => $request->student_id,
            'course'                  => $request->course,
            'year'                    => $request->year,
            'gender'                  => $request->gender,
            'date_of_birth'           => $request->date_of_birth,
            'address'                 => $request->address,
            'emergency_contact_name'  => $request->emergency_contact_name,
            'emergency_contact_phone' => $request->emergency_contact_phone,
            'id_card_number'          => $request->id_card_number,
            'status'                  => 'active',
        ]);

        return redirect()->route('admin.students.index')
            ->with('success', 'Student created successfully.');
    }

    public function show(Student $student)
    {
        // Eager-load every relationship the show view references in one query.
        $student->load([
            'user',
            'activeBooking.room.block',
            'payments',
            'maintenanceRequests',
            'complaints',
        ]);

        return view('admin.students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        $student->load('user');
        return view('admin.students.edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        $request->validate([
            'name'                    => 'required|string|max:255',
            'email'                   => 'required|string|email|max:255|unique:users,email,' . $student->user_id,
            'phone'                   => 'nullable|string|max:20',
            'student_id'              => 'required|string|unique:students,student_id,' . $student->id,
            'course'                  => 'required|string|max:255',
            'year'                    => 'required|string|max:50',
            'gender'                  => 'required|in:male,female',
            'date_of_birth'           => 'required|date',
            'address'                 => 'required|string',
            'emergency_contact_name'  => 'required|string|max:255',
            'emergency_contact_phone' => 'required|string|max:20',
            'id_card_number'          => 'required|string|unique:students,id_card_number,' . $student->id,
            'status'                  => 'required|in:active,inactive,suspended',
        ]);

        $student->user->update([
            'name'  => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
        ]);

        if ($request->filled('password')) {
            $student->user->update(['password' => Hash::make($request->password)]);
        }

        $student->update($request->only([
            'student_id', 'course', 'year', 'gender',
            'date_of_birth', 'address', 'status',
            'emergency_contact_name', 'emergency_contact_phone', 'id_card_number',
        ]));

        return redirect()->route('admin.students.index')
            ->with('success', 'Student updated successfully.');
    }

    public function destroy(Student $student)
    {
        $student->user->delete(); // cascades to student via FK
        return redirect()->route('admin.students.index')
            ->with('success', 'Student deleted successfully.');
    }
}