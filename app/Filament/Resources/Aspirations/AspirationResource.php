<?php

namespace App\Filament\Resources\Aspirations;

use App\Filament\Resources\Aspirations\Pages\CreateAspiration;
use App\Filament\Resources\Aspirations\Pages\EditAspiration;
use App\Filament\Resources\Aspirations\Pages\ListAspirations;
use App\Filament\Resources\Aspirations\Schemas\AspirationForm;
use App\Filament\Resources\Aspirations\Tables\AspirationsTable;
use App\Models\Aspiration;

use BackedEnum;

use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

use Filament\Support\Icons\Heroicon;

class AspirationResource extends Resource
{
    protected static ?string $model = Aspiration::class;

    protected static string|BackedEnum|null $navigationIcon =
    Heroicon::OutlinedChatBubbleLeftRight;

    protected static ?string $navigationLabel = 'Aspirasi';

    protected static ?string $modelLabel = 'Aspirasi';

    protected static ?string $pluralModelLabel = 'Daftar Aspirasi';


    protected static ?int $navigationSort = 3;

    /**
     * Form Filament
     */
    public static function form(Schema $schema): Schema
    {
        return AspirationForm::configure($schema);
    }

    /**
     * Table Filament
     */
    public static function table(Table $table): Table
    {
        return AspirationsTable::configure($table);
    }

    /**
     * Relations
     */
    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    /**
     * Pages
     */
    public static function getPages(): array
    {
        return [
            'index' => ListAspirations::route('/'),
            'create' => CreateAspiration::route('/create'),
            'edit' => EditAspiration::route('/{record}/edit'),
        ];
    }

    /**
     * Agar data dari frontend bisa masuk tanpa login admin
     */
    public static function canCreate(): bool
    {
        return true;
    }
}
