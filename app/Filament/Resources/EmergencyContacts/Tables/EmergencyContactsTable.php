<?php

namespace App\Filament\Resources\EmergencyContacts\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class EmergencyContactsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('order_number')

            ->columns([

                TextColumn::make('institution')
                    ->label('Instansi')
                    ->searchable()
                    ->sortable()
                    ->weight('medium'),

                TextColumn::make('phone')
                    ->label('No. Telepon')
                    ->searchable()
                    ->copyable()
                    ->icon('heroicon-m-phone')
                    ->color('primary'),

                TextColumn::make('address')
                    ->label('Alamat')
                    ->limit(40)
                    ->tooltip(fn($record) => $record->address)
                    ->searchable(),

                TextColumn::make('type_label')
                    ->label('Kategori')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'Kepolisian' => 'info',
                        'TNI' => 'gray',
                        'Kesehatan' => 'success',
                        'Pemadam Kebakaran' => 'danger',
                        'Bencana Alam' => 'warning',
                        default => 'secondary',
                    }),

                TextColumn::make('order_number')
                    ->label('Urutan')
                    ->numeric()
                    ->sortable()
                    ->alignCenter(),

                IconColumn::make('is_active')
                    ->label('Status')
                    ->boolean()
                    ->trueIcon('heroicon-m-check-circle')
                    ->falseIcon('heroicon-m-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger'),

                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at')
                    ->label('Diupdate')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

            ])

            ->filters([
                //
            ])

            ->recordActions([
                EditAction::make()
                    ->label('Edit'),
            ])

            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])

            ->emptyStateHeading('Belum ada kontak darurat')
            ->emptyStateDescription('Silakan tambahkan kontak darurat terlebih dahulu.');
    }
}
