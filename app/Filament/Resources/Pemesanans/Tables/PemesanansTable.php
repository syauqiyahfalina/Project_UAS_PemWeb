<?php

namespace App\Filament\Resources\Pemesanans\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

class PemesanansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id_pemesanan')->label('ID Booking')->sortable(),
                TextColumn::make('pelanggan.nama_lengkap')->label('Pelanggan')->searchable(),
                TextColumn::make('paketFoto.nama_paket')->label('Paket Foto'),
                TextColumn::make('fotografer.nama_fotografer')->label('Fotografer'),
                TextColumn::make('tanggal_booking')->label('Tanggal Booking')->date('d M Y'),
                
                // Mengubah status jadi Badge Berwarna
                TextColumn::make('status_pemesanan')
                    ->label('Status Booking')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Pending' => 'warning',
                        'Dikonfirmasi' => 'info',
                        'Selesai' => 'success',
                        'Dibatalkan' => 'danger',
                        default => 'secondary',
                    }),
            ])
            ->filters([])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}