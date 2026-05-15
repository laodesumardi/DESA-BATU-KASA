<?php

namespace App\Filament\Resources\VillageAssets;

use App\Filament\Resources\VillageAssets\Pages\CreateVillageAsset;
use App\Filament\Resources\VillageAssets\Pages\EditVillageAsset;
use App\Filament\Resources\VillageAssets\Pages\ListVillageAssets;
use App\Filament\Resources\VillageAssets\Schemas\VillageAssetForm;
use App\Filament\Resources\VillageAssets\Tables\VillageAssetsTable;
use App\Models\VillageAsset;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class VillageAssetResource extends Resource
{
    protected static ?string $model = VillageAsset::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return VillageAssetForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return VillageAssetsTable::configure($table);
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
            'index' => ListVillageAssets::route('/'),
            'create' => CreateVillageAsset::route('/create'),
            'edit' => EditVillageAsset::route('/{record}/edit'),
        ];
    }
}
