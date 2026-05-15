<?php

namespace App\Filament\Resources\Services\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ServiceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                // =========================
                // NAMA LAYANAN
                // =========================
                TextInput::make('name')
                    ->label('Nama Layanan')
                    ->required()
                    ->maxLength(255)
                    ->placeholder('Contoh: Surat Keterangan Domisili'),

                // =========================
                // PERSYARATAN
                // =========================
                Textarea::make('requirements')
                    ->label('Persyaratan')
                    ->columnSpanFull()
                    ->rows(4)
                    ->placeholder('Contoh: KTP, KK, Surat Pengantar RT'),

                // =========================
                // PROSEDUR
                // =========================
                Textarea::make('procedure')
                    ->label('Prosedur Layanan')
                    ->columnSpanFull()
                    ->rows(5)
                    ->placeholder('Langkah-langkah pengurusan layanan...'),

                // =========================
                // BIAYA
                // =========================
                TextInput::make('fee')
                    ->label('Biaya Layanan')
                    ->required()
                    ->numeric()
                    ->prefix('Rp')
                    ->default(0)
                    ->helperText('Masukkan 0 jika gratis'),

                // =========================
                // WAKTU PROSES
                // =========================
                TextInput::make('processing_days')
                    ->label('Estimasi Proses (Hari)')
                    ->required()
                    ->numeric()
                    ->default(3)
                    ->suffix('hari'),

                // =========================
                // STATUS AKTIF
                // =========================
                Toggle::make('is_active')
                    ->label('Layanan Aktif')
                    ->default(true)
                    ->required(),

            ]);
    }
}
