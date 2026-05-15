<?php

namespace App\Filament\Resources\GovernmentStructures\Pages;

use App\Filament\Resources\GovernmentStructures\GovernmentStructureResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListGovernmentStructures extends ListRecords
{
    protected static string $resource = GovernmentStructureResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
