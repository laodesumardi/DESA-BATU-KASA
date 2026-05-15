<?php

namespace App\Filament\Resources\Aspirations\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;

class AspirationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                TextInput::make('submitter_name')
                    ->label('Nama Pengirim')
                    ->required()
                    ->maxLength(255),

                TextInput::make('phone')
                    ->label('Nomor Telepon')
                    ->tel()
                    ->maxLength(20),

                Select::make('category')
                    ->label('Kategori')
                    ->options([
                        'suggestion' => 'Saran',
                        'criticism' => 'Kritik',
                        'complaint' => 'Keluhan',
                        'proposal' => 'Usulan',
                    ])
                    ->required(),

                Textarea::make('message')
                    ->label('Isi Aspirasi')
                    ->required()
                    ->rows(5)
                    ->columnSpanFull(),

                Select::make('status')
                    ->label('Status')
                    ->options([
                        'pending' => 'Pending',
                        'processed' => 'Diproses',
                        'responded' => 'Ditanggapi',
                        'closed' => 'Selesai',
                    ])
                    ->default('pending')
                    ->required(),

                Textarea::make('response')
                    ->label('Tanggapan')
                    ->rows(4)
                    ->columnSpanFull(),

                Hidden::make('responded_by')
                    ->default(fn() => Auth::id()),

                DatePicker::make('response_date')
                    ->label('Tanggal Tanggapan'),

            ]);
    }
}
