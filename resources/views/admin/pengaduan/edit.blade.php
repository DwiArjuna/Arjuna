<!-- resources/views/admin/pengaduan/edit.blade.php -->
@extends('layouts.app')

@section('title', 'Verifikasi Pengaduan - ' . $pengaduan->kode_pengaduan)

@section('content')
<div class="container mt-5">
    <h2>Verifikasi Pengaduan WiFi</h2>
    <p>Perbarui status dan tambahkan catatan penanganan untuk pengaduan ini.</p>

    <form action="{{ route('admin.pengaduan.update', $pengaduan->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="status" class="form-label">Status Keluhan</label>
            <select name="status" id="status" class="form-select" required>
                <option value="terbuka" {{ $pengaduan->status == 'terbuka' ? 'selected' : '' }}>Terbuka</option>
                <option value="dalam_proses" {{ $pengaduan->status == 'dalam_proses' ? 'selected' : '' }}>Dalam Proses</option>
                <option value="terselesaikan" {{ $pengaduan->status == 'terselesaikan' ? 'selected' : '' }}>Terselesaikan</option>
                <option value="ditolak" {{ $pengaduan->status == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="catatan_admin" class="form-label">Catatan Admin (Opsional)</label>
            <textarea name="catatan_admin" id="catatan_admin" class="form-control" rows="5" placeholder="Contoh: Diterima dan sedang dalam proses peninjauan...">{{ $pengaduan->catatan_admin }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        <a href="{{ route('admin.pengaduan.show', $pengaduan->id) }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection