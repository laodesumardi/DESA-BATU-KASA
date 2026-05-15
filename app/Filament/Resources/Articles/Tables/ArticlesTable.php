<?php

namespace App\Filament\Resources\Articles\Tables;

use Filament\Tables\Table;

use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;

use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;

class ArticlesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                /*
                |--------------------------------------------------------------------------
                | THUMBNAIL
                |--------------------------------------------------------------------------
                */

                ImageColumn::make('thumbnail')
                    ->label('Thumbnail')
                    ->disk('public')
                    ->square(),

                /*
                |--------------------------------------------------------------------------
                | TITLE
                |--------------------------------------------------------------------------
                */

                TextColumn::make('title')
                    ->label('Judul')
                    ->searchable()
                    ->sortable()
                    ->limit(40),

                /*
                |--------------------------------------------------------------------------
                | TYPE
                |--------------------------------------------------------------------------
                */

                TextColumn::make('type_label')
                    ->label('Jenis')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'Berita' => 'success',
                        'Pengumuman' => 'warning',
                        'Informasi' => 'info',
                        default => 'gray',
                    }),

                /*
                |--------------------------------------------------------------------------
                | AUTHOR
                |--------------------------------------------------------------------------
                */

                TextColumn::make('author.name')
                    ->label('Penulis')
                    ->searchable(),

                /*
                |--------------------------------------------------------------------------
                | VIEWS
                |--------------------------------------------------------------------------
                */

                TextColumn::make('views')
                    ->label('Views')
                    ->sortable(),

                /*
                |--------------------------------------------------------------------------
                | STATUS
                |--------------------------------------------------------------------------
                */

                IconColumn::make('is_published')
                    ->label('Publish')
                    ->boolean(),

                /*
                |--------------------------------------------------------------------------
                | PUBLISH DATE
                |--------------------------------------------------------------------------
                */

                TextColumn::make('publish_date')
                    ->label('Tanggal Publish')
                    ->dateTime('d M Y H:i')
                    ->sortable(),

                /*
                |--------------------------------------------------------------------------
                | CREATED
                |--------------------------------------------------------------------------
                */

                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y')
                    ->sortable(),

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

                DeleteBulkAction::make(),

            ]);
    }
}
