<?php

namespace App\Filament\Resources\VillageBudgets\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class VillageBudgetForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('year')
                    ->required(),
                Select::make('type')
                    ->options(['income' => 'Income', 'expenditure' => 'Expenditure'])
                    ->required(),
                TextInput::make('category')
                    ->required(),
                TextInput::make('description')
                    ->required(),
                TextInput::make('amount')
                    ->required()
                    ->numeric(),
                TextInput::make('realization')
                    ->required()
                    ->numeric()
                    ->default(0.0),
                TextInput::make('source'),
                DatePicker::make('date'),
                TextInput::make('document_file'),
            ]);
    }
}
