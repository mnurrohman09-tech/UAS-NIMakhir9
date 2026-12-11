@extends('layouts.admin')

@section('title', 'Edit Data Kamar Hotel')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-bold">Edit Data Kamar Hotel - {{ $kamar->id_kamar }}</h5>
    </div>
    <div class="card-body">
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.kamar.update', $kamar->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">ID Kamar <span class="text-danger">*</span></label>
                    <input type="text" name="id_kamar" value="{{ old('id_kamar', $kamar->id_kamar) }}" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Tipe Kamar <span class="text-danger">*</span></label>
                    <input type="text" name="tipe_kamar" value="{{ old('tipe_kamar', $kamar->tipe_kamar) }}" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Harga per Malam (Rp) <span class="text-danger">*</span></label>
                    <input type="number" name="harga_per_malam" value="{{ old('harga_per_malam', $kamar->harga_per_malam) }}" class="form-control" min="0" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Kapasitas Orang <span class="text-danger">*</span></label>
                    <input type="number" name="kapasitas_orang" value="{{ old('kapasitas_orang', $kamar->kapasitas_orang) }}" class="form-control" min="1" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Status <span class="text-danger">*</span></label>
                    <select name="status" class="form-select" required>
                        <option value="Tersedia" @selected(old('status', $kamar->status) === 'Tersedia')>Tersedia</option>
                        <option value="Terisi" @selected(old('status', $kamar->status) === 'Terisi')>Terisi</option>
                        <option value="Perbaikan" @selected(old('status', $kamar->status) === 'Perbaikan')>Perbaikan</option>
                    </select>
                </div>
                <div class="col-md-12">
                    <label class="form-label">Fasilitas <span class="text-danger">*</span></label>
                    <textarea name="fasilitas" rows="3" class="form-control" required>{{ old('fasilitas', $kamar->fasilitas) }}</textarea>
                </div>
                <div class="col-md-12">
                    <label class="form-label">Gambar Kamar</label>
                    @if($kamar->gambar)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $kamar->gambar) }}" alt="{{ $kamar->tipe_kamar }}" width="120" class="rounded">
                        </div>
                    @endif
                    <input type="file" name="gambar" class="form-control" accept="image/*">
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Update Data</button>
                <a href="{{ route('admin.kamar.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
</div>
@endsection