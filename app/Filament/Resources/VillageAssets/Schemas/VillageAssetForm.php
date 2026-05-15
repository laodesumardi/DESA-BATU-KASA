<?php

namespace App\Filament\Resources\VillageAssets\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class VillageAssetForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('type')
                    ->required(),
                Textarea::make('description')
                    ->columnSpanFull(),
                TextInput::make('value')
                    ->required()
                    ->numeric(),
                TextInput::make('location'),
                TextInput::make('status')
                    ->required()
                    ->default('Aktif'),
                TextInput::make('ownership_proof'),
                DatePicker::make('acquisition_date')
                    ->required(),
                TextInput::make('photo'),
            ]);
    }
}
