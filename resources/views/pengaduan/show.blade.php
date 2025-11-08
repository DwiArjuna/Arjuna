@extends('layouts.app')

@section('title', 'Detail Keluhan WiFi - ' . $pengaduan->kode_pengaduan)

@section('content')
<div class="container mt-5">
    <h2 class="card-header">Detail Keluhan WiFi</h2>
    <p class="text-muted">Lihat informasi lengkap tentang keluhan WiFi dan perubahan status penanganannya.</p>

    <!-- Detail Pelanggan -->
    <div class="card mb-4 border-primary">
        <div class="card-header bg-primary text-white">Detail Pelanggan</div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <strong>Nama Pelanggan:</strong><br>
                    {{ $pengaduan->nama_pelanggan }}
                </div>
                <div class="col-md-6">
                    <strong>Email Pelanggan:</strong><br>
                    {{ $pengaduan->email_pelanggan }}
                </div>
                <div class="col-md-6 mt-3">
                    <strong>Nomor Kontak:</strong><br>
                    {{ $pengaduan->nomor_kontak }}
                </div>
            </div>
        </div>
    </div>

    <!-- Deskripsi Keluhan -->
    <div class="card mb-4">
        <div class="card-header">Deskripsi Keluhan</div>
        <div class="card-body">
            {{ $pengaduan->deskripsi_pengaduan }}
        </div>
    </div>

    <!-- Penanganan & Status Keluhan -->
    <div class="card">
        <div class="card-header">Penanganan & Status Keluhan</div>
        <div class="card-body">
            <div class="mb-3">
                <strong>Catatan Penanganan:</strong>
                <div class="bg-light p-3 rounded mt-2">
                    {{ $pengaduan->catatan_admin ?? 'Belum ada catatan.' }}
                </div>
            </div>

            <div class="mb-3">
                <strong>Status Keluhan:</strong>
                <div class="bg-light p-3 rounded mt-2">
                    <span class="badge 
                        @if($pengaduan->status == 'terbuka') bg-danger 
                        @elseif($pengaduan->status == 'dalam_proses') bg-warning 
                        @elseif($pengaduan->status == 'terselesaikan') bg-success 
                        @else bg-secondary @endif">
                        {{ ucfirst(str_replace('_', ' ', $pengaduan->status)) }}
                    </span>
                </div>
            </div>

            @if(auth()->user()->is_admin)
                <a href="{{ route('admin.pengaduan.edit', $pengaduan->id) }}" class="btn btn-primary">Verifikasi Penanganan</a>
            @endif
            <a href="{{ route('pengaduan.saya') }}" class="btn btn-secondary">Kembali ke Dashboard</a>
        </div>
    </div>
</div>
@endsection