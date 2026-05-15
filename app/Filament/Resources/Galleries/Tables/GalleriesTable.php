<?php

namespace App\Filament\Resources\Galleries\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;

use Filament\Tables\Table;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\IconColumn;

class GalleriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                // PREVIEW GAMBAR
                ImageColumn::make('file_path')
                    ->label('Preview')
                    ->disk('public')
                    ->square()
                    ->size(70),

                // JUDUL
                TextColumn::make('title')
                    ->label('Judul Galeri')
                    ->searchable()
                    ->sortable()
                    ->weight('semibold')
                    ->limit(35),

                // TYPE
                TextColumn::make('type')
                    ->label('Jenis')
                    ->badge()
                    ->colors([
                        'success' => 'image',
                        'danger' => 'video',
                    ])
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'image' => 'Gambar',
                        'video' => 'Video',
                        default => ucfirst($state),
                    }),

                // ARTIKEL TERKAIT
                TextColumn::make('article.title')
                    ->label('Artikel Terkait')
                    ->searchable()
                    ->sortable()
                    ->placeholder('Tidak ada')
                    ->limit(30),

                // STATUS FILE
                IconColumn::make('file_path')
                    ->label('File')
                    ->boolean(fn($state) => filled($state)),

                // TANGGAL DIBUAT
                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->since(),

                // UPDATE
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

            ->defaultSort('created_at', 'desc')

            ->striped();
    }
}
