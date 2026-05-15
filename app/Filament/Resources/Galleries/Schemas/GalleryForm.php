<?php

namespace App\Filament\Resources\Galleries\Schemas;

use App\Models\Article;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;

use Filament\Schemas\Schema;

class GalleryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                /*
                |--------------------------------------------------------------------------
                | JUDUL GALERI
                |--------------------------------------------------------------------------
                */
                TextInput::make('title')
                    ->label('Judul Galeri')
                    ->placeholder('Masukkan judul galeri')
                    ->required()
                    ->maxLength(255)
                    ->columnSpanFull(),

                /*
                |--------------------------------------------------------------------------
                | JENIS FILE
                |--------------------------------------------------------------------------
                */
                Select::make('type')
                    ->label('Jenis File')
                    ->options([
                        'image' => 'Gambar',
                        'video' => 'Video',
                    ])
                    ->required()
                    ->native(false)
                    ->default('image')
                    ->live(),

                /*
                |--------------------------------------------------------------------------
                | UPLOAD FILE
                |--------------------------------------------------------------------------
                */
                FileUpload::make('file_path')
                    ->label('Upload File')
                    ->directory('galleries')
                    ->disk('public')
                    ->required()
                    ->preserveFilenames()
                    ->downloadable()
                    ->openable()
                    ->previewable()
                    ->acceptedFileTypes([
                        'image/jpeg',
                        'image/png',
                        'image/webp',
                        'image/jpg',
                        'video/mp4',
                        'video/mov',
                    ])
                    ->helperText('Upload gambar atau video sesuai jenis file.')
                    ->columnSpanFull(),

                /*
                |--------------------------------------------------------------------------
                | DESKRIPSI
                |--------------------------------------------------------------------------
                */
                Textarea::make('description')
                    ->label('Deskripsi')
                    ->placeholder('Masukkan deskripsi galeri...')
                    ->rows(4)
                    ->columnSpanFull(),

                /*
                |--------------------------------------------------------------------------
                | ARTIKEL TERKAIT
                |--------------------------------------------------------------------------
                */
                Select::make('article_id')
                    ->label('Artikel Terkait')
                    ->relationship('article', 'title')
                    ->searchable()
                    ->preload()
                    ->placeholder('Pilih artikel')
                    ->native(false),

            ])

            ->columns(2);
    }
}
