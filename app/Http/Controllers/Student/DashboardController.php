<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    // FIX #47 — the original student dashboard route was an inline closure in
    // web.php that called view('student.dashboard') with zero data.
    // The Blade view then called Auth::user()->student->... directly, firing
    // multiple separate queries (one per relationship) with no eager loading.
    // This controller resolves everything in one eager-loaded query.
    public function index()
    {
        $user    = Auth::user();
        $student = $user->student;

        // Single query covering all relationships the dashboard view needs.
        $student->load([
            'activeBooking.room.block',
            'payments',
            'maintenanceRequests',
            'complaints',
        ]);

        $activeBooking = $student->activeBooking;

        $recentPayments    = $student->payments->sortByDesc('created_at')->take(3);
        $recentMaintenance = $student->maintenanceRequests->sortByDesc('created_at')->take(2);

        // FIX #56 — use query builder instead of collection filtering to avoid inefficient
        // in-memory filtering that scales poorly with large datasets.
        $stats = [
            'active_bookings'     => $student->bookings()
                                        ->whereIn('status', ['active', 'confirmed'])->count(),
            'pending_payments'    => $student->payments()
                                        ->where('status', 'pending')->count(),
            'pending_maintenance' => $student->maintenanceRequests()
                                        ->where('status', 'pending')->count(),
            'open_complaints'     => $student->complaints()
                                        ->where('status', 'pending')->count(),
        ];

        return view('student.dashboard', compact(
            'student', 'activeBooking', 'recentPayments', 'recentMaintenance', 'stats'
        ));
    }
}
