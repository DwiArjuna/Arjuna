<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengaduan extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'kode_pengaduan',
        'user_id',
        'nama_pelanggan',
        'email_pelanggan',
        'nomor_kontak',
        'deskripsi_pengaduan',
        'status',
        'catatan_admin',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relasi ke User (opsional tapi disarankan)
     */
    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }
}