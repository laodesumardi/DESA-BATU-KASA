<?php

namespace App\Filament\Resources\VillageBudgets;

use App\Filament\Resources\VillageBudgets\Pages\CreateVillageBudget;
use App\Filament\Resources\VillageBudgets\Pages\EditVillageBudget;
use App\Filament\Resources\VillageBudgets\Pages\ListVillageBudgets;
use App\Filament\Resources\VillageBudgets\Schemas\VillageBudgetForm;
use App\Filament\Resources\VillageBudgets\Tables\VillageBudgetsTable;
use App\Models\VillageBudget;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class VillageBudgetResource extends Resource
{
    protected static ?string $model = VillageBudget::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return VillageBudgetForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return VillageBudgetsTable::configure($table);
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
            'index' => ListVillageBudgets::route('/'),
            'create' => CreateVillageBudget::route('/create'),
            'edit' => EditVillageBudget::route('/{record}/edit'),
        ];
    }
}
