<?php

namespace App\Filament\Resources\VillageBudgets\Pages;

use App\Filament\Resources\VillageBudgets\VillageBudgetResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListVillageBudgets extends ListRecords
{
    protected static string $resource = VillageBudgetResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
