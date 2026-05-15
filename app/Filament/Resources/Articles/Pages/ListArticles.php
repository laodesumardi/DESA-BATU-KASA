<?php

namespace App\Filament\Resources\Articles\Pages;

use App\Filament\Resources\Articles\ArticleResource;

use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListArticles extends ListRecords
{
    protected static string $resource = ArticleResource::class;

    /*
    |--------------------------------------------------------------------------
    | PAGE TITLE
    |--------------------------------------------------------------------------
    */

    protected ?string $heading = 'Daftar Artikel';

    protected ?string $subheading = 'Kelola berita, pengumuman, dan informasi desa';

    /*
    |--------------------------------------------------------------------------
    | HEADER ACTIONS
    |--------------------------------------------------------------------------
    */

    protected function getHeaderActions(): array
    {
        return [

            CreateAction::make()
                ->label('Tambah Artikel')
                ->icon('heroicon-o-plus'),

        ];
    }
}
