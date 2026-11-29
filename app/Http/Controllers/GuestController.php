<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use App\Http\Requests\GuestRequest;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Http\Request;

class GuestController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            return DataTables::of(Guest::query())
                ->addColumn('action', function ($g) {
                    return "
                        <a href='".route('guests.show', $g->id_guest)."' class='btn btn-sm btn-info'>Detail</a>
                        <a href='".route('guests.edit', $g->id_guest)."' class='btn btn-sm btn-warning'>Edit</a>
                        <button class='btn btn-sm btn-danger btn-delete' data-id='{$g->id_guest}'>Hapus</button>
                    ";
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('guests.index');
    }

    public function create()
    {
        return view('guests.create');
    }

    public function store(GuestRequest $request)
    {
        Guest::create($request->validated());
        return redirect()->route('guests.index')->with('success', 'Data tamu berhasil ditambahkan.');
    }

    public function show(Guest $guest)
    {
        $guest->load(['bookings.room.roomType', 'bookings.payment']);
        return view('guests.show', compact('guest'));
    }

    public function edit(Guest $guest)
    {
        return view('guests.edit', compact('guest'));
    }

    public function update(GuestRequest $request, Guest $guest)
    {
        $guest->update($request->validated());
        return redirect()->route('guests.index')->with('success', 'Data tamu berhasil diperbarui.');
    }

    public function destroy(Guest $guest)
    {
        if ($guest->bookings()->whereIn('status', ['pending', 'checked_in'])->exists()) {
            return response()->json(['message' => 'Tamu tidak dapat dihapus karena masih ada booking aktif.'], 422);
        }
        $guest->delete();
        return response()->json(['message' => 'Data tamu berhasil dihapus.']);
    }

    public function search(Request $request)
    {
        $guests = Guest::where('nik', 'like', '%' . $request->q . '%')
            ->orWhere('name', 'like', '%' . $request->q . '%')
            ->select('id_guest as id', 'name', 'nik', 'phone', 'email')
            ->limit(10)
            ->get();
        return response()->json($guests);
    }
}
