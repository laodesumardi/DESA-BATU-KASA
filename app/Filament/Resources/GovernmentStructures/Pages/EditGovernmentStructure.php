<?php

namespace App\Filament\Resources\GovernmentStructures\Pages;

use App\Filament\Resources\GovernmentStructures\GovernmentStructureResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditGovernmentStructure extends EditRecord
{
    protected static string $resource = GovernmentStructureResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
