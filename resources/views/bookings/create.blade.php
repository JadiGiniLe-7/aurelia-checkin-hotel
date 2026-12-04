@extends('layouts.app')
@section('title', 'Buat Pemesanan')
@section('page-title', 'Buat Pemesanan Baru')

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css">
@endpush

@section('content')
<div class="card border-0 shadow-sm" style="max-width:720px">
    <div class="card-body">
        <form action="{{ route('bookings.store') }}" method="POST">
            @csrf

            {{-- Pilih Tamu (Dropdown Select + Search Box) --}}
            <div class="mb-3">
                <label for="id_guest" class="form-label fw-semibold">Tamu <span class="text-danger">*</span></label>
                <select name="id_guest" id="id_guest" class="form-select">
                    <option value="">-- Pilih atau cari nama / NIK tamu --</option>
                    @foreach($guests as $guest)
                        <option value="{{ $guest->id_guest }}" {{ old('id_guest') == $guest->id_guest ? 'selected' : '' }}>
                            {{ $guest->name }} (NIK: {{ $guest->nik }}{{ $guest->phone ? ' · ' . $guest->phone : '' }})
                        </option>
                    @endforeach
                </select>
                @error('id_guest')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
            </div>

            {{-- Pilih Kamar --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Kamar <span class="text-danger">*</span></label>
                <select name="id_room" class="form-select" id="room-select">
                    <option value="">-- Pilih Kamar --</option>
                    @foreach($rooms as $room)
                        <option value="{{ $room->id_room }}"
                            data-price="{{ $room->roomType->price_per_night }}"
                            data-facilities='@json($room->facilities->map(fn($f) => ["name" => $f->name, "icon" => $f->icon ?: "bi-check2-circle"])->values())'
                            {{ old('id_room', request('room_id')) == $room->id_room ? 'selected' : '' }}>
                            {{ $room->room_number }} - {{ $room->roomType->name }}
                            (Rp {{ number_format($room->roomType->price_per_night, 0, ',', '.') }}/malam)
                        </option>
                    @endforeach
                </select>
                <div id="room-facilities-preview" class="mt-2 d-none">
                    <div class="info-callout flex-column gap-2">
                        <div class="fw-semibold" style="font-size:12px;"><i class="bi bi-stars me-1"></i> Fasilitas Kamar:</div>
                        <div id="room-facilities-list" class="d-flex flex-wrap gap-2"></div>
                    </div>
                </div>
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
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
// Searchable Guest Dropdown
$('#id_guest').select2({
    theme: 'bootstrap-5',
    placeholder: '-- Pilih atau cari nama / NIK tamu --',
    allowClear: true,
    width: '100%'
});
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

// Live room facilities preview
function updateFacilitiesPreview() {
    const raw = $('#room-select option:selected').attr('data-facilities');
    if (!raw) {
        $('#room-facilities-preview').addClass('d-none');
        return;
    }
    const list = JSON.parse(raw);
    if (!list.length) {
        $('#room-facilities-list').html('<span class="text-muted small">Belum ada fasilitas terdaftar.</span>');
    } else {
        $('#room-facilities-list').html(list.map(f =>
            `<span class="badge bg-info"><i class="bi ${f.icon} me-1"></i>${f.name}</span>`
        ).join(''));
    }
    $('#room-facilities-preview').removeClass('d-none');
}
$('#room-select').on('change', updateFacilitiesPreview);
updateFacilitiesPreview();
</script>
@endpush
