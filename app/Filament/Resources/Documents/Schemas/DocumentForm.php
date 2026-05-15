<?php

namespace App\Filament\Resources\Documents\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;

class DocumentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                TextInput::make('title')
                    ->label('Judul Dokumen')
                    ->required()
                    ->maxLength(255),

                FileUpload::make('file_path')
                    ->label('File Dokumen')
                    ->directory('documents')
                    ->disk('public')
                    ->downloadable()
                    ->openable()
                    ->previewable(false)
                    ->required(),

                Select::make('category')
                    ->label('Kategori')
                    ->options([
                        'perdes' => 'Peraturan Desa',
                        'peraturan' => 'Peraturan',
                        'laporan' => 'Laporan',
                        'profil' => 'Profil Desa',
                        'surat' => 'Surat',
                        'umum' => 'Umum',
                    ])
                    ->searchable()
                    ->required(),

                Textarea::make('description')
                    ->label('Deskripsi')
                    ->rows(4)
                    ->columnSpanFull(),

                DatePicker::make('document_date')
                    ->label('Tanggal Dokumen')
                    ->required(),

                TextInput::make('uploaded_by')
                    ->default(Auth::id())
                    ->disabled()
                    ->dehydrated()
                    ->numeric(),

                TextInput::make('download_count')
                    ->default(0)
                    ->disabled()
                    ->dehydrated()
                    ->numeric(),
            ]);
    }
}
