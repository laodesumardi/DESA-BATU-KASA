<?php

namespace App\Filament\Resources\GovernmentStructures\Schemas;

use App\Models\GovernmentStructure;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;

use Filament\Schemas\Schema;

class GovernmentStructureForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                /*
                |--------------------------------------------------------------------------
                | NAMA PEGAWAI
                |--------------------------------------------------------------------------
                */
                TextInput::make('name')
                    ->label('Nama Lengkap')
                    ->placeholder('Masukkan nama lengkap')
                    ->required()
                    ->maxLength(255),

                /*
                |--------------------------------------------------------------------------
                | JABATAN
                |--------------------------------------------------------------------------
                */
                TextInput::make('position')
                    ->label('Jabatan')
                    ->placeholder('Contoh: Kepala Desa')
                    ->required()
                    ->maxLength(255),

                /*
                |--------------------------------------------------------------------------
                | NIP
                |--------------------------------------------------------------------------
                */
                TextInput::make('nip')
                    ->label('NIP')
                    ->placeholder('Masukkan NIP')
                    ->maxLength(50),

                /*
                |--------------------------------------------------------------------------
                | URUTAN STRUKTUR
                |--------------------------------------------------------------------------
                */
                TextInput::make('order_number')
                    ->label('Urutan')
                    ->numeric()
                    ->required()
                    ->default(0)
                    ->minValue(0),

                /*
                |--------------------------------------------------------------------------
                | FOTO
                |--------------------------------------------------------------------------
                */
                FileUpload::make('photo')
                    ->label('Foto Pegawai')
                    ->image()
                    ->directory('government-structures')
                    ->disk('public')
                    ->imageEditor()
                    ->previewable()
                    ->downloadable()
                    ->openable()
                    ->helperText('Upload foto pegawai.')
                    ->columnSpanFull(),

                /*
                |--------------------------------------------------------------------------
                | TUGAS & FUNGSI
                |--------------------------------------------------------------------------
                */
                Textarea::make('duties')
                    ->label('Tugas dan Fungsi')
                    ->placeholder('Masukkan tugas dan fungsi...')
                    ->rows(5)
                    ->columnSpanFull(),

                /*
                |--------------------------------------------------------------------------
                | TIPE STRUKTUR
                |--------------------------------------------------------------------------
                */
                Select::make('type')
                    ->label('Kategori Struktur')
                    ->options([
                        'desa' => 'Pemerintah Desa',
                        'bpd' => 'BPD',
                        'lembaga' => 'Lembaga Desa',
                        'rt_rw' => 'RT / RW',
                    ])
                    ->required()
                    ->native(false)
                    ->searchable(),

                /*
                |--------------------------------------------------------------------------
                | ATASAN / PARENT
                |--------------------------------------------------------------------------
                */
                Select::make('parent_id')
                    ->label('Atasan Langsung')
                    ->relationship('parent', 'name')
                    ->searchable()
                    ->preload()
                    ->placeholder('Pilih atasan')
                    ->native(false),

                /*
                |--------------------------------------------------------------------------
                | STATUS AKTIF
                |--------------------------------------------------------------------------
                */
                Toggle::make('is_active')
                    ->label('Status Aktif')
                    ->default(true)
                    ->required(),

            ])

            ->columns(2);
    }
}
