<?php

namespace App\Filament\Resources\Articles\Schemas;

use Filament\Schemas\Schema;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DateTimePicker;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ArticleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                /*
                |--------------------------------------------------------------------------
                | AUTHOR
                |--------------------------------------------------------------------------
                */

                Hidden::make('author_id')
                    ->default(fn() => Auth::id()),

                /*
                |--------------------------------------------------------------------------
                | TITLE
                |--------------------------------------------------------------------------
                */

                TextInput::make('title')
                    ->label('Judul Artikel')
                    ->required()
                    ->maxLength(255)
                    ->live(onBlur: true)
                    ->afterStateUpdated(
                        fn($state, callable $set) =>
                        $set('slug', Str::slug($state))
                    ),

                /*
                |--------------------------------------------------------------------------
                | SLUG
                |--------------------------------------------------------------------------
                */

                TextInput::make('slug')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->disabled()
                    ->dehydrated(),

                /*
                |--------------------------------------------------------------------------
                | TYPE
                |--------------------------------------------------------------------------
                */

                Select::make('type')
                    ->label('Jenis Artikel')
                    ->options([
                        'news' => 'Berita',
                        'announcement' => 'Pengumuman',
                        'information' => 'Informasi',
                    ])
                    ->required()
                    ->default('news'),

                /*
                |--------------------------------------------------------------------------
                | THUMBNAIL
                |--------------------------------------------------------------------------
                */

                FileUpload::make('thumbnail')
                    ->label('Thumbnail')
                    ->image()
                    ->directory('articles')
                    ->disk('public')
                    ->imageEditor()
                    ->nullable(),

                /*
                |--------------------------------------------------------------------------
                | CONTENT
                |--------------------------------------------------------------------------
                */

                RichEditor::make('content')
                    ->label('Isi Artikel')
                    ->required()
                    ->columnSpanFull(),

                /*
                |--------------------------------------------------------------------------
                | PUBLISH DATE
                |--------------------------------------------------------------------------
                */

                DateTimePicker::make('publish_date')
                    ->label('Tanggal Publish')
                    ->default(now())
                    ->required(),

                /*
                |--------------------------------------------------------------------------
                | STATUS
                |--------------------------------------------------------------------------
                */

                Toggle::make('is_published')
                    ->label('Publish')
                    ->default(true),

            ]);
    }
}
