<?php

use Illuminate\Support\Facades\Route;

// Auth controllers
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

// Admin controllers
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ReportController;

// Student dashboard controller (new - fixes #47)
use App\Http\Controllers\Student\DashboardController as StudentDashboardController;

// Feature controllers (shared by admin + student routes)
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\MaintenanceController;
use App\Http\Controllers\NoticeController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\StudentController;

// ─────────────────────────────────────────────────────────────────────────────
// Public routes
// ─────────────────────────────────────────────────────────────────────────────

Route::get('/', fn() => redirect('/login'));

Route::get('/login',   [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login',  [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/register',  [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

// ─────────────────────────────────────────────────────────────────────────────
// Admin routes
// ─────────────────────────────────────────────────────────────────────────────

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

    // Dashboard
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Reports
    Route::get('/reports',           [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/occupancy', [ReportController::class, 'occupancy'])->name('reports.occupancy');
    Route::get('/reports/payments',  [ReportController::class, 'payments'])->name('reports.payments');

    // ── Students ──────────────────────────────────────────────────────────────
    Route::resource('students', StudentController::class);

    // ── Rooms ─────────────────────────────────────────────────────────────────
    // FIX #25 — static routes MUST be declared before Route::resource().
    // resource() registers GET /rooms/{room} which would intercept the literal
    // string "available" as a route-model binding parameter, returning a 404
    // instead of loading the available rooms page.
    Route::get('rooms/available', [RoomController::class, 'available'])->name('rooms.available');
    Route::resource('rooms', RoomController::class);

    // ── Bookings ──────────────────────────────────────────────────────────────
    // FIX #24 — confirm() now exists in BookingController (it was missing before).
    // FIX #25 — extra action routes registered before resource().
    Route::post('bookings/{booking}/confirm', [BookingController::class, 'confirm'])->name('bookings.confirm');
    Route::post('bookings/{booking}/cancel',  [BookingController::class, 'cancel'])->name('bookings.cancel');
    Route::resource('bookings', BookingController::class);

    // ── Payments ──────────────────────────────────────────────────────────────
    // FIX #25 — "pending" and "overdue" are literal strings that must be
    // declared before resource() or Laravel treats them as {payment} IDs.
    // The original had resource() first, so these routes were NEVER reached —
    // clicking "Pending" in the nav loaded the wrong page or threw a 404.
    Route::get('payments/pending',               [PaymentController::class, 'pending'])->name('payments.pending');
    Route::get('payments/overdue',               [PaymentController::class, 'overdue'])->name('payments.overdue');
    // FIX #34 — markPaid had no registered route; every "Mark Paid" button threw RouteNotFoundException.
    Route::patch('payments/{payment}/mark-paid', [PaymentController::class, 'markPaid'])->name('payments.markPaid');
    // FIX #25 — complete() now exists (was missing before).
    Route::post('payments/{payment}/complete',   [PaymentController::class, 'complete'])->name('payments.complete');
    Route::get('payments/{payment}/receipt',     [PaymentController::class, 'receipt'])->name('payments.receipt');
    Route::resource('payments', PaymentController::class);

    // ── Maintenance ───────────────────────────────────────────────────────────
    // FIX #25 — "pending" and "in-progress" before resource().
    // FIX #26 — inProgress() and complete() now exist in MaintenanceController.
    Route::get('maintenance/pending',                        [MaintenanceController::class, 'pending'])->name('maintenance.pending');
    Route::get('maintenance/in-progress',                    [MaintenanceController::class, 'inProgress'])->name('maintenance.in_progress');
    Route::post('maintenance/{maintenanceRequest}/complete', [MaintenanceController::class, 'complete'])->name('maintenance.complete');
    Route::patch('maintenance/{maintenanceRequest}/status',  [MaintenanceController::class, 'updateStatus'])->name('maintenance.updateStatus');
    Route::resource('maintenance', MaintenanceController::class);

    // ── Notices ───────────────────────────────────────────────────────────────
    // FIX #25 — "active" before resource().
    // FIX #27 — active() and toggleActive() now exist in NoticeController.
    //           The original had toggleStatus() which didn't match the route name toggle_active.
    Route::get('notices/active',                  [NoticeController::class, 'active'])->name('notices.active');
    Route::post('notices/{notice}/toggle-active', [NoticeController::class, 'toggleActive'])->name('notices.toggle_active');
    Route::resource('notices', NoticeController::class);

    // ── Complaints ────────────────────────────────────────────────────────────
    // FIX #25 — "pending" before resource().
    // FIX #28 — review(), resolve(), reject() now exist in ComplaintController.
    // FIX #32 — updateStatus() now exists in ComplaintController.
    // FIX #33 — respond() now exists in ComplaintController.
    Route::get('complaints/pending',                       [ComplaintController::class, 'pending'])->name('complaints.pending');
    Route::patch('complaints/{complaint}/update-status',   [ComplaintController::class, 'updateStatus'])->name('complaints.updateStatus');
    Route::patch('complaints/{complaint}/respond',         [ComplaintController::class, 'respond'])->name('complaints.respond');
    Route::post('complaints/{complaint}/review',           [ComplaintController::class, 'review'])->name('complaints.review');
    Route::post('complaints/{complaint}/resolve',          [ComplaintController::class, 'resolve'])->name('complaints.resolve');
    Route::post('complaints/{complaint}/reject',           [ComplaintController::class, 'reject'])->name('complaints.reject');
    Route::resource('complaints', ComplaintController::class);
});

// ─────────────────────────────────────────────────────────────────────────────
// Student routes
// ─────────────────────────────────────────────────────────────────────────────

Route::middleware(['auth', 'student'])
    ->prefix('student')
    ->name('student.')
    ->group(function () {

    // FIX #47 — was an inline closure returning view('student.dashboard') with
    // zero data. Now uses a real controller that eager-loads everything needed.
    Route::get('/dashboard', [StudentDashboardController::class, 'index'])->name('dashboard');

    // Bookings — read-only list for the student
    // FIX #48 — original returned view('students.bookings') (plural) but the
    // actual file is at student/bookings/index (singular). Changed to the
    // correct path and added block eager-load to prevent N+1 queries (FIX #50).
    Route::get('/bookings', function () {
        $student  = auth()->user()->student;
        $bookings = $student->bookings()
                        ->with('room.block')   // FIX #50 — was missing, caused N+1
                        ->paginate(10);
        return view('student.bookings.index', compact('bookings')); // FIX #48
    })->name('bookings');

    // Payments — read-only list for the student
    Route::get('/payments', function () {
        $student  = auth()->user()->student;
        $payments = $student->payments()->with('booking.room')->paginate(10);
        return view('student.payments.index', compact('payments'));
    })->name('payments');

    // Maintenance — FIX #30/#53
    // Original: inline closures that required room_id from the form and used a
    // different view path than the dedicated controller methods, creating two
    // completely different flows for the same feature. Replaced with the
    // controller methods that derive room_id from the active booking securely.
    Route::get('/maintenance',                              [MaintenanceController::class, 'studentIndex'])->name('maintenance');
    Route::get('/maintenance/create',                       [MaintenanceController::class, 'studentCreate'])->name('maintenance.create');
    Route::post('/maintenance',                             [MaintenanceController::class, 'studentStore'])->name('maintenance.store');
    Route::patch('/maintenance/{maintenanceRequest}/cancel',[MaintenanceController::class, 'studentCancel'])->name('maintenance.cancel');

    // Complaints — FIX #30/#51
    // Original: inline closure validated categories as 'room,facility,staff,food,other'
    // but the student complaints/create form submits 'noise,cleanliness,facilities,
    // safety,harassment,staff,other'. Almost every complaint submission was rejected.
    // The controller method uses the correct matching list.
    Route::get('/complaints',        [ComplaintController::class, 'studentIndex'])->name('complaints');
    Route::get('/complaints/create', [ComplaintController::class, 'studentCreate'])->name('complaints.create');
    Route::post('/complaints',       [ComplaintController::class, 'studentStore'])->name('complaints.store');
});

// ─────────────────────────────────────────────────────────────────────────────
// Shared authenticated routes
// ─────────────────────────────────────────────────────────────────────────────

// FIX #31 — the original inline closure called Notice::active()->with('createdBy').
// Notice has no createdBy() relationship (it has admin()), causing an exception
// for every authenticated user who visited /notices.
// Moved to NoticeController::public() which uses the correct relationship.
Route::middleware(['auth'])
    ->get('/notices', [NoticeController::class, 'public'])
    ->name('notices.public');