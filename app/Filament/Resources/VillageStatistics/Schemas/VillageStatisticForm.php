<?php

namespace App\Filament\Resources\VillageStatistics\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class VillageStatisticForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('category')
                    ->required(),
                TextInput::make('subcategory')
                    ->required(),
                TextInput::make('count')
                    ->required()
                    ->numeric(),
                TextInput::make('year')
                    ->required(),
            ]);
    }
}
