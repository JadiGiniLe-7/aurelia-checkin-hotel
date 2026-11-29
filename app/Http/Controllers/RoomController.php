<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\RoomType;
use App\Http\Requests\RoomRequest;
use App\Support\StatusLabel;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $rooms = Room::with('roomType')->select('rooms.*');
            return DataTables::of($rooms)
                ->addColumn('type_name', fn($r) => $r->roomType->name)
                ->addColumn('price', fn($r) => 'Rp ' . number_format($r->roomType->price_per_night, 0, ',', '.'))
                ->addColumn('status_badge', function ($r) {
                    $map = [
                        'available'   => 'success',
                        'occupied'    => 'danger',
                        'maintenance' => 'warning',
                    ];
                    $color = $map[$r->status] ?? 'secondary';
                    return "<span class='badge bg-{$color}'>" . e(StatusLabel::format($r->status)) . '</span>';
                })
                ->addColumn('action', function ($r) {
                    $edit = auth()->user()->can('rooms.edit')
                        ? "<a href='".route('rooms.edit', $r->id_room)."' class='btn btn-sm btn-warning'>Edit</a>"
                        : '';
                    $del = auth()->user()->can('rooms.delete')
                        ? "<button class='btn btn-sm btn-danger btn-delete' data-id='{$r->id_room}'>Hapus</button>"
                        : '';
                    return $edit . ' ' . $del;
                })
                ->rawColumns(['status_badge', 'action'])
                ->make(true);
        }

        $roomTypes = RoomType::all();
        return view('rooms.index', compact('roomTypes'));
    }

    public function create()
    {
        $roomTypes = RoomType::all();
        return view('rooms.create', compact('roomTypes'));
    }

    public function store(RoomRequest $request)
    {
        Room::create($request->validated());
        return redirect()->route('rooms.index')->with('success', 'Kamar berhasil ditambahkan.');
    }

    public function edit(Room $room)
    {
        $roomTypes = RoomType::all();
        return view('rooms.edit', compact('room', 'roomTypes'));
    }

    public function update(RoomRequest $request, Room $room)
    {
        $room->update($request->validated());
        return redirect()->route('rooms.index')->with('success', 'Kamar berhasil diperbarui.');
    }

    public function destroy(Room $room)
    {
        if ($room->bookings()->whereIn('status', ['pending', 'checked_in'])->exists()) {
            return response()->json(['message' => 'Kamar tidak dapat dihapus karena masih ada booking aktif.'], 422);
        }
        $room->delete();
        return response()->json(['message' => 'Kamar berhasil dihapus.']);
    }
}
