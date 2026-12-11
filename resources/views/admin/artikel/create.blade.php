@extends('layouts.admin')

@section('title', 'Tambah Artikel')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-bold">Tambah Artikel Baru</h5>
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

        <form action="{{ route('admin.artikel.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label">Judul Artikel <span class="text-danger">*</span></label>
                    <input type="text" name="judul" value="{{ old('judul') }}" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Kategori <span class="text-danger">*</span></label>
                    <input type="text" name="kategori" value="{{ old('kategori', 'Tips Menginap') }}" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Tanggal Terbit <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal_terbit" value="{{ old('tanggal_terbit', now()->toDateString()) }}" class="form-control" required>
                </div>
                <div class="col-md-8">
                    <label class="form-label">Gambar Artikel</label>
                    <input type="file" name="gambar" class="form-control" accept="image/*">
                </div>
                <div class="col-md-12">
                    <label class="form-label">Ringkasan <span class="text-danger">*</span></label>
                    <textarea name="ringkasan" rows="2" class="form-control" required>{{ old('ringkasan') }}</textarea>
                </div>
                <div class="col-md-12">
                    <label class="form-label">Konten Artikel <span class="text-danger">*</span></label>
                    <textarea name="konten" rows="6" class="form-control" required>{{ old('konten') }}</textarea>
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Simpan Artikel</button>
                <a href="{{ route('admin.artikel.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
</div>
@endsection