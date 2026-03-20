<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();

        if (! Auth::check() || ! $user || ! $user->isStudent()) {
            return redirect('/login')
                ->with('error', 'Access denied. Student privileges required.');
        }

        $student = $user->student;

        if (! $student || $student->status === 'suspended') {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect('/login')
                ->with('error', 'Your account has been suspended. Please contact the hostel office.');
        }

        return $next($request);
    }
}