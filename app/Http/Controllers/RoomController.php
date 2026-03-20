<?php

namespace App\Http\Controllers;

use App\Models\{Block, Room};
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function index(Request $request)
    {
        $blocks = Block::all();

        $rooms = Room::with('block')
            ->when($request->search,  fn($q) => $q->where('room_number', 'like', "%{$request->search}%"))
            ->when($request->block,   fn($q) => $q->where('block_id', $request->block))
            ->when($request->status,  fn($q) => $q->where('status', $request->status))
            ->when($request->type,    fn($q) => $q->where('type', $request->type))
            ->paginate(20);

        // FIX #35 — the original used $rooms->getCollection()->where('status','available')->count()
        // which only counts rooms on the current page. A hostel with 100 rooms across 5 pages
        // would show wildly wrong summary card numbers on pages 2+.
        // These counts query the full table regardless of pagination.
        $summaryCounts = [
            'available'   => Room::where('status', 'available')->count(),
            'occupied'    => Room::where('status', 'occupied')->count(),
            'maintenance' => Room::where('status', 'maintenance')->count(),
        ];

        return view('admin.rooms.index', compact('rooms', 'blocks', 'summaryCounts'));
    }

    public function create()
    {
        $blocks = Block::all();
        return view('admin.rooms.create', compact('blocks'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'block_id'              => 'required|exists:blocks,id',
            'room_number'           => 'required|string|max:50|unique:rooms',
            'floor'                 => 'required|integer|min:0',
            'type'                  => 'required|in:single,double,triple',
            'capacity'              => 'required|integer|min:1|max:6',
            'rent_per_month'        => 'required|numeric|min:0',
            'description'           => 'nullable|string',
            'has_ac'                => 'nullable|boolean',
            'has_wifi'              => 'nullable|boolean',
            'has_attached_bathroom' => 'nullable|boolean',
            'has_wardrobe'          => 'nullable|boolean',
            'has_study_table'       => 'nullable|boolean',
        ]);

        Room::create([
            ...$request->only([
                'block_id', 'room_number', 'floor', 'type',
                'capacity', 'rent_per_month', 'description',
            ]),
            'has_ac'                => $request->boolean('has_ac'),
            'has_wifi'              => $request->boolean('has_wifi'),
            'has_attached_bathroom' => $request->boolean('has_attached_bathroom'),
            'has_wardrobe'          => $request->boolean('has_wardrobe'),
            'has_study_table'       => $request->boolean('has_study_table'),
            'status'                => $request->status ?? 'available',
            'occupied'              => 0,
        ]);

        return redirect()->route('admin.rooms.index')
            ->with('success', 'Room created successfully.');
    }

    public function show(Room $room)
    {
        $room->load('block', 'bookings.student.user', 'maintenanceRequests');
        return view('admin.rooms.show', compact('room'));
    }

    public function edit(Room $room)
    {
        $blocks = Block::all();
        return view('admin.rooms.edit', compact('room', 'blocks'));
    }

    public function update(Request $request, Room $room)
    {
        $request->validate([
            'block_id'              => 'required|exists:blocks,id',
            'room_number'           => 'required|string|max:50|unique:rooms,room_number,' . $room->id,
            'floor'                 => 'required|integer|min:0',
            'type'                  => 'required|in:single,double,triple',
            'capacity'              => 'required|integer|min:1|max:6',
            'status'                => 'required|in:available,occupied,maintenance',
            'rent_per_month'        => 'required|numeric|min:0',
            'description'           => 'nullable|string',
        ]);

        $room->update([
            ...$request->only([
                'block_id', 'room_number', 'floor', 'type',
                'capacity', 'status', 'rent_per_month', 'description',
            ]),
            'has_ac'                => $request->boolean('has_ac'),
            'has_wifi'              => $request->boolean('has_wifi'),
            'has_attached_bathroom' => $request->boolean('has_attached_bathroom'),
            'has_wardrobe'          => $request->boolean('has_wardrobe'),
            'has_study_table'       => $request->boolean('has_study_table'),
        ]);

        return redirect()->route('admin.rooms.index')
            ->with('success', 'Room updated successfully.');
    }

    public function destroy(Room $room)
    {
        // FIX #6 — prevent deleting a room that has active bookings.
        // The original deleted unconditionally, leaving room.occupied counts
        // corrupted and payments referencing a now-deleted room.
        $activeBookings = $room->bookings()
            ->whereIn('status', ['active', 'confirmed', 'pending'])
            ->count();

        if ($activeBookings > 0) {
            return back()->withErrors([
                'error' => 'Cannot delete a room with active bookings. Resolve all bookings first.',
            ]);
        }

        $room->delete();

        return redirect()->route('admin.rooms.index')
            ->with('success', 'Room deleted successfully.');
    }

    public function available(Request $request)
    {
        $blocks = Block::all();

        $rooms = Room::with('block')
            ->where('status', 'available')
            ->whereRaw('occupied < capacity')
            ->when($request->block,    fn($q) => $q->where('block_id', $request->block))
            ->when($request->type,     fn($q) => $q->where('type', $request->type))
            ->when($request->max_rent, fn($q) => $q->where('rent_per_month', '<=', $request->max_rent))
            ->paginate(12);

        return view('admin.rooms.available', compact('rooms', 'blocks'));
    }
}