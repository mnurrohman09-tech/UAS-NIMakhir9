
@extends('layouts.public')

@section('title', 'Pesan Kamar - Grand Nusa Hotel')

@section('content')
<style>
    .booking-page {
        background: #f5f7fa;
        min-height: 100vh;
        padding-bottom: 60px;
        font-family: 'Poppins', sans-serif;
    }

    .booking-hero {
        background: linear-gradient(120deg, #101c2c, #263e59);
        color: #fff;
        padding: 48px 0 85px;
        position: relative;
        overflow: hidden;
    }

    .booking-hero::after {
        content: '';
        position: absolute;
        width: 270px;
        height: 270px;
        border: 1px solid rgba(212,175,106,.25);
        border-radius: 50%;
        right: -65px;
        top: -115px;
        box-shadow: 0 0 0 35px rgba(212,175,106,.04),
                    0 0 0 70px rgba(212,175,106,.03);
    }

    .booking-eyebrow {
        color: #e3bd78;
        font-size: 12px;
        font-weight: 600;
        letter-spacing: 3px;
        text-transform: uppercase;
    }

    .booking-hero h1 {
        font-size: clamp(28px, 5vw, 40px);
        font-weight: 700;
        margin: 12px 0;
    }

    .booking-hero p {
        color: #d5deea;
        max-width: 620px;
        font-size: 14px;
        line-height: 1.8;
        margin-bottom: 0;
    }

    .booking-wrapper {
        margin-top: -45px;
        position: relative;
        z-index: 2;
    }

    .booking-card {
        background: #fff;
        border: 1px solid #edf0f4;
        border-radius: 17px;
        overflow: hidden;
        box-shadow: 0 12px 35px rgba(16,28,44,.09);
    }

    .booking-card-header {
        background: linear-gradient(120deg, #172638, #263e59);
        color: #fff;
        padding: 23px 28px;
        border-bottom: 3px solid #d4af6a;
    }

    .booking-card-header h4 {
        font-weight: 700;
        font-size: 19px;
        margin: 0;
    }

    .booking-card-header p {
        color: #d5deea;
        font-size: 12px;
        margin: 6px 0 0;
    }

    .booking-card-body {
        padding: 30px;
    }

    .form-section-title {
        color: #172638;
        font-size: 14px;
        font-weight: 700;
        margin-bottom: 17px;
        padding-bottom: 11px;
        border-bottom: 1px solid #edf0f4;
    }

    .form-section-title i {
        color: #bd954e;
        margin-right: 8px;
    }

    .form-label {
        color: #34465a;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .required-mark {
        color: #dc3545;
    }

    .booking-card .form-control,
    .booking-card .form-select {
        min-height: 45px;
        border: 1px solid #dce2e9;
        border-radius: 9px;
        color: #263e59;
        font-size: 13px;
        padding: 10px 13px;
    }

    .booking-card textarea.form-control {
        min-height: 95px;
        resize: vertical;
    }

    .booking-card .form-control:focus,
    .booking-card .form-select:focus {
        border-color: #c49a50;
        box-shadow: 0 0 0 .2rem rgba(212,175,106,.15);
    }

    .form-hint {
        font-size: 10px;
        color: #8993a0;
        margin-top: 5px;
    }

    .alert {
        border-radius: 10px;
        font-size: 12px;
    }

    .alert ul {
        padding-left: 18px;
    }

    .btn-booking {
        background: linear-gradient(135deg, #d4af6a, #e8c98d);
        color: #172638;
        border: none;
        border-radius: 9px;
        padding: 12px 20px;
        font-size: 12px;
        font-weight: 700;
        transition: .3s;
    }

    .btn-booking:hover {
        background: #c49a50;
        color: #101c2c;
        transform: translateY(-2px);
    }

    .btn-back {
        border: 1px solid #dce2e9;
        color: #526174;
        background: #fff;
        border-radius: 9px;
        padding: 12px 18px;
        font-size: 12px;
        font-weight: 600;
        transition: .3s;
    }

    .btn-back:hover {
        background: #172638;
        color: #fff;
        border-color: #172638;
    }

    .booking-info {
        background: linear-gradient(145deg, #172638, #263e59);
        color: #fff;
        border-radius: 15px;
        padding: 25px;
        height: 100%;
        box-shadow: 0 8px 25px rgba(16,28,44,.10);
    }

    .booking-info h5 {
        font-size: 16px;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .booking-info > p {
        color: #d5deea;
        font-size: 12px;
        line-height: 1.8;
    }

    .info-divider {
        border-color: rgba(255,255,255,.15);
        margin: 20px 0;
    }

    .info-item {
        display: flex;
        gap: 12px;
        margin-bottom: 19px;
        align-items: flex-start;
    }

    .info-icon {
        width: 35px;
        height: 35px;
        flex-shrink: 0;
        border-radius: 9px;
        background: rgba(212,175,106,.15);
        color: #e3bd78;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .info-item strong {
        display: block;
        font-size: 12px;
        margin-bottom: 4px;
    }

    .info-item span {
        color: #c7d0dc;
        font-size: 11px;
        line-height: 1.6;
    }

    .booking-note {
        background: rgba(212,175,106,.10);
        border: 1px solid rgba(212,175,106,.25);
        border-radius: 10px;
        padding: 13px;
        color: #f0d7a7;
        font-size: 11px;
        line-height: 1.7;
    }

    @media(max-width: 767px) {
        .booking-hero {
            padding: 38px 0 75px;
        }

        .booking-card-body {
            padding: 20px;
        }

        .booking-card-header {
            padding: 20px;
        }

        .booking-actions {
            flex-direction: column;
        }

        .booking-actions .btn {
            width: 100%;
        }
    }
</style>

<div class="booking-page">

    {{-- HERO --}}
    <section class="booking-hero">
        <div class="container position-relative" style="z-index:1;">
            <span class="booking-eyebrow">
                <i class="bi bi-gem me-1"></i> Grand Nusa Hotel
            </span>

            <h1>Reservasi Kamar Anda</h1>

            <p>
                Lengkapi formulir pemesanan untuk merencanakan pengalaman
                menginap yang nyaman dan berkesan bersama Grand Nusa Hotel.
            </p>
        </div>
    </section>

    <div class="container booking-wrapper">
        <div class="row g-4">

            {{-- FORM PEMESANAN --}}
            <div class="col-lg-8">
                <div class="booking-card">

                    <div class="booking-card-header">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-calendar2-check fs-3 me-3"
                               style="color:#e3bd78;"></i>
                            <div>
                                <h4>Form Pemesanan Kamar</h4>
                                <p>Isi data berikut dengan lengkap dan benar.</p>
                            </div>
                        </div>
                    </div>

                    <div class="booking-card-body">

                        {{-- PESAN SUKSES --}}
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show"
                                 role="alert">
                                <i class="bi bi-check-circle-fill me-2"></i>
                                {{ session('success') }}
                                <button type="button" class="btn-close"
                                        data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        {{-- PESAN ERROR --}}
                        @if($errors->any())
                            <div class="alert alert-danger" role="alert">
                                <div class="fw-bold mb-2">
                                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                    Mohon periksa kembali data Anda:
                                </div>
                                <ul class="mb-0">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('pesan.store') }}" method="POST">
                            @csrf

                            {{-- PILIH KAMAR --}}
                            <div class="mb-4">
                                <div class="form-section-title">
                                    <i class="bi bi-door-open"></i>
                                    Informasi Kamar
                                </div>

                                <label class="form-label">
                                    Pilih Kamar
                                    <span class="required-mark">*</span>
                                </label>

                                <select name="kamar_hotel_id"
                                        class="form-select @error('kamar_hotel_id') is-invalid @enderror"
                                        required>
                                    <option value="">-- Pilih Kamar --</option>

                                    @foreach($kamars as $k)
                                        <option
                                            value="{{ $k->id }}"
                                            @selected((string) old('kamar_hotel_id', $selectedKamarId) === (string) $k->id)
                                        >
                                            {{ $k->id_kamar }} - {{ $k->tipe_kamar }}
                                            (Rp {{ number_format($k->harga_per_malam, 0, ',', '.') }}/malam
                                            | Max {{ $k->kapasitas_orang }} orang
                                            | {{ $k->status }})
                                        </option>
                                    @endforeach
                                </select>

                                <div class="form-hint">
                                    Pilih kamar sesuai kebutuhan dan kapasitas tamu.
                                </div>
                            </div>

                            {{-- DATA TAMU --}}
                            <div class="mb-4">
                                <div class="form-section-title">
                                    <i class="bi bi-person-vcard"></i>
                                    Data Pemesan
                                </div>

                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">
                                            Nama Lengkap Tamu
                                            <span class="required-mark">*</span>
                                        </label>
                                        <input
                                            type="text"
                                            name="nama_tamu"
                                            value="{{ old('nama_tamu') }}"
                                            class="form-control @error('nama_tamu') is-invalid @enderror"
                                            placeholder="Masukkan nama lengkap"
                                            required
                                        >
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">
                                            Nomor HP / WhatsApp
                                            <span class="required-mark">*</span>
                                        </label>
                                        <input
                                            type="text"
                                            name="no_hp"
                                            value="{{ old('no_hp') }}"
                                            class="form-control @error('no_hp') is-invalid @enderror"
                                            placeholder="Contoh: 081234567890"
                                            required
                                        >
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">
                                            Email <span class="text-muted">(Opsional)</span>
                                        </label>
                                        <input
                                            type="email"
                                            name="email"
                                            value="{{ old('email') }}"
                                            class="form-control @error('email') is-invalid @enderror"
                                            placeholder="nama@email.com"
                                        >
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">
                                            Jumlah Tamu (Orang)
                                            <span class="required-mark">*</span>
                                        </label>
                                        <input
                                            type="number"
                                            name="jumlah_tamu"
                                            value="{{ old('jumlah_tamu', 1) }}"
                                            class="form-control @error('jumlah_tamu') is-invalid @enderror"
                                            min="1"
                                            required
                                        >
                                    </div>
                                </div>
                            </div>

                            {{-- TANGGAL MENGINAP --}}
                            <div class="mb-4">
                                <div class="form-section-title">
                                    <i class="bi bi-calendar-range"></i>
                                    Jadwal Menginap
                                </div>

                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">
                                            Tanggal Check-In
                                            <span class="required-mark">*</span>
                                        </label>
                                        <input
                                            type="date"
                                            name="tanggal_checkin"
                                            value="{{ old('tanggal_checkin', now()->toDateString()) }}"
                                            class="form-control @error('tanggal_checkin') is-invalid @enderror"
                                            required
                                        >
                                        <div class="form-hint">Tanggal mulai menginap.</div>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">
                                            Tanggal Check-Out
                                            <span class="required-mark">*</span>
                                        </label>
                                        <input
                                            type="date"
                                            name="tanggal_checkout"
                                            value="{{ old('tanggal_checkout', now()->addDay()->toDateString()) }}"
                                            class="form-control @error('tanggal_checkout') is-invalid @enderror"
                                            required
                                        >
                                        <div class="form-hint">Tanggal meninggalkan kamar.</div>
                                    </div>
                                </div>
                            </div>

                            {{-- CATATAN --}}
                            <div class="mb-4">
                                <div class="form-section-title">
                                    <i class="bi bi-chat-left-text"></i>
                                    Permintaan Tambahan
                                </div>

                                <label class="form-label">
                                    Catatan Tambahan
                                    <span class="text-muted">(Opsional)</span>
                                </label>

                                <textarea
                                    name="catatan"
                                    rows="3"
                                    class="form-control @error('catatan') is-invalid @enderror"
                                    placeholder="Tuliskan permintaan khusus atau perkiraan waktu tiba..."
                                >{{ old('catatan') }}</textarea>
                            </div>

                            {{-- TOMBOL --}}
                            <div class="d-flex flex-wrap gap-2 booking-actions mt-4">
                                <button type="submit" class="btn btn-booking">
                                    <i class="bi bi-send-fill me-2"></i>
                                    Kirim Pesanan Kamar
                                </button>

                                <a href="{{ route('kamar.publik') }}"
                                   class="btn btn-back">
                                    <i class="bi bi-arrow-left me-2"></i>
                                    Kembali ke Daftar Kamar
                                </a>
                            </div>

                            <p class="form-hint mt-3 mb-0">
                                <i class="bi bi-shield-check me-1"></i>
                                Pastikan seluruh informasi pemesanan sudah benar sebelum dikirim.
                            </p>
                        </form>
                    </div>
                </div>
            </div>

            {{-- INFORMASI SAMPING --}}
            <div class="col-lg-4">
                <div class="booking-info">
                    <span class="booking-eyebrow">INFORMASI RESERVASI</span>

                    <h5 class="mt-3">Nikmati Pengalaman Menginap Terbaik</h5>

                    <p>
                        Kami siap menyambut Anda dengan pelayanan ramah
                        dan fasilitas yang memberikan kenyamanan selama menginap.
                    </p>

                    <hr class="info-divider">

                    <div class="info-item">
                        <div class="info-icon">
                            <i class="bi bi-door-open"></i>
                        </div>
                        <div>
                            <strong>Pilihan Kamar</strong>
                            <span>Pilih tipe kamar sesuai kebutuhan dan kapasitas tamu.</span>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-icon">
                            <i class="bi bi-calendar-check"></i>
                        </div>
                        <div>
                            <strong>Jadwal Menginap</strong>
                            <span>Tentukan tanggal check-in dan check-out Anda.</span>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-icon">
                            <i class="bi bi-person-check"></i>
                        </div>
                        <div>
                            <strong>Data Pemesan</strong>
                            <span>Masukkan informasi kontak yang dapat dihubungi.</span>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-icon">
                            <i class="bi bi-chat-dots"></i>
                        </div>
                        <div>
                            <strong>Permintaan Khusus</strong>
                            <span>Sampaikan kebutuhan tambahan melalui kolom catatan.</span>
                        </div>
                    </div>

                    <hr class="info-divider">

                    <div class="booking-note">
                        <i class="bi bi-info-circle-fill me-1"></i>
                        Pastikan tanggal dan jumlah tamu sesuai dengan rencana
                        menginap Anda. Pemesanan akan diproses sesuai ketentuan hotel.
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
