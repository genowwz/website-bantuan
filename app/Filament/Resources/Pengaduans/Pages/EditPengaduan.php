<?php

namespace App\Filament\Resources\Pengaduans\Pages;

use App\Filament\Resources\Pengaduans\PengaduanResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Mail;
use App\Mail\PengaduanMail;

class EditPengaduan extends EditRecord
{
    protected static string $resource = PengaduanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }

    // Hook setelah record diupdate
    protected function afterSave(): void
    {
        $pengaduan = $this->record; // data pengaduan yang baru disimpan

        Mail::to($pengaduan->email)->send(new PengaduanMail([
            'nama' => $pengaduan->nama,
            'nomor_pengaduan' => $pengaduan->nomor_pengaduan,
            'deskripsi_masalah' => $pengaduan->deskripsi_masalah,
            'status' => $pengaduan->status, // status terbaru
        ]));
    }
}
