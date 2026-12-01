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

<div class="card">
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

<div class="card mt-4">
    <div class="card-heading">
        <div>
            <h2>Total Pendapatan Sepanjang Waktu</h2>
            <p>Akumulasi pembayaran berstatus lunas berdasarkan bulan transaksi.</p>
        </div>
        <div class="text-end">
            <span class="text-muted d-block" style="font-size:11px;">Total Keseluruhan</span>
            <strong style="color:var(--teal);font-size:16px;">Rp {{ number_format($revenueChart['total'], 0, ',', '.') }}</strong>
        </div>
    </div>
    <div class="card-body p-4">
        <div style="position: relative; height: 340px; width: 100%;">
            <canvas id="revenue-chart"></canvas>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
$('#payments-table').DataTable({
    processing: true, serverSide: true,
    ajax: '{{ route('payments.index') }}',
    columns: [
        { data: 'booking_code' }, { data: 'guest_name' }, { data: 'amount_fmt' },
        { data: 'payment_method' }, { data: 'date_fmt' },
        { data: 'status_badge', orderable: false }, { data: 'action', orderable: false }
    ],
    language: { url: '//cdn.datatables.net/plug-ins/1.13.8/i18n/id.json' }
});

$(document).on('click', '.btn-verify', function () {
    const id = $(this).data('id');
    Swal.fire({title:'Verifikasi pembayaran?',icon:'question',showCancelButton:true,confirmButtonText:'Ya'})
    .then(r => { if(r.isConfirmed) $.ajax({url:'/payments/'+id+'/verify',type:'PATCH',
        success(res){Swal.fire('Berhasil',res.message,'success').then(()=>$('#payments-table').DataTable().ajax.reload());},
        error(e){Swal.fire('Gagal',e.responseJSON?.message,'error');}
    }); });
});

// All-time Revenue Bar Chart
const revenueCtx = document.getElementById('revenue-chart');
if (revenueCtx) {
    new Chart(revenueCtx, {
        type: 'bar',
        data: {
            labels: @json($revenueChart['labels']),
            datasets: [{
                label: 'Total Pendapatan Sepanjang Waktu (Rp)',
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
                        color: '#536577',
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
                    grid: { color: '#e7edf2' },
                    ticks: {
                        color: '#536577',
                        font: { family: '"DM Sans", Arial, sans-serif', size: 12 }
                    }
                },
                y: {
                    beginAtZero: true,
                    grid: { color: '#e7edf2' },
                    ticks: {
                        color: '#6b7280',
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
</script>
@endpush
