<?php

namespace App\Filament\Resources\EmergencyContacts\Schemas;

use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid as ComponentsGrid;
use Filament\Schemas\Schema;

class EmergencyContactForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                ComponentsGrid::make(2)
                    ->schema([

                        TextInput::make('institution')
                            ->label('Nama Instansi')
                            ->placeholder('Contoh: Polsek Waesama')
                            ->required()
                            ->maxLength(255),

                        Select::make('type')
                            ->label('Kategori')
                            ->options([
                                'police' => 'Kepolisian',
                                'military' => 'TNI',
                                'health' => 'Kesehatan',
                                'fire' => 'Pemadam Kebakaran',
                                'disaster' => 'Bencana Alam',
                            ])
                            ->searchable()
                            ->required(),

                        TextInput::make('phone')
                            ->label('Nomor Telepon')
                            ->tel()
                            ->placeholder('08xxxxxxxxxx')
                            ->required()
                            ->prefixIcon('heroicon-m-phone')
                            ->maxLength(20),

                        TextInput::make('order_number')
                            ->label('Urutan Tampil')
                            ->numeric()
                            ->default(0)
                            ->required()
                            ->minValue(0)
                            ->helperText('Semakin kecil angka, semakin atas tampilnya.'),

                    ]),

                TextInput::make('address')
                    ->label('Alamat')
                    ->placeholder('Masukkan alamat instansi')
                    ->columnSpanFull(),

                Toggle::make('is_active')
                    ->label('Status Aktif')
                    ->helperText('Aktifkan agar tampil di website.')
                    ->default(true)
                    ->inline(false),

            ]);
    }
}
