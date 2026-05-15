<?php

namespace App\Filament\Resources\GovernmentStructures;

use App\Filament\Resources\GovernmentStructures\Pages\CreateGovernmentStructure;
use App\Filament\Resources\GovernmentStructures\Pages\EditGovernmentStructure;
use App\Filament\Resources\GovernmentStructures\Pages\ListGovernmentStructures;
use App\Filament\Resources\GovernmentStructures\Schemas\GovernmentStructureForm;
use App\Filament\Resources\GovernmentStructures\Tables\GovernmentStructuresTable;
use App\Models\GovernmentStructure;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class GovernmentStructureResource extends Resource
{
    protected static ?string $model = GovernmentStructure::class;

    // ICON YANG LEBIH SESUAI
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    // LABEL MENU
    protected static ?string $navigationLabel = 'Struktur Pemerintahan';

    // URUTAN MENU
    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return GovernmentStructureForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return GovernmentStructuresTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListGovernmentStructures::route('/'),
            'create' => CreateGovernmentStructure::route('/create'),
            'edit' => EditGovernmentStructure::route('/{record}/edit'),
        ];
    }
}
