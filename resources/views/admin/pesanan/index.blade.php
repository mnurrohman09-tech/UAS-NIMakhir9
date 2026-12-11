@extends('layouts.admin')

@section('title', 'Data Pesanan Kamar')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
        <h5 class="mb-0 fw-bold">Data Pesanan Kamar</h5>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.pesanan.pdf') }}" class="btn btn-danger btn-sm" target="_blank">Export PDF Pesanan</a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="tabelPesanan" class="table table-striped table-bordered align-middle w-100">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Kode Booking</th>
                        <th>Kamar</th>
                        <th>Nama Tamu</th>
                        <th>No. HP</th>
                        <th>Check-In / Out</th>
                        <th>Tamu</th>
                        <th>Total Harga</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pesanans as $i => $p)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td><strong>{{ $p->kode_booking }}</strong></td>
                            <td>{{ $p->kamar?->id_kamar }} - {{ $p->kamar?->tipe_kamar }}</td>
                            <td>{{ $p->nama_tamu }}</td>
                            <td>{{ $p->no_hp }}</td>
                            <td class="small">{{ $p->tanggal_checkin->format('d/m/Y') }} &rarr; {{ $p->tanggal_checkout->format('d/m/Y') }}</td>
                            <td>{{ $p->jumlah_tamu }}</td>
                            <td>Rp {{ number_format($p->total_harga, 0, ',', '.') }}</td>
                            <td>
                                <form action="{{ route('admin.pesanan.status', $p->id) }}" method="POST" class="d-flex gap-1">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status_pesanan" class="form-select form-select-sm" onchange="this.form.submit()">
                                        @foreach(['Menunggu', 'Dikonfirmasi', 'Selesai', 'Dibatalkan'] as $st)
                                            <option value="{{ $st }}" @selected($p->status_pesanan === $st)>{{ $st }}</option>
                                        @endforeach
                                    </select>
                                </form>
                            </td>
                            <td>
                                <form action="{{ route('admin.pesanan.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Hapus pesanan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        $('#tabelPesanan').DataTable();
    });
</script>
@endpush