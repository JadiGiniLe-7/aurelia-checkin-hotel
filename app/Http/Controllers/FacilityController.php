<?php

namespace App\Http\Controllers;

use App\Http\Requests\FacilityRequest;
use App\Models\Facility;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class FacilityController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            return DataTables::of(Facility::query())
                ->addColumn('icon_preview', function ($f) {
                    $icon = $f->icon ?: 'bi-check2-circle';
                    return "<i class='bi " . e($icon) . " me-2 text-teal'></i><code>" . e($icon) . '</code>';
                })
                ->addColumn('rooms_count', fn($f) => $f->rooms()->count() . ' kamar')
                ->addColumn('action', function ($f) {
                    return "
                        <a href='".route('facilities.edit', $f->id_facility)."' class='btn btn-sm btn-warning'>Edit</a>
                        <button class='btn btn-sm btn-danger btn-delete' data-id='{$f->id_facility}'>Hapus</button>
                    ";
                })
                ->rawColumns(['icon_preview', 'action'])
                ->make(true);
        }

        return view('facilities.index');
    }

    public function create()
    {
        return view('facilities.create');
    }

    public function store(FacilityRequest $request)
    {
        Facility::create($request->validated());
        return redirect()->route('facilities.index')->with('success', 'Fasilitas berhasil ditambahkan.');
    }

    public function edit(Facility $facility)
    {
        return view('facilities.edit', compact('facility'));
    }

    public function update(FacilityRequest $request, Facility $facility)
    {
        $facility->update($request->validated());
        return redirect()->route('facilities.index')->with('success', 'Fasilitas berhasil diperbarui.');
    }

    public function destroy(Facility $facility)
    {
        $facility->delete();
        return response()->json(['message' => 'Fasilitas berhasil dihapus.']);
    }
}
