<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name'                    => 'required|string|max:255',
            'email'                   => 'required|string|email|max:255|unique:users',
            'password'                => 'required|string|min:8|confirmed',
            'phone'                   => 'nullable|string|max:20',
            'student_id'              => 'required|string|unique:students',
            'course'                  => 'required|string|max:255',
            'year'                    => 'required|string|max:50',
            // FIX #1 & #43 — gender was missing from validation entirely.
            // Every self-registered student had gender = null in the database,
            // breaking block gender-matching and profile display across the app.
            'gender'                  => 'required|in:male,female',
            'date_of_birth'           => 'required|date',
            'address'                 => 'required|string',
            'emergency_contact_name'  => 'required|string|max:255',
            'emergency_contact_phone' => 'required|string|max:20',
            'id_card_number'          => 'required|string|unique:students',
        ]);

        // FIX #2 — the original had no DB transaction. If Student::create() threw
        // (e.g. a unique constraint on student_id), the User record was already
        // committed to the database and could never be cleaned up, leaving an
        // orphaned login account with no student profile attached.
        DB::beginTransaction();

        try {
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
                'gender'                  => $request->gender, // FIX #1
                'date_of_birth'           => $request->date_of_birth,
                'address'                 => $request->address,
                'emergency_contact_name'  => $request->emergency_contact_name,
                'emergency_contact_phone' => $request->emergency_contact_phone,
                'id_card_number'          => $request->id_card_number,
                'status'                  => 'active',
            ]);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return back()
                ->withErrors(['error' => 'Registration failed. Please try again.'])
                ->withInput();
        }

        Auth::login($user);

        return redirect('/student/dashboard');
    }
}