<?php

namespace App\Http\Controllers;

use App\Models\RoomType;
use App\Http\Requests\RoomTypeRequest;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Http\Request;

class RoomTypeController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            return DataTables::of(RoomType::query())
                ->addColumn('price_fmt', fn($rt) => 'Rp ' . number_format($rt->price_per_night, 0, ',', '.'))
                ->addColumn('rooms_count', fn($rt) => $rt->rooms()->count())
                ->addColumn('action', function ($rt) {
                    return "
                        <a href='".route('room-types.edit', $rt->id_room_type)."' class='btn btn-sm btn-warning'>Edit</a>
                        <button class='btn btn-sm btn-danger btn-delete' data-id='{$rt->id_room_type}'>Hapus</button>
                    ";
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('room-types.index');
    }

    public function create()
    {
        return view('room-types.create');
    }

    public function store(RoomTypeRequest $request)
    {
        RoomType::create($request->validated());
        return redirect()->route('room-types.index')->with('success', 'Tipe kamar berhasil ditambahkan.');
    }

    public function edit(RoomType $roomType)
    {
        return view('room-types.edit', compact('roomType'));
    }

    public function update(RoomTypeRequest $request, RoomType $roomType)
    {
        $roomType->update($request->validated());
        return redirect()->route('room-types.index')->with('success', 'Tipe kamar berhasil diperbarui.');
    }

    public function destroy(RoomType $roomType)
    {
        if ($roomType->rooms()->exists()) {
            return response()->json(['message' => 'Tipe kamar tidak dapat dihapus karena masih ada kamar terdaftar.'], 422);
        }
        $roomType->delete();
        return response()->json(['message' => 'Tipe kamar berhasil dihapus.']);
    }
}
