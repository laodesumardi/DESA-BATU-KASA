<?php

namespace App\Filament\Resources\Aspirations\Tables;

use Filament\Tables\Table;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;

use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;

class AspirationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                /*
                |--------------------------------------------------------------------------
                | NAMA PENGIRIM
                |--------------------------------------------------------------------------
                */

                TextColumn::make('submitter_name')
                    ->label('Pengirim')
                    ->searchable()
                    ->sortable(),

                /*
                |--------------------------------------------------------------------------
                | PHONE
                |--------------------------------------------------------------------------
                */

                TextColumn::make('phone')
                    ->label('No HP')
                    ->searchable(),

                /*
                |--------------------------------------------------------------------------
                | CATEGORY
                |--------------------------------------------------------------------------
                */

                TextColumn::make('category')
                    ->label('Kategori')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'kritik' => 'danger',
                        'saran' => 'info',
                        'pengaduan' => 'warning',
                        default => 'gray',
                    }),

                /*
                |--------------------------------------------------------------------------
                | STATUS
                |--------------------------------------------------------------------------
                */

                TextColumn::make('status')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'pending' => 'warning',
                        'diproses' => 'info',
                        'selesai' => 'success',
                        'ditolak' => 'danger',
                        default => 'gray',
                    })
                    ->sortable(),

                /*
                |--------------------------------------------------------------------------
                | RESPONDED BY
                |--------------------------------------------------------------------------
                */

                TextColumn::make('respondedBy.name')
                    ->label('Ditanggapi Oleh')
                    ->placeholder('-')
                    ->searchable(),

                /*
                |--------------------------------------------------------------------------
                | RESPONSE DATE
                |--------------------------------------------------------------------------
                */

                TextColumn::make('response_date')
                    ->label('Tanggal Respon')
                    ->dateTime('d M Y H:i')
                    ->placeholder('-')
                    ->sortable(),

                /*
                |--------------------------------------------------------------------------
                | CREATED AT
                |--------------------------------------------------------------------------
                */

                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y H:i')
                    ->sortable(),

            ])

            /*
            |--------------------------------------------------------------------------
            | FILTERS
            |--------------------------------------------------------------------------
            */

            ->filters([
                //
            ])

            /*
            |--------------------------------------------------------------------------
            | RECORD ACTIONS
            |--------------------------------------------------------------------------
            */

            ->recordActions([

                EditAction::make(),

                DeleteAction::make(),

            ])

            /*
            |--------------------------------------------------------------------------
            | BULK ACTIONS
            |--------------------------------------------------------------------------
            */

            ->toolbarActions([

                BulkActionGroup::make([

                    DeleteBulkAction::make(),

                ]),

            ]);
    }
}
