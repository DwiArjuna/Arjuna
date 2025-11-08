<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use Illuminate\Http\Request;

class PengaduanAdminController extends Controller
{
    public function index(Request $request)
    {
        $query = Pengaduan::with('user')->latest();

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $pengaduans = $query->get();

        return view('admin.pengaduan.index', compact('pengaduans'));
    }

    public function show(Pengaduan $pengaduan)
    {
        if (!$pengaduan->kode_pengaduan) {
            // Cari nomor urut global
            $urutan = Pengaduan::whereNotNull('kode_pengaduan')->count() + 1;
            $kode = 'WFC' . str_pad($urutan, 3, '0', STR_PAD_LEFT);
            $pengaduan->update(['kode_pengaduan' => $kode]);
        }
        return view('admin.pengaduan.show', compact('pengaduan'));
    }

    public function edit($id)
    {
        $pengaduan = Pengaduan::findOrFail($id);
        return view('admin.pengaduan.edit', compact('pengaduan'));
    }

    public function update(Request $request, $id)
    {
        $pengaduan = Pengaduan::findOrFail($id);

        $pengaduan->update([
            'status' => $request->status,
            'catatan_admin' => $request->catatan_admin,
        ]);

        return redirect()->route('admin.pengaduan.index')
            ->with('success', 'Status pengaduan berhasil diperbarui.');
    }
}