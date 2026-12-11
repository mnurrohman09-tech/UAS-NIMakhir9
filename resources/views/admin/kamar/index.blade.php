@extends('layouts.admin')

@section('title', 'Data Kamar Hotel')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
        <h5 class="mb-0 fw-bold">Data Kamar Hotel</h5>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.kamar.pdf') }}" class="btn btn-danger btn-sm" target="_blank">Export PDF</a>
            <a href="{{ route('admin.kamar.create') }}" class="btn btn-primary btn-sm">+ Tambah Kamar</a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="tabelKamar" class="table table-striped table-bordered align-middle w-100">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>ID Kamar</th>
                        <th>Gambar</th>
                        <th>Tipe Kamar</th>
                        <th>Harga / Malam</th>
                        <th>Fasilitas</th>
                        <th>Status</th>
                        <th>Kapasitas</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($kamars as $index => $kamar)
                        @php
                            $imgPath = trim((string) ($kamar->gambar ?? ''));
                            $kamarImgUrl = null;

                            if ($imgPath !== '') {
                                if (\Illuminate\Support\Str::startsWith($imgPath, ['http://', 'https://'])) {
                                    $kamarImgUrl = $imgPath;
                                } elseif (\Illuminate\Support\Str::startsWith($imgPath, ['uploads/', '/uploads/', 'storage/', '/storage/'])) {
                                    $kamarImgUrl = asset(ltrim($imgPath, '/'));
                                } else {
                                    $kamarImgUrl = asset('storage/' . ltrim($imgPath, '/'));
                                }
                            }
                        @endphp
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td><strong>{{ $kamar->id_kamar }}</strong></td>
                            <td>
                                @if($kamarImgUrl)
                                    <img src="{{ $kamarImgUrl }}" alt="{{ $kamar->tipe_kamar }}" width="70" height="50" style="object-fit: cover;" class="rounded">
                                @else
                                    <span class="text-muted small">Kosong</span>
                                @endif
                            </td>
                            <td>{{ $kamar->tipe_kamar }}</td>
                            <td>Rp {{ number_format($kamar->harga_per_malam, 0, ',', '.') }}</td>
                            <td>{{ $kamar->fasilitas }}</td>
                            <td>
                                <span class="badge {{ $kamar->status === 'Tersedia' ? 'bg-success' : ($kamar->status === 'Terisi' ? 'bg-danger' : 'bg-warning text-dark') }}">
                                    {{ $kamar->status }}
                                </span>
                            </td>
                            <td>{{ $kamar->kapasitas_orang }} Orang</td>
                            <td class="text-nowrap">
                                <a href="{{ route('admin.kamar.show', $kamar->id) }}" class="btn btn-info btn-sm text-white">Detail</a>
                                <a href="{{ route('admin.kamar.edit', $kamar->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                <form action="{{ route('admin.kamar.destroy', $kamar->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data kamar ini?')">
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
        $('#tabelKamar').DataTable();
    });
</script>
@endpush