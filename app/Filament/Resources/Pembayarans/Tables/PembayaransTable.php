<?php

namespace App\Filament\Resources\Pembayarans\Tables;

use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use App\Models\Pembayaran;

class PembayaransTable
{
    public static function configure(Table $table): Table
    {
        return $table

            ->columns([

                TextColumn::make('id_pembayaran')
                    ->label('ID'),

                TextColumn::make('pemesanan.id_pemesanan')
                    ->label('Booking'),

                TextColumn::make('pemesanan.paketFoto.nama_paket')
                    ->label('Paket'),

                TextColumn::make('jumlah_bayar')
                    ->money('IDR'),

                TextColumn::make('metode_pembayaran'),

                ImageColumn::make('bukti_transfer')
                    ->disk('public')
                    ->height(80),

                TextColumn::make('status_pembayaran')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Menunggu Verifikasi' => 'warning',
                        'Lunas' => 'success',
                        'Ditolak' => 'danger',
                        default => 'secondary',
                    }),

            ])

            ->recordActions([

                Action::make('verifikasi')

                    ->color('success')

                    ->icon('heroicon-o-check')

                    ->requiresConfirmation()

                    ->action(function(Pembayaran $record){

                        $record->update([

                            'status_pembayaran'=>'Lunas'

                        ]);

                        $record->pemesanan->update([

                            'status_pemesanan'=>'Dikonfirmasi'

                        ]);

                    }),

                Action::make('tolak')

                    ->color('danger')

                    ->icon('heroicon-o-x-mark')

                    ->requiresConfirmation()

                    ->action(function(Pembayaran $record){

                        $record->update([

                            'status_pembayaran'=>'Ditolak'

                        ]);

                        $record->pemesanan->update([

                            'status_pemesanan'=>'Pending'

                        ]);

                    }),

            ])

            ->toolbarActions([

                BulkActionGroup::make([

                    DeleteBulkAction::make(),

                ]),

            ]);

    }
}