<?php

namespace App\Filament\Resources\Products\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;

use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\IconColumn;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                // =========================
                // FOTO PRODUK (FIX IMAGE)
                // =========================
                ImageColumn::make('image')
                    ->label('Foto')
                    ->disk('public') // ⭐ PENTING (BIAR NYAMBUNG STORAGE)
                    ->circular()
                    ->size(60)
                    ->defaultImageUrl(asset('images/no-image.png')),

                // =========================
                // NAMA PRODUK
                // =========================
                TextColumn::make('name')
                    ->label('Nama Produk')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->limit(30),

                // =========================
                // KATEGORI
                // =========================
                TextColumn::make('category')
                    ->label('Kategori')
                    ->badge()
                    ->colors([
                        'primary',
                        'success' => fn($state) => $state === 'makanan',
                        'warning' => fn($state) => $state === 'minuman',
                    ])
                    ->searchable()
                    ->sortable(),

                // =========================
                // HARGA
                // =========================
                TextColumn::make('price')
                    ->label('Harga')
                    ->money('IDR', locale: 'id')
                    ->sortable()
                    ->weight('bold')
                    ->color('success'),

                // =========================
                // STOCK
                // =========================
                TextColumn::make('stock')
                    ->label('Stok')
                    ->numeric()
                    ->sortable()
                    ->badge()
                    ->colors([
                        'danger' => fn($state) => $state <= 0,
                        'warning' => fn($state) => $state > 0 && $state <= 5,
                        'success' => fn($state) => $state > 5,
                    ]),

                // =========================
                // STATUS
                // =========================
                IconColumn::make('is_available')
                    ->label('Tersedia')
                    ->boolean(),

                // =========================
                // UMKM (FIX RELASI AMAN)
                // =========================
                TextColumn::make('umkm.business_name')
                    ->label('UMKM')
                    ->searchable()
                    ->sortable()
                    ->placeholder('-'),

                // =========================
                // CREATED
                // =========================
                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                // =========================
                // UPDATED
                // =========================
                TextColumn::make('updated_at')
                    ->label('Diupdate')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

            ])

            ->recordActions([
                EditAction::make()->label('Edit'),
            ])

            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])

            ->defaultSort('created_at', 'desc');
    }
}
