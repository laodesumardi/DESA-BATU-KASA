<?php

namespace App\Filament\Resources\ServiceRequests;

use App\Filament\Resources\ServiceRequests\Pages\CreateServiceRequest;
use App\Filament\Resources\ServiceRequests\Pages\EditServiceRequest;
use App\Filament\Resources\ServiceRequests\Pages\ListServiceRequests;
use App\Filament\Resources\ServiceRequests\Schemas\ServiceRequestForm;
use App\Filament\Resources\ServiceRequests\Tables\ServiceRequestsTable;
use App\Models\ServiceRequest;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ServiceRequestResource extends Resource
{
    protected static ?string $model = ServiceRequest::class;

    // =========================
    // NAVIGATION (SIDEBAR)
    // =========================

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocument;

    protected static ?string $navigationLabel = 'Permohonan Layanan';

    protected static ?string $modelLabel = 'Permohonan';

    protected static ?string $pluralModelLabel = 'Permohonan Layanan';


    protected static ?int $navigationSort = 2;

    // =========================
    // FORM
    // =========================

    public static function form(Schema $schema): Schema
    {
        return ServiceRequestForm::configure($schema);
    }

    // =========================
    // TABLE
    // =========================

    public static function table(Table $table): Table
    {
        return ServiceRequestsTable::configure($table);
    }

    // =========================
    // RELATIONS
    // =========================

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    // =========================
    // PAGES
    // =========================

    public static function getPages(): array
    {
        return [
            'index' => ListServiceRequests::route('/'),
            'create' => CreateServiceRequest::route('/create'),
            'edit' => EditServiceRequest::route('/{record}/edit'),
        ];
    }
}
