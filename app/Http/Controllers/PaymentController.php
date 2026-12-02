<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Booking;
use App\Http\Requests\PaymentRequest;
use App\Support\StatusLabel;
use Barryvdh\DomPDF\Facade\Pdf;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $payments = Payment::with(['booking.guest', 'user'])
                ->select('payments.*');

            return DataTables::of($payments)
                ->addColumn('booking_code', fn($p) => $p->booking->booking_code)
                ->addColumn('guest_name', fn($p) => $p->booking->guest->name)
                ->addColumn('amount_fmt', fn($p) => 'Rp ' . number_format($p->amount, 0, ',', '.'))
                ->addColumn('date_fmt', fn($p) => $p->payment_date->format('d/m/Y H:i'))
                ->addColumn('status_badge', function ($p) {
                    $map = ['pending' => 'warning', 'paid' => 'success', 'refunded' => 'info'];
                    $color = $map[$p->status] ?? 'secondary';
                    return "<span class='badge bg-{$color}'>" . e(StatusLabel::format($p->status)) . '</span>';
                })
                ->addColumn('action', function ($p) {
                    $actions = "<a href='".route('payments.show', $p->id_payment)."' class='btn btn-sm btn-info'>Detail</a> ";
                    if ($p->status === 'pending') {
                        $actions .= "<button class='btn btn-sm btn-success btn-verify' data-id='{$p->id_payment}'>Verifikasi</button>";
                    }
                    return $actions;
                })
                ->rawColumns(['status_badge', 'action'])
                ->make(true);
        }
        $paidPayments = Payment::where('status', 'paid')
            ->orderBy('payment_date')
            ->get(['amount', 'payment_date']);

        $groupedRevenue = $paidPayments->groupBy(fn($p) => $p->payment_date->format('Y-m'));

        $revenueChart = [
            'labels' => $groupedRevenue->map(fn($items) => $items->first()->payment_date->translatedFormat('M Y'))->values(),
            'values' => $groupedRevenue->map(fn($items) => (float) $items->sum('amount'))->values(),
            'total'  => (float) $paidPayments->sum('amount'),
        ];

        return view('payments.index', compact('revenueChart'));
    }

    public function create(Request $request)
    {
        $bookingId = $request->booking_id;
        $booking = $bookingId ? Booking::with(['guest', 'room.roomType'])->findOrFail($bookingId) : null;
        return view('payments.create', compact('booking'));
    }

    public function store(PaymentRequest $request)
    {
        $data = $request->validated();
        $booking = Booking::where('booking_code', $data['booking_code'])->firstOrFail();
        unset($data['booking_code']);
        $data['id_booking'] = $booking->id_booking;
        $data['id_user'] = $request->user()->id;

        $payment = Payment::create($data);

        // Auto-verify if method = cash
        if ($data['payment_method'] === 'cash') {
            $payment->update(['status' => 'paid']);
        }

        return redirect()->route('payments.show', $payment)->with('success', 'Pembayaran berhasil dicatat.');
    }

    public function show(Payment $payment)
    {
        $payment->load(['booking.guest', 'booking.room.roomType', 'user']);
        return view('payments.show', compact('payment'));
    }

    public function verify(Payment $payment)
    {
        abort_if($payment->status !== 'pending', 422, 'Pembayaran sudah diproses.');
        $payment->update(['status' => 'paid']);
        return response()->json(['message' => 'Pembayaran berhasil diverifikasi.']);
    }

    public function receipt(Payment $payment)
    {
        abort_if($payment->status !== 'paid', 403, 'Bukti pembayaran hanya tersedia untuk transaksi yang sudah lunas.');

        $payment->load(['booking.guest', 'booking.room.roomType', 'user']);

        $pdf = Pdf::loadView('payments.receipt', compact('payment'))
            ->setPaper('a4', 'portrait');

        $filename = 'Bukti-Pembayaran-' . $payment->booking->booking_code . '.pdf';
        return $pdf->download($filename);
    }
}
