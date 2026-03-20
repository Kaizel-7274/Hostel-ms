<?php

namespace App\Http\Controllers;

use App\Models\Notice;
use Illuminate\Http\Request;

class NoticeController extends Controller
{
    public function index(Request $request)
    {
        $notices = Notice::when($request->search,   fn($q) =>
                        $q->where('title', 'like', "%{$request->search}%"))
            ->when($request->category, fn($q) => $q->where('category', $request->category))
            ->when($request->status,   fn($q) => $q->where('status',   $request->status))
            ->latest()->paginate(12);

        return view('admin.notices.index', compact('notices'));
    }

    public function create()
    {
        return view('admin.notices.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'      => 'required|string|max:255',
            'content'    => 'required|string',
            'category'   => 'required|in:general,maintenance,payment,rules,emergency,event',
            'status'     => 'required|in:active,inactive',
            'expires_at' => 'nullable|date|after:today',
            'is_pinned'  => 'nullable|boolean',
        ]);

        Notice::create([
            'title'      => $request->title,
            'content'    => $request->content,
            'category'   => $request->category,
            'status'     => $request->status,
            'expires_at' => $request->expires_at,
            'is_pinned'  => $request->boolean('is_pinned'),
            'admin_id'   => auth()->id(),
        ]);

        return redirect()->route('admin.notices.index')
            ->with('success', 'Notice posted successfully.');
    }

    public function show(Notice $notice)
    {
        return view('admin.notices.show', compact('notice'));
    }

    public function edit(Notice $notice)
    {
        return view('admin.notices.edit', compact('notice'));
    }

    public function update(Request $request, Notice $notice)
    {
        $request->validate([
            'title'      => 'required|string|max:255',
            'content'    => 'required|string',
            'category'   => 'required|in:general,maintenance,payment,rules,emergency,event',
            'status'     => 'required|in:active,inactive',
            'expires_at' => 'nullable|date',
            'is_pinned'  => 'nullable|boolean',
        ]);

        $notice->update([
            'title'      => $request->title,
            'content'    => $request->content,
            'category'   => $request->category,
            'status'     => $request->status,
            'expires_at' => $request->expires_at,
            'is_pinned'  => $request->boolean('is_pinned'),
        ]);

        return redirect()->route('admin.notices.index')
            ->with('success', 'Notice updated successfully.');
    }

    public function destroy(Notice $notice)
    {
        $notice->delete();
        return redirect()->route('admin.notices.index')
            ->with('success', 'Notice deleted successfully.');
    }

    // FIX #27 — route admin.notices.active was registered in web.php but this
    // method was absent, causing a fatal error on every visit.
    public function active(Request $request)
    {
        $notices = Notice::where('status', 'active')
            ->where(fn($q) =>
                $q->whereNull('expires_at')
                  ->orWhere('expires_at', '>=', now()))
            ->when($request->category, fn($q) => $q->where('category', $request->category))
            ->orderByDesc('is_pinned')
            ->latest()
            ->paginate(12);

        return view('admin.notices.active', compact('notices'));
    }

    // FIX #27 — route admin.notices.toggle_active pointed to toggleActive() but
    // the original controller only had toggleStatus(). The route always 404'd.
    // Renamed to match the route definition; toggleStatus() kept as alias.
    public function toggleActive(Notice $notice)
    {
        $notice->update([
            'status' => $notice->status === 'active' ? 'inactive' : 'active',
        ]);

        return redirect()->back()->with('success', 'Notice status updated.');
    }

    // FIX #31 — the original public() method called Notice::active()->with('createdBy').
    // The Notice model has no createdBy() relationship (it has admin()). This threw
    // an "Call to undefined relationship" exception for every student visiting /notices.
    // Removed the with() call entirely — the public view does not display the author.
    public function public(Request $request)
    {
        $notices = Notice::where('status', 'active')
            ->where(fn($q) =>
                $q->whereNull('expires_at')
                  ->orWhere('expires_at', '>=', now()))
            ->when($request->category, fn($q) => $q->where('category', $request->category))
            ->orderByDesc('is_pinned')
            ->latest()
            ->paginate(12);

        return view('student.notices.index', compact('notices'));
    }
}