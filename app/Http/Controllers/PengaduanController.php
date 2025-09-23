<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use App\Mail\PengaduanMail;
use Illuminate\Support\Facades\Log;


class PengaduanController extends Controller
{

    public function create()
    {
        return view('pengaduan.create');
    }


    public function store(Request $request)
    {

        $request->validate([
            'nama'      => 'required|string|max:255',
            'email'     => 'required|email|max:255',
            'jabatan'   => 'nullable|string|max:100',
            'no_hp'     => 'nullable|string|max:20',
            'nip'       => 'nullable|string|max:30',
            'deskripsi_masalah' => 'required|string',
            'file'      => 'nullable|mimes:pdf,doc,docx,jpg,png|max:2048',
            'nomor_pengaduan_kepolisian' => 'nullable|string|max:50',
        ]);


        $filePath = null;
        if ($request->hasFile('file')) {
            $filePath = $request->file('file')->store('pengaduan_files', 'public');
        }


        $nomorPengaduan = strtoupper(Str::random(10));


        $pengaduan = Pengaduan::create([
            'nama'      => $request->nama,
            'email'     => $request->email,
            'jabatan'   => $request->jabatan,
            'no_hp'     => $request->no_hp,
            'nip'       => $request->nip,
            'deskripsi_masalah' => $request->deskripsi_masalah,
            'file_path' => $filePath,
            'nomor_pengaduan' => $nomorPengaduan,
            'nomor_pengaduan_kepolisian' => $request->nomor_pengaduan_kepolisian,
            'status'    => 'terkirim',
        ]);


        try {
            Mail::to($pengaduan->email)->send(new PengaduanMail([
                'nama' => $pengaduan->nama,
                'nomor_pengaduan' => $pengaduan->nomor_pengaduan,
                'deskripsi_masalah' => $pengaduan->deskripsi_masalah,
                'status' => $pengaduan->status,
            ]));
        } catch (\Exception $e) {
            // Jika email gagal dikirim, jangan hentikan proses
            Log::error('Gagal mengirim email pengaduan: ' . $e->getMessage());
        }

        return redirect()->back()->with('success', "Pengaduan berhasil dikirim. Nomor Anda: {$nomorPengaduan}");
    }

    public function show($nomor)
    {
        $pengaduan = Pengaduan::where('nomor_pengaduan', $nomor)->first();

        if (!$pengaduan) {
            return view('pengaduan.status', ['error' => 'Nomor pengaduan tidak ditemukan.']);
        }

        return view('pengaduan.status', compact('pengaduan'));
    }


    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|string|in:terkirim,diproses,selesai,ditolak',
        ]);

        $pengaduan = Pengaduan::findOrFail($id);
        $pengaduan->status = $request->status;
        $pengaduan->save();


        try {
            Mail::to($pengaduan->email)->send(new PengaduanMail([
                'nama' => $pengaduan->nama,
                'nomor_pengaduan' => $pengaduan->nomor_pengaduan,
                'deskripsi_masalah' => $pengaduan->deskripsi_masalah,
                'status' => $pengaduan->status,
            ]));
        } catch (\Exception $e) {
            Log::error('Gagal mengirim email update status: ' . $e->getMessage());
        }

        return redirect()->back()->with('success', "Status pengaduan {$pengaduan->nomor_pengaduan} berhasil diperbarui menjadi {$pengaduan->status}");
    
    }

    // Tampilkan form input nomor pengaduan
    public function cekForm()
    {
        return view('pengaduan.cek');
    }

    // Proses pencarian
    public function cekNomor(Request $request)
    {
        $request->validate([
            'nomor_pengaduan' => 'required|string|max:50',
        ]);

        $pengaduan = Pengaduan::where('nomor_pengaduan', $request->nomor_pengaduan)->first();

        if (!$pengaduan) {
            return redirect()->back()->with('error', 'Nomor pengaduan tidak ditemukan.');
        }

        return view('pengaduan.status', compact('pengaduan'));
    }



}
