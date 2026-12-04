<?php

namespace App\Http\Controllers;

use App\Http\Requests\BookingRequest;
use App\Models\Guest;
use App\Models\Booking;
use App\Models\Room;
use App\Support\StatusLabel;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $bookings = Booking::with(['guest', 'room.roomType', 'payment'])
                ->select('bookings.*');

            return DataTables::of($bookings)
                ->addColumn('guest_name', fn($b) => $b->guest->name)
                ->addColumn('room_number', fn($b) => $b->room->room_number . ' (' . $b->room->roomType->name . ')')
                ->addColumn('check_in_fmt', fn($b) => $b->check_in->format('d/m/Y'))
                ->addColumn('check_out_fmt', fn($b) => $b->check_out->format('d/m/Y'))
                ->addColumn('total_fmt', fn($b) => 'Rp ' . number_format($b->total_price, 0, ',', '.'))
                ->addColumn('status_badge', function ($b) {
                    $map = [
                        'pending'      => 'warning',
                        'checked_in'   => 'success',
                        'checked_out'  => 'info',
                        'cancelled'    => 'danger',
                    ];
                    $color = $map[$b->status] ?? 'secondary';
                    return "<span class='badge bg-{$color}'>" . e(StatusLabel::format($b->status)) . '</span>';
                })
                ->addColumn('action', function ($b) {
                    $actions = "<a href='".route('bookings.show', $b->id_booking)."' class='btn btn-sm btn-info'>Detail</a> ";
                    if ($b->status === 'pending') {
                        $actions .= "<a href='".route('bookings.edit', $b->id_booking)."' class='btn btn-sm btn-warning'>Edit</a> ";
                        $actions .= "<button class='btn btn-sm btn-success btn-checkin' data-id='{$b->id_booking}'>Check-in</button> ";
                    }
                    if ($b->status === 'checked_in') {
                        $actions .= "<button class='btn btn-sm btn-primary btn-checkout' data-id='{$b->id_booking}'>Check-out</button> ";
                    }
                    return $actions;
                })
                ->rawColumns(['status_badge', 'action'])
                ->make(true);
        }
        return view('bookings.index');
    }

    public function create()
    {
        $guests = Guest::orderBy('name')->get(['id_guest', 'name', 'nik', 'phone']);
        $rooms = Room::with(['roomType', 'facilities'])->where('status', 'available')->get();
        return view('bookings.create', compact('rooms', 'guests'));
    }

    public function store(BookingRequest $request)
    {
        $data = $request->validated();
        $data['id_user'] = Auth::id();

        // Calculate total price
        $room = Room::with('roomType')->findOrFail($data['id_room']);
        $nights = Carbon::parse($data['check_in'])->diffInDays(Carbon::parse($data['check_out']));
        $data['total_price'] = $nights * $room->roomType->price_per_night;

        Booking::create($data);

        return redirect()->route('bookings.index')->with('success', 'Booking berhasil dibuat.');
    }

    public function show(Booking $booking)
    {
        $booking->load(['guest', 'room.roomType', 'user', 'payment']);
        return view('bookings.show', compact('booking'));
    }

    public function edit(Booking $booking)
    {
        abort_if($booking->status !== 'pending', 403, 'Booking tidak dapat diedit.');
        $rooms = Room::with('roomType')->where('status', 'available')->get();
        return view('bookings.edit', compact('booking', 'rooms'));
    }

    public function update(BookingRequest $request, Booking $booking)
    {
        abort_if($booking->status !== 'pending', 403, 'Booking tidak dapat diedit.');
        $data = $request->validated();

        $room = Room::with('roomType')->findOrFail($data['id_room']);
        $nights = Carbon::parse($data['check_in'])->diffInDays(Carbon::parse($data['check_out']));
        $data['total_price'] = $nights * $room->roomType->price_per_night;

        $booking->update($data);
        return redirect()->route('bookings.show', $booking)->with('success', 'Booking berhasil diperbarui.');
    }

    public function checkIn(Booking $booking)
    {
        abort_if($booking->status !== 'pending', 422, 'Status tidak valid untuk check-in.');
        $booking->update(['status' => 'checked_in']);
        $booking->room->update(['status' => 'occupied']);
        return response()->json(['message' => 'Check-in berhasil.']);
    }

    public function checkOut(Booking $booking)
    {
        abort_if($booking->status !== 'checked_in', 422, 'Status tidak valid untuk check-out.');
        abort_if($booking->payment?->status !== 'paid', 422, 'Pembayaran belum lunas. Selesaikan pembayaran terlebih dahulu.');
        $booking->update(['status' => 'checked_out']);
        $booking->room->update(['status' => 'available']);
        return response()->json(['message' => 'Check-out berhasil.']);
    }

    public function cancel(Booking $booking)
    {
        abort_if(!in_array($booking->status, ['pending']), 422, 'Hanya booking pending yang bisa dibatalkan.');
        $booking->update(['status' => 'cancelled']);
        return response()->json(['message' => 'Booking berhasil dibatalkan.']);
    }
}
