<?php

namespace App\Filament\Resources\Tourisms\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class TourismForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                Textarea::make('description')
                    ->required()
                    ->columnSpanFull(),
                TextInput::make('location')
                    ->required(),
                TextInput::make('entrance_fee')
                    ->required()
                    ->numeric()
                    ->default(0.0),
                TextInput::make('operational_hours')
                    ->required(),
                TextInput::make('contact')
                    ->required(),
                TextInput::make('facilities'),
                TextInput::make('images'),
                TextInput::make('latitude')
                    ->numeric(),
                TextInput::make('longitude')
                    ->numeric(),
                Toggle::make('is_active')
                    ->required(),
            ]);
    }
}
