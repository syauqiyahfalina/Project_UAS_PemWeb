<?php

namespace App\Filament\Resources\Pembayarans\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

class PembayaransTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id_pembayaran')->label('ID Bayar')->sortable(),
                TextColumn::make('id_pemesanan')->label('ID Booking'),
                TextColumn::make('jumlah_bayar')->label('Total Bayar')->money('IDR'),
                TextColumn::make('metode_pembayaran')->label('Metode'),
                
                // Mengubah status pembayaran jadi Badge Berwarna
                TextColumn::make('status_pembayaran')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'DP' => 'gray',
                        'Lunas' => 'success',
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