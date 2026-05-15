<?php

namespace App\Filament\Resources\Documents\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;

use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;

use Filament\Tables\Table;

class DocumentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                // JUDUL DOKUMEN
                TextColumn::make('title')
                    ->label('Judul')
                    ->searchable()
                    ->sortable()
                    ->limit(40),

                // KATEGORI
                BadgeColumn::make('category')
                    ->label('Kategori')
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'perdes' => 'Peraturan Desa',
                        'peraturan' => 'Peraturan',
                        'laporan' => 'Laporan',
                        'profil' => 'Profil Desa',
                        'surat' => 'Surat Keputusan',
                        default => 'Umum',
                    })
                    ->colors([
                        'danger' => 'perdes',
                        'warning' => 'peraturan',
                        'info' => 'laporan',
                        'success' => 'profil',
                        'primary' => 'surat',
                        'gray' => 'umum',
                    ])
                    ->sortable(),

                // NAMA FILE
                TextColumn::make('file_extension')
                    ->label('Tipe File')
                    ->badge()
                    ->color('success'),

                // TANGGAL DOKUMEN
                TextColumn::make('document_date')
                    ->label('Tanggal')
                    ->date('d M Y')
                    ->sortable(),

                // PENGUPLOAD
                TextColumn::make('uploader.name')
                    ->label('Diupload Oleh')
                    ->searchable()
                    ->sortable(),

                // JUMLAH DOWNLOAD
                TextColumn::make('download_count')
                    ->label('Download')
                    ->badge()
                    ->color('info')
                    ->sortable(),

                // TANGGAL DIBUAT
                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                // TANGGAL UPDATE
                TextColumn::make('updated_at')
                    ->label('Diupdate')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])

            ->filters([

                // FILTER KATEGORI
                SelectFilter::make('category')
                    ->label('Kategori')
                    ->options([
                        'perdes' => 'Peraturan Desa',
                        'peraturan' => 'Peraturan',
                        'laporan' => 'Laporan',
                        'profil' => 'Profil Desa',
                        'surat' => 'Surat Keputusan',
                        'umum' => 'Umum',
                    ]),

                // FILTER TRASH
                TrashedFilter::make(),
            ])

            ->recordActions([

                EditAction::make(),

            ])

            ->toolbarActions([

                BulkActionGroup::make([

                    DeleteBulkAction::make(),

                    ForceDeleteBulkAction::make(),

                    RestoreBulkAction::make(),

                ]),

            ]);
    }
}
