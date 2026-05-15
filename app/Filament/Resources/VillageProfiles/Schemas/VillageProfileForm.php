<?php

namespace App\Filament\Resources\VillageProfiles\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Schema;

class VillageProfileForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            // =====================
            // HERO SECTION (BARU)
            // =====================
            FileUpload::make('hero_image')
                ->label('Hero Image')
                ->image()
                ->directory('village-hero')
                ->disk('public')
                ->imageEditor()
                ->maxSize(4096),

            TextInput::make('hero_title')
                ->label('Judul Hero')
                ->maxLength(255),

            TextInput::make('hero_subtitle')
                ->label('Subjudul Hero')
                ->maxLength(255),

            // =====================
            // INFORMASI DESA
            // =====================
            TextInput::make('village_name')->required(),
            TextInput::make('district')->required(),
            TextInput::make('regency')->required(),
            TextInput::make('province')->required(),

            TextInput::make('postal_code')->numeric()->required(),

            Textarea::make('address')->columnSpanFull(),

            // =====================
            // KONTAK
            // =====================
            TextInput::make('phone')->tel(),
            TextInput::make('email')->email(),
            TextInput::make('website')->url(),

            // =====================
            // LOGO
            // =====================
            FileUpload::make('logo')
                ->image()
                ->directory('village-logos')
                ->disk('public')
                ->imageEditor(),

            // =====================
            // PROFIL
            // =====================
            Textarea::make('history')->columnSpanFull(),
            Textarea::make('vision')->columnSpanFull(),
            Textarea::make('mission')->columnSpanFull(),

            TextInput::make('village_head'),
        ]);
    }
}
