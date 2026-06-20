<?php

namespace App\Filament\Resources\Pelanggans\Tables;

use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

class PelanggansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                // 1. Kolom ID (Pastikan pakai huruf kecil 'id')
                TextColumn::make('id')
                    ->label('ID')
                    ->sortable(),

                // 2. Kolom Nama Pelanggan (Ganti dari 'nama_lengkap' jadi 'nama_pelanggan')
                TextColumn::make('nama_pelanggan')
                    ->label('Nama Lengkap') // Judul di tabel tetap kelihatan "Nama Lengkap"
                    ->searchable()
                    ->sortable(),

                // 3. Kolom Email
                TextColumn::make('email')
                    ->searchable(),

                // 4. Kolom No Telepon (Ganti dari 'no_telepon' jadi 'nomor_telepon')
                TextColumn::make('nomor_telepon')
                    ->label('No. Telepon'),
            ]);
    }
}