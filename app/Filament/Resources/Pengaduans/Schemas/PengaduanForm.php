<?php

namespace App\Filament\Resources\Pengaduans\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class PengaduanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama')
                    ->required(),
                TextInput::make('jabatan')
                    ->required(),
                TextInput::make('no_hp')
                    ->required(),
                TextInput::make('nip')
                    ->required(),
                Textarea::make('deskripsi_masalah')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('file_path'),
                TextInput::make('nomor_pengaduan')
                    ->required(),
                TextInput::make('nomor_pengaduan_kepolisian'),
                TextInput::make('email')
                    ->label('Email address')
                    ->email(),
                Select::make('status')
                    ->options([
            'terkirim' => 'Terkirim',
            'proses' => 'Proses',
            'tidak valid' => 'Tidak valid',
            'selesai' => 'Selesai',
        ])
                    ->default('terkirim')
                    ->required(),
            ]);
    }
}
