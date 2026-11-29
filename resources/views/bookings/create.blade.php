@extends('layouts.app')
@section('title', 'Buat Pemesanan')
@section('page-title', 'Buat Pemesanan Baru')

@section('content')
<div class="card border-0 shadow-sm" style="max-width:720px">
    <div class="card-body">
        <form action="{{ route('bookings.store') }}" method="POST">
            @csrf

            {{-- Cari Tamu --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Tamu <span class="text-danger">*</span></label>
                <input type="text" id="guest-search" class="form-control" placeholder="Cari nama / NIK tamu...">
                <input type="hidden" name="id_guest" id="id_guest">
                <div id="guest-info" class="mt-2 p-2 bg-light rounded d-none small"></div>
                <div class="form-text">Ketik min 3 karakter untuk mencari tamu terdaftar.</div>
                @error('id_guest')<div class="text-danger small">{{ $message }}</div>@enderror
            </div>

            {{-- Pilih Kamar --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Kamar <span class="text-danger">*</span></label>
                <select name="id_room" class="form-select" id="room-select">
                    <option value="">-- Pilih Kamar --</option>
                    @foreach($rooms as $room)
                        <option value="{{ $room->id_room }}"
                            data-price="{{ $room->roomType->price_per_night }}"
                            {{ old('id_room') == $room->id_room ? 'selected' : '' }}>
                            {{ $room->room_number }} - {{ $room->roomType->name }}
                            (Rp {{ number_format($room->roomType->price_per_night, 0, ',', '.') }}/malam)
                        </option>
                    @endforeach
                </select>
                @error('id_room')<div class="text-danger small">{{ $message }}</div>@enderror
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Check-in <span class="text-danger">*</span></label>
                    <input type="date" name="check_in" class="form-control" id="check_in"
                           value="{{ old('check_in') }}" min="{{ date('Y-m-d') }}">
                    @error('check_in')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Check-out <span class="text-danger">*</span></label>
                    <input type="date" name="check_out" class="form-control" id="check_out"
                           value="{{ old('check_out') }}">
                    @error('check_out')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Jumlah Tamu</label>
                <input type="number" name="number_of_guests" class="form-control" value="{{ old('number_of_guests', 1) }}" min="1" max="20">
                @error('number_of_guests')<div class="text-danger small">{{ $message }}</div>@enderror
            </div>

            {{-- Total Estimasi --}}
            <div class="alert alert-info d-none" id="price-preview">
                Estimasi: <strong id="price-text">-</strong>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Simpan</button>
                <a href="{{ route('bookings.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Live price preview
function updatePrice() {
    const price = parseFloat($('#room-select option:selected').data('price')) || 0;
    const ci = $('#check_in').val(), co = $('#check_out').val();
    if (price && ci && co) {
        const nights = Math.ceil((new Date(co) - new Date(ci)) / 86400000);
        if (nights > 0) {
            const total = nights * price;
            $('#price-text').text(nights + ' malam × Rp ' + price.toLocaleString('id-ID') + ' = Rp ' + total.toLocaleString('id-ID'));
            $('#price-preview').removeClass('d-none');
            return;
        }
    }
    $('#price-preview').addClass('d-none');
}
$('#room-select, #check_in, #check_out').on('change', updatePrice);

// Guest autocomplete
let searchTimer;
$('#guest-search').on('input', function () {
    clearTimeout(searchTimer);
    const q = $(this).val();
    if (q.length < 3) return;
    searchTimer = setTimeout(() => {
        $.get('{{ route('guests.search') }}', { q }, function (data) {
            const list = data.map(g =>
                `<div class="guest-item p-1 cursor-pointer" data-id="${g.id}" data-name="${g.name}" data-nik="${g.nik}">
                    <strong>${g.name}</strong> <span class="text-muted">(NIK: ${g.nik})</span>
                </div>`
            ).join('');
            $('#guest-info').html(list || '<span class="text-muted">Tamu tidak ditemukan.</span>').removeClass('d-none');
        });
    }, 300);
});
$(document).on('click', '.guest-item', function () {
    $('#id_guest').val($(this).data('id'));
    $('#guest-search').val($(this).data('name'));
    $('#guest-info').html('<i class="bi bi-check-circle text-success"></i> ' + $(this).data('name') + ' (NIK: ' + $(this).data('nik') + ')');
});
</script>
@endpush
