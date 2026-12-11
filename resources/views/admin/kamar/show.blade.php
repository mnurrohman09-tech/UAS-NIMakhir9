@extends('layouts.admin')

@section('title', 'Detail Kamar Hotel')

@section('content')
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

<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-bold">Detail Kamar - {{ $kamar->id_kamar }}</h5>
    </div>
    <div class="card-body">
        <div class="row g-4">
            <div class="col-md-4">
                @if($kamarImgUrl)
                    <img src="{{ $kamarImgUrl }}" alt="{{ $kamar->tipe_kamar }}" class="img-fluid rounded">
                @else
                    <div class="bg-secondary text-white d-flex align-items-center justify-content-center rounded" style="height: 220px;">
                        <span>Tidak Ada Gambar</span>
                    </div>
                @endif
            </div>
            <div class="col-md-8">
                <table class="table table-bordered">
                    <tr><th width="200">ID Kamar</th><td>{{ $kamar->id_kamar }}</td></tr>
                    <tr><th>Tipe Kamar</th><td>{{ $kamar->tipe_kamar }}</td></tr>
                    <tr><th>Harga per Malam</th><td>Rp {{ number_format($kamar->harga_per_malam, 0, ',', '.') }}</td></tr>
                    <tr><th>Kapasitas Orang</th><td>{{ $kamar->kapasitas_orang }} Orang</td></tr>
                    <tr><th>Status</th><td>{{ $kamar->status }}</td></tr>
                    <tr><th>Fasilitas</th><td>{{ $kamar->fasilitas }}</td></tr>
                </table>
                <a href="{{ route('admin.kamar.edit', $kamar->id) }}" class="btn btn-warning">Edit</a>
                <a href="{{ route('admin.kamar.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </div>
</div>
@endsection