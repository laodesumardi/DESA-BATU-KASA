<?php

namespace App\Filament\Resources\Events\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Grid as ComponentsGrid;
use Filament\Schemas\Schema;

class EventForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                ComponentsGrid::make(2)
                    ->schema([

                        TextInput::make('title')
                            ->label('Nama Kegiatan')
                            ->placeholder('Contoh: Musyawarah Desa')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),

                        TextInput::make('location')
                            ->label('Lokasi Kegiatan')
                            ->placeholder('Contoh: Balai Desa')
                            ->required()
                            ->prefixIcon('heroicon-m-map-pin'),

                        Select::make('status')
                            ->label('Status Kegiatan')
                            ->options([
                                'planning' => 'Perencanaan',
                                'upcoming' => 'Akan Datang',
                                'ongoing' => 'Sedang Berlangsung',
                                'completed' => 'Selesai',
                                'cancelled' => 'Dibatalkan',
                            ])
                            ->default('planning')
                            ->searchable()
                            ->required(),

                        DateTimePicker::make('start_date')
                            ->label('Tanggal Mulai')
                            ->seconds(false)
                            ->native(false)
                            ->required(),

                        DateTimePicker::make('end_date')
                            ->label('Tanggal Selesai')
                            ->seconds(false)
                            ->native(false)
                            ->required()
                            ->after('start_date'),

                        TextInput::make('organizer')
                            ->label('Penyelenggara')
                            ->placeholder('Contoh: Pemerintah Desa')
                            ->prefixIcon('heroicon-m-building-office'),

                        TextInput::make('contact_person')
                            ->label('Kontak Person')
                            ->tel()
                            ->placeholder('08xxxxxxxxxx')
                            ->prefixIcon('heroicon-m-phone'),

                    ]),

                Textarea::make('description')
                    ->label('Deskripsi Kegiatan')
                    ->placeholder('Masukkan detail kegiatan...')
                    ->rows(5)
                    ->columnSpanFull(),

            ]);
    }
}
