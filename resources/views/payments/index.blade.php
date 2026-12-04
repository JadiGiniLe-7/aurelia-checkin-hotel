@extends('layouts.app')
@section('title', 'Pembayaran')
@section('page-title', 'Manajemen Pembayaran')

@section('content')
<div class="page-heading">
    <div>
        <h1>Pembayaran</h1>
        <p>Pembayaran dicatat melalui detail pemesanan. Buka menu Pemesanan, lalu klik Detail pada pemesanan yang ingin dibayar.</p>
    </div>
</div>

{{-- History Pembayaran + Filter Per Bulan --}}
<div class="card">
    <div class="card-heading flex-wrap">
        <div>
            <h2>Riwayat Pembayaran</h2>
            <p>Filter riwayat transaksi berdasarkan bulan pembayaran.</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <label for="history-month-filter" class="small text-muted mb-0">Filter Bulan:</label>
            <input type="month" id="history-month-filter" class="form-control form-control-sm" style="width:auto;">
            <button type="button" id="reset-history-filter" class="button button-secondary" style="min-height:32px;padding:0 12px;font-size:12px;">
                Semua
            </button>
        </div>
    </div>
    <div class="card-body p-4">
        <div class="table-wrap">
            <table id="payments-table" class="table table-hover w-100">
                <thead>
                    <tr><th>Kode Booking</th><th>Tamu</th><th>Jumlah</th><th>Metode</th><th>Tanggal</th><th>Status</th><th>Aksi</th></tr>
                </thead>
            </table>
        </div>
    </div>
</div>

{{-- Grafik Pendapatan + Filter Per Bulan --}}
<div class="card mt-4">
    <div class="card-heading flex-wrap">
        <div>
            <h2>Grafik Pendapatan</h2>
            <p>Akumulasi pembayaran berstatus lunas. Pilih bulan untuk melihat rincian harian.</p>
        </div>
        <div class="d-flex align-items-center gap-3 flex-wrap">
            <div class="d-flex align-items-center gap-2">
                <label for="chart-month-filter" class="small text-muted mb-0">Filter Bulan:</label>
                <input type="month" id="chart-month-filter" class="form-control form-control-sm" style="width:auto;">
                <button type="button" id="reset-chart-filter" class="button button-secondary" style="min-height:32px;padding:0 12px;font-size:12px;">
                    Semua
                </button>
            </div>
            <div class="text-end">
                <span class="text-muted d-block" style="font-size:11px;" id="chart-total-label">Total Keseluruhan</span>
                <strong style="color:var(--teal);font-size:16px;" id="chart-total-value">Rp {{ number_format($revenueChart['total'], 0, ',', '.') }}</strong>
            </div>
        </div>
    </div>
    <div class="card-body p-4">
        <div style="position: relative; height: 340px; width: 100%;">
            <canvas id="revenue-chart"></canvas>
        </div>
    </div>
</div>

{{-- Recap Pendapatan Per Tahun --}}
<div class="card mt-4">
    <div class="card-heading">
        <div>
            <h2>Recap Pendapatan Per Tahun</h2>
            <p>Ringkasan total pendapatan lunas dan jumlah transaksi setiap tahun.</p>
        </div>
        <span class="badge bg-info">{{ $yearlyRecap->count() }} tahun tercatat</span>
    </div>
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Tahun</th>
                    <th>Jumlah Transaksi Lunas</th>
                    <th>Rata-rata / Transaksi</th>
                    <th>Total Pendapatan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($yearlyRecap as $recap)
                <tr>
                    <td><strong>{{ $recap['year'] }}</strong></td>
                    <td>{{ $recap['count'] }} transaksi</td>
                    <td>Rp {{ number_format($recap['count'] > 0 ? $recap['total'] / $recap['count'] : 0, 0, ',', '.') }}</td>
                    <td><strong style="color:var(--teal);">Rp {{ number_format($recap['total'], 0, ',', '.') }}</strong></td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center text-muted py-4">Belum ada transaksi pembayaran berstatus lunas.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
const paymentsTable = $('#payments-table').DataTable({
    processing: true,
    serverSide: true,
    ajax: {
        url: '{{ route('payments.index') }}',
        data: function (d) {
            d.month = $('#history-month-filter').val();
        }
    },
    columns: [
        { data: 'booking_code' }, { data: 'guest_name' }, { data: 'amount_fmt' },
        { data: 'payment_method' }, { data: 'date_fmt' },
        { data: 'status_badge', orderable: false }, { data: 'action', orderable: false }
    ],
    language: { url: '//cdn.datatables.net/plug-ins/1.13.8/i18n/id.json' }
});

$('#history-month-filter').on('change', function () {
    paymentsTable.ajax.reload();
});
$('#reset-history-filter').on('click', function () {
    $('#history-month-filter').val('');
    paymentsTable.ajax.reload();
});

$(document).on('click', '.btn-verify', function () {
    const id = $(this).data('id');
    Swal.fire({title:'Verifikasi pembayaran?',icon:'question',showCancelButton:true,confirmButtonText:'Ya'})
    .then(r => { if(r.isConfirmed) $.ajax({url:'/payments/'+id+'/verify',type:'PATCH',
        success(res){Swal.fire('Berhasil',res.message,'success').then(()=>$('#payments-table').DataTable().ajax.reload());},
        error(e){Swal.fire('Gagal',e.responseJSON?.message,'error');}
    }); });
});

// Revenue Bar Chart with Per-Month Filter
const revenueCtx = document.getElementById('revenue-chart');
let revenueChartInstance = null;

if (revenueCtx) {
    const isDark = document.documentElement.classList.contains('dark');
    const gridColor = isDark ? '#1e3247' : '#e7edf2';
    const tickColor = isDark ? '#94a3b8' : '#536577';

    revenueChartInstance = new Chart(revenueCtx, {
        type: 'bar',
        data: {
            labels: @json($revenueChart['labels']),
            datasets: [{
                label: @json($revenueChart['label']),
                data: @json($revenueChart['values']),
                backgroundColor: '#117c78',
                hoverBackgroundColor: '#0d615f',
                borderColor: '#117c78',
                borderWidth: 0,
                maxBarThickness: 96
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'top',
                    labels: {
                        color: tickColor,
                        font: { family: '"DM Sans", Arial, sans-serif', size: 12, weight: '600' },
                        boxWidth: 36,
                        boxHeight: 12,
                        padding: 16
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function (ctx) {
                            const val = Number(ctx.raw || 0);
                            return ' Rp ' + val.toLocaleString('id-ID');
                        }
                    }
                }
            },
            scales: {
                x: {
                    grid: { color: gridColor },
                    ticks: {
                        color: tickColor,
                        font: { family: '"DM Sans", Arial, sans-serif', size: 12 }
                    }
                },
                y: {
                    beginAtZero: true,
                    grid: { color: gridColor },
                    ticks: {
                        color: tickColor,
                        font: { family: '"DM Sans", Arial, sans-serif', size: 11 },
                        callback: function (value) {
                            return 'Rp ' + Number(value).toLocaleString('id-ID');
                        }
                    }
                }
            }
        }
    });
}

function updateRevenueChart(monthVal) {
    $.get('{{ route('payments.index') }}', { chart_only: 1, chart_month: monthVal }, function (res) {
        if (!revenueChartInstance) return;
        revenueChartInstance.data.labels = res.labels;
        revenueChartInstance.data.datasets[0].data = res.values;
        revenueChartInstance.data.datasets[0].label = res.label;
        revenueChartInstance.update();

        $('#chart-total-label').text(monthVal ? 'Total Bulan Terpilih' : 'Total Keseluruhan');
        $('#chart-total-value').text('Rp ' + Number(res.total || 0).toLocaleString('id-ID'));
    });
}

$('#chart-month-filter').on('change', function () {
    updateRevenueChart($(this).val());
});
$('#reset-chart-filter').on('click', function () {
    $('#chart-month-filter').val('');
    updateRevenueChart('');
});
</script>
@endpush
