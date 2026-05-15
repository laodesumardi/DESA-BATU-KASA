<?php

namespace App\Filament\Resources\Services\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ServicesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                // =========================
                // NAMA LAYANAN
                // =========================
                TextColumn::make('name')
                    ->label('Nama Layanan')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                // =========================
                // BIAYA
                // =========================
                TextColumn::make('fee')
                    ->label('Biaya')
                    ->money('IDR', locale: 'id')
                    ->sortable()
                    ->color('success'),

                // =========================
                // PROSES HARI
                // =========================
                TextColumn::make('processing_days')
                    ->label('Estimasi (Hari)')
                    ->suffix(' hari')
                    ->sortable()
                    ->badge()
                    ->color('info'),

                // =========================
                // STATUS AKTIF
                // =========================
                IconColumn::make('is_active')
                    ->label('Status')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger'),

                // =========================
                // CREATED AT
                // =========================
                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                // =========================
                // UPDATED AT
                // =========================
                TextColumn::make('updated_at')
                    ->label('Diupdate')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

            ])

            // =========================
            // FILTERS (BISA DIKEMBANGKAN)
            // =========================
            ->filters([
                //
            ])

            // =========================
            // ACTIONS
            // =========================
            ->recordActions([
                EditAction::make()
                    ->label('Edit'),
            ])

            // =========================
            // BULK ACTION
            // =========================
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])

            // =========================
            // DEFAULT SORT
            // =========================
            ->defaultSort('created_at', 'desc');
    }
}
