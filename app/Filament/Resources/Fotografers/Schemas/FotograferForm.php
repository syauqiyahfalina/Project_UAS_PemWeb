<?php

namespace App\Filament\Resources\Fotografers\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class FotograferForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama_fotografer')
                    ->required(),
                TextInput::make('spesialisasi')
                    ->default(null),
                Select::make('status_ketersediaan')
                    ->label('Status Ketersediaan')
                    ->required()
                    ->default('Tersedia')
                    ->options([
                        'Tersedia' => 'Tersedia',
                        'Tidak Tersedia' => 'Tidak Tersedia',
                    ]),
            ]);
    }
}
