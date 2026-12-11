@extends('layouts.admin')

@section('title', 'Edit Artikel')

@section('content')
@php
    $imgPath = trim((string) ($artikel->gambar ?? ''));
    $artikelImgUrl = null;

    if ($imgPath !== '') {
        if (\Illuminate\Support\Str::startsWith($imgPath, ['http://', 'https://'])) {
            $artikelImgUrl = $imgPath;
        } elseif (\Illuminate\Support\Str::startsWith($imgPath, ['uploads/', '/uploads/', 'storage/', '/storage/'])) {
            $artikelImgUrl = asset(ltrim($imgPath, '/'));
        } else {
            $artikelImgUrl = asset('storage/' . ltrim($imgPath, '/'));
        }
    }
@endphp

<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-bold">Edit Artikel</h5>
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

        <form action="{{ route('admin.artikel.update', $artikel->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label">Judul Artikel <span class="text-danger">*</span></label>
                    <input type="text" name="judul" value="{{ old('judul', $artikel->judul) }}" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Kategori <span class="text-danger">*</span></label>
                    <input type="text" name="kategori" value="{{ old('kategori', $artikel->kategori) }}" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Tanggal Terbit <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal_terbit" value="{{ old('tanggal_terbit', $artikel->tanggal_terbit->toDateString()) }}" class="form-control" required>
                </div>
                <div class="col-md-8">
                    <label class="form-label">Gambar Artikel</label>
                    @if($artikelImgUrl)
                        <div class="mb-2">
                            <img src="{{ $artikelImgUrl }}" width="120" class="rounded" alt="{{ $artikel->judul }}">
                        </div>
                    @endif
                    <input type="file" name="gambar" class="form-control" accept="image/*">
                </div>
                <div class="col-md-12">
                    <label class="form-label">Ringkasan <span class="text-danger">*</span></label>
                    <textarea name="ringkasan" rows="2" class="form-control" required>{{ old('ringkasan', $artikel->ringkasan) }}</textarea>
                </div>
                <div class="col-md-12">
                    <label class="form-label">Konten Artikel <span class="text-danger">*</span></label>
                    <textarea name="konten" rows="6" class="form-control" required>{{ old('konten', $artikel->konten) }}</textarea>
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Update Artikel</button>
                <a href="{{ route('admin.artikel.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
</div>
@endsection