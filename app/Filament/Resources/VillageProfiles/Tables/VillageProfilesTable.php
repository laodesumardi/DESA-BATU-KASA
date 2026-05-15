<?php

namespace App\Filament\Resources\VillageProfiles\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Table;

class VillageProfilesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                // NAMA DESA
                TextColumn::make('village_name')
                    ->label('Nama Desa')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                // KECAMATAN
                TextColumn::make('district')
                    ->label('Kecamatan')
                    ->searchable()
                    ->toggleable(),

                // KABUPATEN
                TextColumn::make('regency')
                    ->label('Kabupaten')
                    ->searchable()
                    ->toggleable(),

                // PROVINSI
                TextColumn::make('province')
                    ->label('Provinsi')
                    ->searchable()
                    ->toggleable(),

                // KODE POS
                TextColumn::make('postal_code')
                    ->label('Kode Pos')
                    ->searchable()
                    ->toggleable(),

                // TELEPON
                TextColumn::make('phone')
                    ->label('Telepon')
                    ->searchable(),

                // EMAIL (BIAR BISA KLIK)
                TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->copyable()
                    ->color('primary'),

                // WEBSITE (LINK)
                TextColumn::make('website')
                    ->label('Website')
                    ->url(fn($record) => $record->website)
                    ->openUrlInNewTab()
                    ->color('success')
                    ->toggleable(),

                // LOGO (FIX: dari text jadi image)
                ImageColumn::make('logo')
                    ->label('Logo')
                    ->circular()
                    ->size(50),

                // KEPALA DESA
                TextColumn::make('village_head')
                    ->label('Kepala Desa')
                    ->searchable()
                    ->weight('bold'),

                // CREATED AT
                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                // UPDATED AT
                TextColumn::make('updated_at')
                    ->label('Diperbarui')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

            ])
            ->filters([])
            ->recordActions([
                EditAction::make()->label('Edit'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
