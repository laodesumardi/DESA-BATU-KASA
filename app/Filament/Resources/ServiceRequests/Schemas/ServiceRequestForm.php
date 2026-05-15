<?php

namespace App\Filament\Resources\ServiceRequests\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Schema;

class ServiceRequestForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                // =========================
                // NOMOR REQUEST
                // =========================
                TextInput::make('request_number')
                    ->label('No. Permohonan')
                    ->required()
                    ->maxLength(50)
                    ->unique(ignoreRecord: true),

                // =========================
                // RESIDENT (ANTI ERROR FIX)
                // =========================
                Select::make('resident_id')
                    ->label('Warga')

                    // 🔥 FIX UTAMA DI SINI
                    ->relationship(
                        'resident',
                        'full_name' // ⬅️ GANTI SESUAI KOLOM KAMU (full_name / nama / dll)
                    )

                    ->searchable()
                    ->preload()
                    ->required(),

                // =========================
                // SERVICE
                // =========================
                Select::make('service_id')
                    ->label('Layanan')
                    ->relationship('service', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),

                // =========================
                // INFORMASI TAMBAHAN
                // =========================
                Textarea::make('additional_info')
                    ->label('Informasi Tambahan')
                    ->columnSpanFull(),

                // =========================
                // LAMPIRAN
                // =========================
                FileUpload::make('attachments')
                    ->label('Lampiran')
                    ->directory('service-requests/attachments')
                    ->multiple()
                    ->downloadable()
                    ->openable(),

                // =========================
                // STATUS
                // =========================
                Select::make('status')
                    ->label('Status')
                    ->options([
                        'pending' => 'Pending',
                        'processing' => 'Processing',
                        'completed' => 'Completed',
                        'rejected' => 'Rejected',
                    ])
                    ->default('pending')
                    ->required(),

                // =========================
                // CATATAN
                // =========================
                Textarea::make('notes')
                    ->label('Catatan')
                    ->columnSpanFull(),

                // =========================
                // TANGGAL SELESAI
                // =========================
                DatePicker::make('completed_date')
                    ->label('Tanggal Selesai'),

                // =========================
                // HASIL FILE
                // =========================
                FileUpload::make('result_file')
                    ->label('File Hasil')
                    ->directory('service-requests/results')
                    ->downloadable()
                    ->openable(),

            ]);
    }
}
