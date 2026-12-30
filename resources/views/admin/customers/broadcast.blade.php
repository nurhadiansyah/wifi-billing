@extends('layouts.admin_master')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <h1 class="h4 fw-bold py-3 mb-4"><span class="text-muted fw-light">Jaringan /</span> Broadcast Gangguan</h1>
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h2 class="h5 mb-0">Kirim Broadcast Gangguan Jaringan</h2>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <form action="{{ route('admin.broadcast.send') }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="form-label" for="nas">Pilih NAS Target</label>
                        <select class="form-select" id="nas" name="nas" required>
                            <option value="">-- Pilih NAS --</option>
                            @foreach($nasList as $nas)
                                <option value="{{ $nas }}">{{ $nas }}</option>
                            @endforeach
                        </select>
                        <div class="form-text">Pesan akan dikirim ke semua pelanggan aktif yang terhubung di NAS ini.</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="message">Pesan Broadcast</label>
                        <textarea id="message" name="message" class="form-control" rows="6" placeholder="Contoh: Yth Pelanggan Dreamnet, saat ini sedang terjadi gangguan jaringan pada area Anda. Tim teknisi sedang melakukan perbaikan. Mohon maaf atas ketidaknyamanan ini." required></textarea>
                    </div>

                    <div class="alert alert-info mb-3" role="note">
                        Pengiriman menggunakan <strong>Meta WhatsApp Cloud API</strong>. Untuk jangkauan broadcast proaktif ke semua pelanggan aktif di NAS, atur <strong>Template Broadcast Gangguan</strong> pada <a href="{{ route('admin.pengaturan.index') }}" class="fw-bold text-decoration-underline">Pengaturan WhatsApp</a>.
                    </div>

                    <button type="submit" class="btn btn-primary" onclick="return confirm('Kirim pesan broadcast ke seluruh pelanggan aktif di NAS tersebut via Meta WhatsApp Cloud API?')">
                        <i class="bx bx-send me-1" aria-hidden="true"></i> Kirim Broadcast
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
