@extends('layouts.app')

@section('title', 'Daftar Pengaduan Saya')

@section('content')
<div class="container">
    <h2 class="card-header">Daftar Semua Pengaduan WiFi</h2>
    <p>Manajemen semua pengaduan dari pelanggan.</p>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>ID Keluhan</th>
                    <th>Nama Pelanggan</th>
                    <th>Ringkasan Keluhan</th>
                    <th>Status</th>
                    <th>Tanggal Diajukan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pengaduans as $p)
                <tr>    
                    <td data-label="ID_keluhan">{{ $loop->iteration }}</td>
                    <td data-label="Nama">{{ $p->nama_pelanggan }}</td>
                    <td data-label="keluhan">{{ Str::limit($p->deskripsi_pengaduan, 50) }}</td>
                    <td data-label="Status">
                        <span class="badge 
                            @if($p->status == 'terbuka') badge-danger 
                            @elseif($p->status == 'dalam_proses') badge-warning 
                            @elseif($p->status == 'terselesaikan') badge-success 
                            @else badge-secondary @endif">
                            {{ ucfirst(str_replace('_', ' ', $p->status)) }}
                        </span>
                    </td>
                    <td data-label="Tanggal">{{ $p->created_at->format('Y-m-d') }}</td>
                    <td data-label="Aksi">
                        <a href="{{ route('pengaduan.show', $p->id) }}" class="btn btn-sm">Detail</a>
                        @if(auth()->user()->is_admin)
                            <a href="{{ route('admin.pengaduan.edit', $p->id) }}" class="btn btn-sm">Verifikasi</a>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-4">
                        Belum ada keluhan yang diajukan. 
                        <a href="{{ route('pengaduan.create') }}" class="btn btn-outline">Ajukan sekarang!</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection