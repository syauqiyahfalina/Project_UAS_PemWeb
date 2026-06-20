<?php

namespace App\Filament\Resources\Pemesanans\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\TextInput;

// Import semua model biar bisa ditarik datanya langsung
use App\Models\Pelanggan;
use App\Models\PaketFoto;
use App\Models\Fotografer;

class PemesananForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                // 1. Dropdown Pelanggan
                Select::make('user_id') 
                    ->label('Pelanggan')
                    ->options(Pelanggan::pluck('nama_pelanggan', 'id'))
                    ->required()
                    ->searchable()
                    ->preload(),

                // 2. Dropdown Paket Foto
                Select::make('paket_foto_id') 
                    ->label('Paket Foto')
                    ->options(PaketFoto::pluck('nama_paket', 'id'))
                    ->required()
                    ->searchable()
                    ->preload(),

                // 3. Dropdown Fotografer
                Select::make('fotografer_id') 
                    ->label('Fotografer')
                    ->options(Fotografer::pluck('nama_fotografer', 'id'))
                    ->required()
                    ->searchable()
                    ->preload(),

                // 4. Input Tanggal Booking
                DatePicker::make('tanggal_booking')
                    ->required(),

                // 5. Input Jam Booking
                TimePicker::make('jam_booking')
                    ->required(),

                // 6. Input Kode Invoice Manual
                TextInput::make('id_pemesanan')
                    ->label('Kode Invoice / Pemesanan')
                    ->placeholder('Contoh: INV-001')
                    ->required()
                    ->maxLength(50),

                // 7. Input Total Biaya (🔒 KITA KEMBALIKAN KE SINI BRAY!)
                TextInput::make('total_biaya')
                    ->label('Total Biaya')
                    ->numeric()
                    ->prefix('Rp')
                    ->required(),

                // 8. Pilihan Status Pemesanan
                Select::make('status_pemesanan')
                    ->options([
                        'Pending' => 'Pending',
                        'Dikonfirmasi' => 'Dikonfirmasi',
                        'Selesai' => 'Selesai',
                        'Dibatalkan' => 'Dibatalkan',
                    ])
                    ->default('Pending'),
            ]);
    }
}