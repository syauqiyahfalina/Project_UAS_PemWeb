<?php

namespace App\Filament\Resources\Pemesanans\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PemesanansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id_pemesanan')
                    ->label('ID Booking')
                    ->sortable(),

                TextColumn::make('user.name')
                    ->label('Pelanggan')
                    ->searchable(),

                TextColumn::make('paketFoto.nama_paket')
                    ->label('Paket Foto')
                    ->searchable(),

                TextColumn::make('fotografer.nama_fotografer')
                    ->label('Fotografer')
                    ->searchable(),

                TextColumn::make('tanggal_booking')
                    ->label('Tanggal Booking')
                    ->date('d M Y'),

                TextColumn::make('jam_booking')
                    ->label('Jam Booking'),

                TextColumn::make('total_biaya')
                    ->label('Total Biaya')
                    ->money('IDR'),

                TextColumn::make('status_pemesanan')
                    ->label('Status Booking')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Pending' => 'warning',
                        'Menunggu Verifikasi' => 'warning',
                        'Dikonfirmasi' => 'info',
                        'Selesai' => 'success',
                        'Dibatalkan' => 'danger',
                        default => 'secondary',
                    }),
            ])

            ->filters([])

            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])

            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}