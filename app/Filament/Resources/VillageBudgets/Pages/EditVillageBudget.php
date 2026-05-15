<?php

namespace App\Filament\Resources\VillageBudgets\Pages;

use App\Filament\Resources\VillageBudgets\VillageBudgetResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditVillageBudget extends EditRecord
{
    protected static string $resource = VillageBudgetResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
