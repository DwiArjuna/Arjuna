@extends('layouts.app')

@section('title', 'Dashboard Admin - Keluhan WiFi')

@section('content')
<div class="container">
    <h2 class="card-header">Daftar Semua Keluhan</h2>
    <p>Kelola dan verifikasi keluhan dari pelanggan.</p>

    <!-- Filter Status -->
    <div class="mb-4">
        <strong>Filter berdasarkan status:</strong><br>
        <a href="{{ route('admin.pengaduan.index') }}" class="btn {{ request('status') == null ? 'btn-primary' : 'btn-outline' }}">Semua</a>
        <a href="{{ route('admin.pengaduan.index', ['status' => 'terbuka']) }}" class="btn {{ request('status') == 'terbuka' ? 'btn-primary' : 'btn-outline' }}">Belum Diproses</a>
        <a href="{{ route('admin.pengaduan.index', ['status' => 'dalam_proses']) }}" class="btn {{ request('status') == 'dalam_proses' ? 'btn-primary' : 'btn-outline' }}">Dalam Proses</a>
        <a href="{{ route('admin.pengaduan.index', ['status' => 'terselesaikan']) }}" class="btn {{ request('status') == 'terselesaikan' ? 'btn-primary' : 'btn-outline' }}">Selesai</a>
        <a href="{{ route('admin.pengaduan.index', ['status' => 'ditolak']) }}" class="btn {{ request('status') == 'ditolak' ? 'btn-primary' : 'btn-outline' }}">Ditolak</a>
    </div>

    <!-- Tabel Keluhan -->
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Pelanggan</th>
                    <th>Keluhan</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pengaduans as $p)
                <tr>
                    <td>{{ $p->kode_pengaduan }}</td>
                    <td>{{ $p->nama_pelanggan }}</td>
                    <td>{{ Str::limit($p->deskripsi_pengaduan, 40) }}</td>
                    <td>
                        <span class="badge 
                            @if($p->status == 'terbuka') badge-danger 
                            @elseif($p->status == 'terselesaikan') badge-success 
                            @elseif($p->status == 'dalam_proses') badge-warning 
                            @else badge-secondary @endif">
                            {{ ucfirst(str_replace('_', ' ', $p->status)) }}
                        </span>
                    </td>
                    <td>{{ $p->created_at->format('d M Y') }}</td>
                    <td>
                        <a href="{{ route('admin.pengaduan.show', $p) }}" class="btn btn-sm">Detail</a>
                        <a href="{{ route('admin.pengaduan.edit', $p) }}" class="btn btn-sm">Verifikasi</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-4">Tidak ada keluhan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection