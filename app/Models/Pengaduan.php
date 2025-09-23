<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengaduan extends Model
{
    use HasFactory;

    protected $table = 'pengaduan';

    protected $fillable = [
        'nama',
        'jabatan',
        'no_hp',
        'nip',
        'email', 
        'deskripsi_masalah',
        'file_path',
        'nomor_pengaduan',
        'nomor_pengaduan_kepolisian',
        'status',
    ];

    public function notifikasi()
    {
        return $this->hasMany(Notifikasi::class);
    }

    public function respon()
    {
        return $this->hasMany(Respon::class);
    }
}
