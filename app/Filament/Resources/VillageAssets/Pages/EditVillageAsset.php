<?php

namespace App\Filament\Resources\VillageAssets\Pages;

use App\Filament\Resources\VillageAssets\VillageAssetResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditVillageAsset extends EditRecord
{
    protected static string $resource = VillageAssetResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
