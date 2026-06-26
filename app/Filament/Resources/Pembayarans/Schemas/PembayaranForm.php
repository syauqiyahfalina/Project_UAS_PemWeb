<?php

namespace App\Filament\Resources\Pembayarans\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use App\Models\Pemesanan; // Import model Pemesanan

class PembayaranForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('pemesanan_id') // Sesuaikan dengan foreign key di migrasi pembayaran kamu
                    ->label('Pilih Kode Booking / Pemesanan')
                    ->options(\App\Models\Pemesanan::pluck('id_pemesanan', 'id')) // 🔒 KUNCI: Tampilkan text kode invoice, tapi simpan id-nya!
                    ->required()
                    ->searchable()
                    ->preload(),

                TextInput::make('jumlah_bayar')
                    ->numeric()
                    ->prefix('Rp')
                    ->required(),

                Select::make('metode_pembayaran')
                    ->options([
                        'Transfer Bank' => 'Transfer Bank',
                        'E-Wallet' => 'E-Wallet',
                        'Tunai' => 'Tunai',
                    ])
                    ->required(),

                Select::make('status_pembayaran')
                    ->options([
                        'Menunggu Verifikasi' => 'Menunggu Verifikasi',
                        'Lunas' => 'Lunas',
                        'Ditolak' => 'Ditolak',
                        'DP' => 'DP',
                    ])
                    ->required(),

                FileUpload::make('bukti_transfer')
                    ->label('Bukti Transfer')
                    ->image()
                    ->disk('public')
                    ->directory('pembayaran')
                    ->visibility('public')
                    ->columnSpanFull(),
            ]);
    }
}