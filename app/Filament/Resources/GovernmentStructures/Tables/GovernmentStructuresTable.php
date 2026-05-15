<?php

namespace App\Filament\Resources\GovernmentStructures\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;

use Filament\Tables\Table;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;

class GovernmentStructuresTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                /*
                |--------------------------------------------------------------------------
                | FOTO PEGAWAI
                |--------------------------------------------------------------------------
                */
                ImageColumn::make('photo')
                    ->label('Foto')
                    ->disk('public')
                    ->circular()
                    ->size(60)
                    ->defaultImageUrl(asset('images/default-user.png')),

                /*
                |--------------------------------------------------------------------------
                | NAMA
                |--------------------------------------------------------------------------
                */
                TextColumn::make('name')
                    ->label('Nama')
                    ->searchable()
                    ->sortable()
                    ->weight('semibold'),

                /*
                |--------------------------------------------------------------------------
                | JABATAN
                |--------------------------------------------------------------------------
                */
                TextColumn::make('position')
                    ->label('Jabatan')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('primary'),

                /*
                |--------------------------------------------------------------------------
                | NIP
                |--------------------------------------------------------------------------
                */
                TextColumn::make('nip')
                    ->label('NIP')
                    ->searchable()
                    ->placeholder('-')
                    ->copyable(),

                /*
                |--------------------------------------------------------------------------
                | TIPE STRUKTUR
                |--------------------------------------------------------------------------
                */
                TextColumn::make('type')
                    ->label('Kategori')
                    ->badge()
                    ->colors([
                        'primary' => 'leader',
                        'success' => 'staff',
                        'warning' => 'section',
                    ])
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'leader' => 'Pimpinan',
                        'staff' => 'Staff',
                        'section' => 'Seksi',
                        default => ucfirst($state),
                    }),

                /*
                |--------------------------------------------------------------------------
                | ATASAN / PARENT
                |--------------------------------------------------------------------------
                */
                TextColumn::make('parent.name')
                    ->label('Atasan')
                    ->placeholder('-')
                    ->searchable()
                    ->sortable(),

                /*
                |--------------------------------------------------------------------------
                | URUTAN
                |--------------------------------------------------------------------------
                */
                TextColumn::make('order_number')
                    ->label('Urutan')
                    ->numeric()
                    ->sortable()
                    ->alignCenter(),

                /*
                |--------------------------------------------------------------------------
                | STATUS AKTIF
                |--------------------------------------------------------------------------
                */
                IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),

                /*
                |--------------------------------------------------------------------------
                | CREATED
                |--------------------------------------------------------------------------
                */
                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->since(),

                /*
                |--------------------------------------------------------------------------
                | UPDATED
                |--------------------------------------------------------------------------
                */
                TextColumn::make('updated_at')
                    ->label('Diperbarui')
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
                    DeleteBulkAction::make()
                        ->label('Hapus Dipilih'),
                ]),
            ])

            ->defaultSort('order_number')

            ->striped();
    }
}
