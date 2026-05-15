<?php

namespace App\Filament\Resources\ServiceRequests\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;

use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

class ServiceRequestsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                // =========================
                // NOMOR PERMOHONAN
                // =========================
                TextColumn::make('request_number')
                    ->label('No. Permohonan')
                    ->searchable()
                    ->copyable()
                    ->weight('bold'),

                // =========================
                // RESIDENT (FIX: bukan ID mentah)
                // =========================
                TextColumn::make('resident.name')
                    ->label('Warga')
                    ->searchable()
                    ->sortable()
                    ->placeholder('-'),

                // =========================
                // SERVICE (FIX: bukan ID mentah)
                // =========================
                TextColumn::make('service.name')
                    ->label('Layanan')
                    ->searchable()
                    ->sortable()
                    ->placeholder('-'),

                // =========================
                // STATUS
                // =========================
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->colors([
                        'warning' => 'pending',
                        'primary' => 'process',
                        'success' => 'completed',
                        'danger' => 'rejected',
                    ]),

                // =========================
                // TANGGAL SELESAI
                // =========================
                TextColumn::make('completed_date')
                    ->label('Selesai')
                    ->date()
                    ->sortable()
                    ->placeholder('-'),

                // =========================
                // FILE HASIL
                // =========================
                TextColumn::make('result_file')
                    ->label('Hasil')
                    ->formatStateUsing(fn($state) => $state ? '📄 File tersedia' : '-')
                    ->url(fn($record) => $record->result_file ? asset('storage/' . $record->result_file) : null)
                    ->openUrlInNewTab()
                    ->placeholder('-'),

                // =========================
                // CREATED
                // =========================
                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                // =========================
                // UPDATED
                // =========================
                TextColumn::make('updated_at')
                    ->label('Diupdate')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

            ])

            ->recordActions([
                EditAction::make(),
            ])

            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
