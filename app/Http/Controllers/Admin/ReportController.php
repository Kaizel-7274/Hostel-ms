<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Block;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Room;
use App\Models\Student;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    // ✅ Fixed: variable names now match what occupancy.blade.php expects
    public function occupancy()
    {
        $rooms  = Room::with('block', 'activeBookings.student.user')->get();
        $blocks = Block::with('rooms')->get();

        // ✅ $summary — used by summary cards + rate bar
        $summary = [
            'total_rooms'       => $rooms->count(),
            'occupied_rooms'    => $rooms->where('status', 'occupied')->count(),
            'available_rooms'   => $rooms->where('status', 'available')->count(),
            'maintenance_rooms' => $rooms->where('status', 'maintenance')->count(),
            'total_capacity'    => $rooms->sum('capacity'),
            'total_occupants'   => $rooms->sum('occupied'),
            'occupancy_rate'    => $rooms->sum('capacity') > 0
                ? round(($rooms->sum('occupied') / $rooms->sum('capacity')) * 100)
                : 0,
        ];

        // ✅ $blockStats — used by block-wise table
        $blockStats = $blocks->map(fn($b) => [
            'name'            => $b->name,
            'total_rooms'     => $b->rooms->count(),
            'occupied_rooms'  => $b->rooms->where('status', 'occupied')->count(),
            'available_rooms' => $b->rooms->where('status', 'available')->count(),
            'occupants'       => $b->rooms->sum('occupied'),
            'total_capacity'  => $b->rooms->sum('capacity'),
        ]);

        // ✅ $roomTypeStats — used by room type breakdown
        $roomTypeStats = $rooms->groupBy('type')->map(fn($g) => [
            'total_rooms'    => $g->count(),
            'occupants'      => $g->sum('occupied'),
            'total_capacity' => $g->sum('capacity'),
        ]);

        // ✅ $studentStats — used by student status counts
        $studentStats = [
            'active'    => Student::where('status', 'active')->count(),
            'inactive'  => Student::where('status', 'inactive')->count(),
            'suspended' => Student::where('status', 'suspended')->count(),
        ];

        return view('admin.reports.occupancy',   // ✅ fixed path
            compact('summary', 'blockStats', 'roomTypeStats', 'studentStats', 'rooms'));
    }

    // ✅ Fixed: variable names now match what payments.blade.php expects
    public function payments(Request $request)
    {
        $from = $request->get('from', now()->startOfMonth()->format('Y-m-d'));
        $to   = $request->get('to',   now()->format('Y-m-d'));
        $type = $request->type;

        $base = Payment::whereBetween('created_at', [$from.' 00:00:00', $to.' 23:59:59'])
                    ->when($type, fn($q) => $q->where('type', $type));

        $collected      = (clone $base)->where('status', 'completed')->sum('amount');
        $pending        = (clone $base)->where('status', 'pending')->sum('amount');
        $overdue        = (clone $base)->where('status', 'overdue')->sum('amount');
        $expected       = (clone $base)->sum('amount');
        $collectionRate = $expected > 0 ? round(($collected / $expected) * 100) : 0;

        // ✅ $summary — used by summary cards + collection bar
        $summary = [
            'collected'       => $collected,
            'pending'         => $pending,
            'overdue'         => $overdue,
            'expected'        => $expected,
            'collected_count' => (clone $base)->where('status', 'completed')->count(),
            'pending_count'   => (clone $base)->where('status', 'pending')->count(),
            'overdue_count'   => (clone $base)->where('status', 'overdue')->count(),
            'collection_rate' => $collectionRate,
        ];

        // ✅ $monthlyBreakdown — used by monthly table
        $monthlyBreakdown = Payment::selectRaw("
                strftime('%Y-%m', created_at) as month,
                SUM(CASE WHEN status='completed' THEN amount ELSE 0 END) as collected,
                SUM(CASE WHEN status='pending'   THEN amount ELSE 0 END) as pending,
                SUM(amount) as expected")
            ->groupBy('month')
            ->orderBy('month', 'desc')
            ->limit(6)
            ->get();

        // ✅ $typeBreakdown — used by payment type bars
        $typeBreakdown = Payment::selectRaw('type, COUNT(*) as count, SUM(amount) as total')
            ->groupBy('type')
            ->get()
            ->keyBy('type');

        // ✅ $methodBreakdown — used by payment method table
        $methodBreakdown = Payment::where('status', 'completed')
            ->selectRaw('payment_method, COUNT(*) as count, SUM(amount) as total')
            ->groupBy('payment_method')
            ->get()
            ->keyBy('payment_method');

        // ✅ $topDebtors — used by outstanding balances table
        $topDebtors = Payment::with('student.user', 'student.activeBooking.room')
            ->whereIn('status', ['pending', 'overdue'])
            ->selectRaw('student_id,
                SUM(amount) as total_owed,
                COUNT(*) as transaction_count,
                MIN(due_date) as oldest_due')
            ->groupBy('student_id')
            ->orderByDesc('total_owed')
            ->limit(10)
            ->get();

        // ✅ $recentTransactions — used by recent transactions table
        $recentTransactions = Payment::with('student.user')
            ->where('status', 'completed')
            ->latest()
            ->limit(15)
            ->get();

        return view('admin.reports.payments',    // ✅ fixed path
            compact(
                'summary', 'monthlyBreakdown', 'typeBreakdown',
                'methodBreakdown', 'topDebtors', 'recentTransactions'
            ));
    }

    public function index()
    {
        return view('admin.reports.index');
    }
}