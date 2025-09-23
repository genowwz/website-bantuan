<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PengaduanSeeder extends Seeder
{
    public function run(): void
    {
        // contoh pengaduan dari ASN
        DB::table('pengaduan')->insert([
            [
                'nama' => 'Budi Santoso',
                'jabatan' => 'Staff IT',
                'no_hp' => '08123456789',
                'nip' => '1987654321',
                'email' => 'budi@example.com',
                'deskripsi_masalah' => 'Laptop tidak bisa login ke sistem e-Office.',
                'file_path' => 'pengaduan/berkas1.pdf',
                'nomor_pengaduan_kepolisian' => 'POL-1234',
                'nomor_pengaduan' => 'PGD-0001',
                'status' => 'terkirim',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Siti Aminah',
                'jabatan' => 'Kasubbag Kepegawaian',
                'no_hp' => '081298765432',
                'nip' => '1990123456',
                'email' => 'siti@example.com',
                'deskripsi_masalah' => 'Tidak bisa akses aplikasi penggajian.',
                'file_path' => 'pengaduan/berkas2.pdf',
                'nomor_pengaduan_kepolisian' => null,
                'nomor_pengaduan' => 'PGD-0002',
                'status' => 'proses',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // contoh admin (users bawaan filament)
        $userId = DB::table('users')->insertGetId([
            'name' => 'Admin Desa',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'), // login pakai ini
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // ambil salah satu pengaduan
        $pengaduanId = DB::table('pengaduan')->first()->id;

        // contoh respon dari admin
        DB::table('respon')->insert([
            'pengaduan_id' => $pengaduanId,
            'user_id' => $userId,
            'isi_respon' => 'Terima kasih atas laporan Anda, segera ditindaklanjuti.',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // contoh notifikasi
        DB::table('notifikasi')->insert([
            'pengaduan_id' => $pengaduanId,
            'user_id' => $userId,
            'pesan' => 'Pengaduan baru dari Budi Santoso.',
            'is_read' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
