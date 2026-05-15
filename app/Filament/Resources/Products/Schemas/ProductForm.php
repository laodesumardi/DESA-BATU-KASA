<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Select;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            // =========================
            // INFORMASI PRODUK
            // =========================
            TextInput::make('name')
                ->label('Nama Produk')
                ->required()
                ->maxLength(255)
                ->placeholder('Contoh: Keripik Pisang'),

            Textarea::make('description')
                ->label('Deskripsi')
                ->required()
                ->rows(4)
                ->columnSpanFull()
                ->placeholder('Jelaskan detail produk...'),

            // =========================
            // HARGA & KATEGORI
            // =========================
            TextInput::make('price')
                ->label('Harga')
                ->required()
                ->numeric()
                ->prefix('Rp')
                ->minValue(0)
                ->placeholder('50000'),

            TextInput::make('category')
                ->label('Kategori')
                ->required()
                ->maxLength(100)
                ->placeholder('Contoh: Makanan'),

            // =========================
            // GAMBAR PRODUK (FIX STORAGE)
            // =========================
            FileUpload::make('image')
                ->label('Foto Produk')
                ->image()
                ->directory('products')
                ->disk('public')
                ->visibility('public')
                ->imageEditor()
                ->imagePreviewHeight('200')
                ->maxSize(2048),

            // =========================
            // RELASI UMKM
            // =========================
            Select::make('umkm_id')
                ->label('UMKM')
                ->relationship('umkm', 'business_name')
                ->searchable()
                ->preload()
                ->required(),

            // =========================
            // STATUS PRODUK
            // =========================
            Toggle::make('is_available')
                ->label('Produk Tersedia')
                ->default(true),

            TextInput::make('stock')
                ->label('Stok')
                ->numeric()
                ->default(0)
                ->minValue(0)
                ->required(),
        ]);
    }
}
