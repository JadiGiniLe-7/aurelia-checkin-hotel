<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Bukti Pembayaran - {{ $payment->booking->booking_code }}</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 12px;
            color: #1f2937;
            margin: 0;
            padding: 28px 34px;
            line-height: 1.5;
        }
        .header-table {
            width: 100%;
            border-bottom: 2px solid #102a43;
            padding-bottom: 16px;
            margin-bottom: 22px;
        }
        .brand-title {
            font-size: 20px;
            font-weight: bold;
            color: #102a43;
            margin: 0;
        }
        .brand-sub {
            font-size: 10px;
            color: #6b7280;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin: 2px 0 0;
        }
        .doc-title {
            text-align: right;
            font-size: 18px;
            font-weight: bold;
            color: #117c78;
            margin: 0;
        }
        .doc-meta {
            text-align: right;
            font-size: 11px;
            color: #6b7280;
            margin: 4px 0 0;
        }
        .badge-paid {
            display: inline-block;
            padding: 4px 10px;
            background-color: #e6f4f2;
            color: #0e776f;
            font-size: 10px;
            font-weight: bold;
            border-radius: 12px;
            text-transform: uppercase;
        }
        .section-title {
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: #102a43;
            border-bottom: 1px solid #e7edf2;
            padding-bottom: 6px;
            margin: 18px 0 10px;
        }
        .info-table {
            width: 100%;
            border-collapse: collapse;
        }
        .info-table td {
            padding: 6px 4px;
            vertical-align: top;
        }
        .info-label {
            width: 34%;
            color: #6b7280;
        }
        .info-value {
            font-weight: bold;
            color: #102a43;
        }
        .summary-box {
            margin-top: 20px;
            background-color: #f6f8fa;
            border: 1px solid #e7edf2;
            border-radius: 8px;
            padding: 14px 18px;
        }
        .total-table {
            width: 100%;
            border-collapse: collapse;
        }
        .total-label {
            font-size: 13px;
            font-weight: bold;
            color: #102a43;
        }
        .total-amount {
            text-align: right;
            font-size: 18px;
            font-weight: bold;
            color: #117c78;
        }
        .footer {
            margin-top: 34px;
            padding-top: 14px;
            border-top: 1px dashed #d8e1e8;
            font-size: 10px;
            color: #6b7280;
            text-align: center;
        }
    </style>
</head>
<body>
    <table class="header-table">
        <tr>
            <td style="width: 55%; vertical-align: middle;">
                <table>
                    <tr>
                        @if(file_exists(public_path('logo.jpeg')))
                        <td style="padding-right: 12px; vertical-align: middle;">
                            <img src="{{ public_path('logo.jpeg') }}" alt="Logo" style="width: 42px; height: 42px; object-fit: contain;">
                        </td>
                        @endif
                        <td style="vertical-align: middle;">
                            <p class="brand-title">Aurelia</p>
                            <p class="brand-sub">Hotel Operations</p>
                        </td>
                    </tr>
                </table>
            </td>
            <td style="width: 45%; vertical-align: middle;">
                <p class="doc-title">BUKTI PEMBAYARAN</p>
                <p class="doc-meta">No. Transaksi: #PAY-{{ str_pad($payment->id_payment, 5, '0', STR_PAD_LEFT) }}</p>
                <p class="doc-meta" style="margin-top: 6px;"><span class="badge-paid">LUNAS / PAID</span></p>
            </td>
        </tr>
    </table>

    <div class="section-title">Informasi Tamu &amp; Pemesanan</div>
    <table class="info-table">
        <tr>
            <td class="info-label">Kode Booking</td>
            <td class="info-value">{{ $payment->booking->booking_code }}</td>
        </tr>
        <tr>
            <td class="info-label">Nama Tamu</td>
            <td class="info-value">{{ $payment->booking->guest->name }}</td>
        </tr>
        <tr>
            <td class="info-label">NIK</td>
            <td class="info-value">{{ $payment->booking->guest->nik }}</td>
        </tr>
        <tr>
            <td class="info-label">No. Telepon</td>
            <td class="info-value">{{ $payment->booking->guest->phone ?: '-' }}</td>
        </tr>
        <tr>
            <td class="info-label">Kamar</td>
            <td class="info-value">{{ $payment->booking->room->room_number }} — {{ $payment->booking->room->roomType->name }}</td>
        </tr>
        <tr>
            <td class="info-label">Check-in / Check-out</td>
            <td class="info-value">
                {{ $payment->booking->check_in->format('d F Y') }} s/d {{ $payment->booking->check_out->format('d F Y') }}
                ({{ $payment->booking->nights }} malam)
            </td>
        </tr>
    </table>

    <div class="section-title">Rincian Pembayaran</div>
    <table class="info-table">
        <tr>
            <td class="info-label">Metode Pembayaran</td>
            <td class="info-value">{{ strtoupper($payment->payment_method) }}</td>
        </tr>
        <tr>
            <td class="info-label">Tanggal Pembayaran</td>
            <td class="info-value">{{ $payment->payment_date->format('d F Y, H:i') }} WIB</td>
        </tr>
        <tr>
            <td class="info-label">Status Pembayaran</td>
            <td class="info-value">Lunas (Paid)</td>
        </tr>
        <tr>
            <td class="info-label">Petugas Pencatat</td>
            <td class="info-value">{{ $payment->user->name }}</td>
        </tr>
    </table>

    <div class="summary-box">
        <table class="total-table">
            <tr>
                <td class="total-label">Total Dibayar</td>
                <td class="total-amount">Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
            </tr>
        </table>
    </div>

    <div class="footer">
        Terima kasih telah menginap di Hotel Aurelia.<br>
        Dokumen ini diterbitkan secara sah oleh sistem pada {{ now()->format('d F Y, H:i') }} WIB.
    </div>
</body>
</html>
