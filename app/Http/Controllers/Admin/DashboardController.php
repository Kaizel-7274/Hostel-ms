<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Booking, Complaint, MaintenanceRequest, Payment, Room, Student};

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_students'      => Student::count(),
            'active_students'     => Student::where('status', 'active')->count(),
            'total_rooms'         => Room::count(),
            'available_rooms'     => Room::where('status', 'available')->count(),
            'occupied_rooms'      => Room::where('status', 'occupied')->count(),
            'total_bookings'      => Booking::count(),
            'active_bookings'     => Booking::where('status', 'active')->count(),
            'pending_payments'    => Payment::where('status', 'pending')->count(),
            'pending_maintenance' => MaintenanceRequest::where('status', 'pending')->count(),
            'pending_complaints'  => Complaint::where('status', 'pending')->count(),
            'total_revenue'       => Payment::where('status', 'completed')->sum('amount'),
        ];

        $recentBookings = Booking::with(['student.user', 'room'])
            ->latest()->take(5)->get();

        // FIX #7 — correct priority ordering using CASE (SQLite safe)
        $maintenanceRequests = MaintenanceRequest::with(['student.user', 'room'])
            ->where('status', 'pending')
            ->orderByRaw("CASE priority
                WHEN 'urgent' THEN 1
                WHEN 'high'   THEN 2
                WHEN 'medium' THEN 3
                ELSE               4
            END")
            ->take(5)->get();

        $recentComplaints = Complaint::with('student.user')
            ->where('status', 'pending')
            ->orderBy('complaint_date', 'desc')
            ->take(5)->get();

        return view('admin.dashboard', compact(
            'stats', 'recentBookings', 'maintenanceRequests', 'recentComplaints'
        ));
    }
}