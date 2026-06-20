<?php

namespace App\Filament\Resources\PaketFotos\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;

class PaketFotoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama_paket')
                    ->required()
                    ->maxLength(50),
                TextInput::make('harga')
                    ->numeric()
                    ->prefix('Rp')
                    ->required(),
                TextInput::make('durasi_menit')
                    ->numeric()
                    ->suffix('Menit')
                    ->required(),
                Textarea::make('deskripsi')
                    ->columnSpanFull(),
            ]);
    }
}