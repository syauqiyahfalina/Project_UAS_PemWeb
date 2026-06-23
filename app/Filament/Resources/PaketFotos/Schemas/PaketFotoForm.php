<?php

namespace App\Filament\Resources\PaketFotos\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;

class PaketFotoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                TextInput::make('nama_paket')
                    ->label('Nama Paket')
                    ->required()
                    ->maxLength(100),

                TextInput::make('harga')
                    ->label('Harga')
                    ->numeric()
                    ->prefix('Rp')
                    ->required(),

                TextInput::make('durasi_menit')
                    ->label('Durasi')
                    ->numeric()
                    ->suffix(' Menit')
                    ->required(),

                Textarea::make('deskripsi')
                    ->label('Deskripsi')
                    ->rows(4),

                FileUpload::make('foto')
                    ->label('Foto Paket')
                    ->image()
                    ->disk('public')
                    ->directory('paket')
                    ->visibility('public')
                    ->imageEditor()
                    ->preserveFilenames()
                    ->columnSpanFull(),

            ]);
    }
}