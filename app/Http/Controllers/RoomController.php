<?php

namespace App\Http\Controllers;

use App\Models\Facility;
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
                    $user = request()->user();
                    $detail = "<a href='".route('rooms.show', $r->id_room)."' class='btn btn-sm btn-info'>Detail</a>";
                    $edit = $user?->can('rooms.edit')
                        ? "<a href='".route('rooms.edit', $r->id_room)."' class='btn btn-sm btn-warning'>Edit</a>"
                        : '';
                    $del = $user?->can('rooms.delete')
                        ? "<button class='btn btn-sm btn-danger btn-delete' data-id='{$r->id_room}'>Hapus</button>"
                        : '';
                    return trim($detail . ' ' . $edit . ' ' . $del);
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
        $facilities = Facility::orderBy('name')->get();
        return view('rooms.create', compact('roomTypes', 'facilities'));
    }

    public function store(RoomRequest $request)
    {
        $data = $request->validated();
        $facilityIds = $data['facilities'] ?? [];
        unset($data['facilities']);

        $room = Room::create($data);
        $room->facilities()->sync($facilityIds);

        return redirect()->route('rooms.index')->with('success', 'Kamar berhasil ditambahkan.');
    }

    public function show(Room $room)
    {
        $room->load([
            'roomType',
            'roomFacilities.facility',
            'bookings' => fn($q) => $q->with('guest')->latest()->take(5),
        ]);

        return view('rooms.show', compact('room'));
    }

    public function edit(Room $room)
    {
        $room->load('facilities');
        $roomTypes = RoomType::all();
        $facilities = Facility::orderBy('name')->get();
        return view('rooms.edit', compact('room', 'roomTypes', 'facilities'));
    }

    public function update(RoomRequest $request, Room $room)
    {
        $data = $request->validated();
        $facilityIds = $data['facilities'] ?? [];
        unset($data['facilities']);

        $room->update($data);
        $room->facilities()->sync($facilityIds);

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
