<!-- resources/views/pengaduan/success.blade.php -->
@extends('layouts.app')

@section('title', 'Pengaduan Berhasil')

@section('content')
<div class="container mt-5">
    <div class="alert alert-success text-center">
        <h4>Pengaduan Anda berhasil dikirim!</h4>
        <p>Terima kasih telah melaporkan masalah WiFi. Tim kami akan segera meninjau dan memberikan solusi.</p>
        <a href="{{ route('pengaduan.saya') }}" class="btn btn-primary">Lihat Daftar Pengaduan Saya</a>
        <a href="{{ route('pengaduan.create') }}" class="btn btn-secondary">Ajukan Keluhan Baru</a>
    </div>
</div>
@endsection