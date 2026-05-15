<?php

namespace App\Filament\Resources\VillageAssets\Pages;

use App\Filament\Resources\VillageAssets\VillageAssetResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListVillageAssets extends ListRecords
{
    protected static string $resource = VillageAssetResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
