@extends('layouts.app')

@section('title', 'Ajukan Keluhan WiFi')

@section('content')
<div class="container">
    <h2 class="card-header">Laporkan Masalah WiFi Anda</h2>
    <div style="display: flex; gap: 30px; flex-wrap: wrap;">
        <div style="flex: 1; min-width: 300px;">
            <div class="card" style="text-align: center;">
                <img src="{{ asset('images/image.png') }}" 
                     alt="WiFi Problem"
                     style="widt45%; height:200px; object-fit:cover; border-radius:8px; margin-bottom:15px;">
                <h3>Kami Peduli pada Koneksi Anda</h3>
                <p style="color:#666;">Laporkan gangguan WiFi dengan cepat. Tim kami akan segera menindaklanjuti.</p>
            </div>
        </div>
        <div style="flex: 1; min-width: 300px;">
            <div class="card">
                <form method="POST" action="{{ route('pengaduan.store') }}">
                    @csrf
                    <div class="form-group">
                        <label for="nama_pelanggan">Nama Lengkap</label>
                        <input type="text" name="nama_pelanggan" id="nama_pelanggan" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="email_pelanggan">Email</label>
                        <input type="email" name="email_pelanggan" id="email_pelanggan" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="nomor_kontak">Nomor Kontak</label>
                        <input type="tel" name="nomor_kontak" id="nomor_kontak" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="deskripsi_pengaduan">Deskripsi Keluhan</label>
                        <textarea name="deskripsi_pengaduan" id="deskripsi_pengaduan" class="form-control" rows="5" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Kirim Pengaduan</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection 