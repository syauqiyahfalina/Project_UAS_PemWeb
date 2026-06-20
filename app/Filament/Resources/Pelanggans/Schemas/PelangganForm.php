<?php

namespace App\Filament\Resources\Pelanggans\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;

class PelangganForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                // 🔒 DISELARASKAN: 'nama_lengkap' diganti jadi 'nama_pelanggan'
                TextInput::make('nama_pelanggan')
                    ->label('Nama Lengkap') // Label di layar tetap rapi
                    ->required()
                    ->maxLength(100),

                TextInput::make('email')
                    ->email()
                    ->required()
                    ->maxLength(100),

                // 🔒 DISELARASKAN: 'no_telepon' diganti jadi 'nomor_telepon'
                TextInput::make('nomor_telepon')
                    ->label('No. Telepon') // Label di layar tetap rapi
                    ->tel()
                    ->required()
                    ->maxLength(15),

                Textarea::make('alamat')
                    ->columnSpanFull(),
            ]);
    }
}