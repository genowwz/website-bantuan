<?php

namespace App\Filament\Resources\Pengaduans\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class PengaduanInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('nama'),
                TextEntry::make('jabatan'),
                TextEntry::make('no_hp'),
                TextEntry::make('nip'),
                TextEntry::make('file_path'),
                TextEntry::make('nomor_pengaduan'),
                TextEntry::make('nomor_pengaduan_kepolisian'),
                TextEntry::make('email')
                    ->label('Email address'),
                TextEntry::make('status'),
                TextEntry::make('created_at')
                    ->dateTime(),
                TextEntry::make('updated_at')
                    ->dateTime(),
            ]);
    }
}
