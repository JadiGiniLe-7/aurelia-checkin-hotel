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
        if ($request->ajax() && !$request->boolean('chart_only')) {
            $payments = Payment::with(['booking.guest', 'user'])
                ->select('payments.*');

            if ($request->filled('month') && preg_match('/^\d{4}-\d{2}$/', $request->month)) {
                [$year, $month] = explode('-', $request->month);
                $payments->whereYear('payment_date', $year)->whereMonth('payment_date', $month);
            }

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

        $chartMonth = $request->input('chart_month');
        $revenueChart = $this->buildRevenueChart($paidPayments, $chartMonth);

        if ($request->boolean('chart_only')) {
            return response()->json($revenueChart);
        }

        $yearlyRecap = $paidPayments
            ->groupBy(fn($p) => $p->payment_date->format('Y'))
            ->sortKeysDesc()
            ->map(fn($items, $year) => [
                'year'  => $year,
                'count' => $items->count(),
                'total' => (float) $items->sum('amount'),
            ])
            ->values();

        $availableYears = Payment::selectRaw('YEAR(payment_date) as yr')
            ->distinct()
            ->orderByDesc('yr')
            ->pluck('yr')
            ->filter()
            ->values();

        if ($availableYears->isEmpty()) {
            $availableYears = collect([(int) now()->format('Y')]);
        }

        return view('payments.index', compact('revenueChart', 'yearlyRecap', 'availableYears'));
    }

    private function buildRevenueChart($paidPayments, ?string $chartMonth): array
    {
        if ($chartMonth && preg_match('/^\d{4}-\d{2}$/', $chartMonth)) {
            [$year, $month] = explode('-', $chartMonth);
            $filtered = $paidPayments->filter(
                fn($p) => $p->payment_date->format('Y') === $year && $p->payment_date->format('m') === $month
            );
            $grouped = $filtered->groupBy(fn($p) => $p->payment_date->format('Y-m-d'));

            return [
                'labels' => $grouped->map(fn($items) => $items->first()->payment_date->translatedFormat('d M'))->values(),
                'values' => $grouped->map(fn($items) => (float) $items->sum('amount'))->values(),
                'total'  => (float) $filtered->sum('amount'),
                'label'  => 'Pendapatan Harian (' . \Carbon\Carbon::createFromFormat('Y-m', $chartMonth)->translatedFormat('F Y') . ')',
            ];
        }

        $grouped = $paidPayments->groupBy(fn($p) => $p->payment_date->format('Y-m'));

        return [
            'labels' => $grouped->map(fn($items) => $items->first()->payment_date->translatedFormat('M Y'))->values(),
            'values' => $grouped->map(fn($items) => (float) $items->sum('amount'))->values(),
            'total'  => (float) $paidPayments->sum('amount'),
            'label'  => 'Total Pendapatan Sepanjang Waktu (Rp)',
        ];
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
