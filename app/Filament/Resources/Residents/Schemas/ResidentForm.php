<?php

namespace App\Filament\Resources\Residents\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ResidentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nik')
                    ->required(),
                TextInput::make('nkk')
                    ->required(),
                TextInput::make('full_name')
                    ->required(),
                TextInput::make('place_of_birth')
                    ->required(),
                DatePicker::make('date_of_birth')
                    ->required(),
                Select::make('gender')
                    ->options(['L' => 'L', 'P' => 'P'])
                    ->required(),
                TextInput::make('blood_type'),
                TextInput::make('address')
                    ->required(),
                TextInput::make('rt_rw'),
                TextInput::make('hamlet'),
                Select::make('marital_status')
                    ->options([
            'Belum Kawin' => 'Belum kawin',
            'Kawin' => 'Kawin',
            'Cerai Hidup' => 'Cerai hidup',
            'Cerai Mati' => 'Cerai mati',
        ])
                    ->required(),
                TextInput::make('occupation'),
                TextInput::make('education'),
                TextInput::make('citizenship')
                    ->required()
                    ->default('WNI'),
                TextInput::make('phone')
                    ->tel(),
                Select::make('family_status')
                    ->options([
            'Kepala Keluarga' => 'Kepala keluarga',
            'Istri' => 'Istri',
            'Anak' => 'Anak',
            'Lainnya' => 'Lainnya',
        ])
                    ->required(),
                Toggle::make('is_active')
                    ->required(),
            ]);
    }
}
