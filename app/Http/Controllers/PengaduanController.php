<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class PengaduanController extends Controller
{
    public function create()
    {
        return view('pengaduan.create');
    }

    public function store(Request $request)
{
    $validator = Validator::make($request->all(), [
        'nama_pelanggan' => 'required|string|max:255',
        'email_pelanggan' => 'required|email',
        'nomor_kontak' => 'required|string',
        'deskripsi_pengaduan' => 'required|string',
    ]);

    if ($validator->fails()) {
        return redirect()->back()->withErrors($validator)->withInput();
    }

    // Simpan data tanpa kode dulu (isi placeholder)
    $pengaduan = Pengaduan::create([
        'user_id' => Auth::id(),
        'kode_pengaduan' => 'null', 
        'nama_pelanggan' => $request->nama_pelanggan,
        'email_pelanggan' => $request->email_pelanggan,
        'nomor_kontak' => $request->nomor_kontak,
        'deskripsi_pengaduan' => $request->deskripsi_pengaduan,
        'status' => 'terbuka',
    ]);


    $kode = 'WFC' . str_pad($pengaduan->id, 3, '0', STR_PAD_LEFT);

    // Update kode_pengaduan
    $pengaduan->update(['kode_pengaduan' => $kode]);

    return redirect()->route('pengaduan.saya')
        ->with('success', 'Keluhan Anda berhasil diajukan! Tim kami akan segera menindaklanjuti.');
}

    public function indexUser(Request $request)
    {
        $query = Pengaduan::where('user_id', auth()->id());

        // Filter berdasarkan status (jika ada parameter)
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $pengaduans = $query->get();

        return view('pengaduan.index_user', compact('pengaduans'));
    }


    public function show(Pengaduan $pengaduan)
    {
        // Pastikan user hanya bisa lihat pengaduan miliknya sendiri
        if ($pengaduan->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke pengaduan ini.');
        }

        return view('pengaduan.show', compact('pengaduan'));
    }

    public function success()
    {
        return view('pengaduan.success');
    }
}