@extends('layouts.admin')

@section('title', 'Kelola Artikel')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h5 class="mb-0 fw-bold">Kelola Artikel</h5>
        <a href="{{ route('admin.artikel.create') }}" class="btn btn-primary btn-sm">+ Tambah Artikel</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="tabelArtikel" class="table table-striped table-bordered align-middle w-100">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Gambar</th>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Tanggal Terbit</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($artikels as $i => $art)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>
                                @if($art->gambar)
                                    <img src="{{ asset('storage/' . $art->gambar) }}" width="70" height="45" style="object-fit: cover;" class="rounded">
                                @else
                                    <span class="text-muted small">Kosong</span>
                                @endif
                            </td>
                            <td><strong>{{ $art->judul }}</strong></td>
                            <td>{{ $art->kategori }}</td>
                            <td>{{ $art->tanggal_terbit->format('d/m/Y') }}</td>
                            <td class="text-nowrap">
                                <a href="{{ route('admin.artikel.edit', $art->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                <form action="{{ route('admin.artikel.destroy', $art->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus artikel ini?')">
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
        $('#tabelArtikel').DataTable();
    });
</script>
@endpush