<?php

namespace App\Filament\Widgets;

use App\Models\Fotografer;
use App\Models\PaketFoto;
use App\Models\Pemesanan;
use App\Models\Pembayaran;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected static bool $isLazy = false;

    protected function getStats(): array
    {
        return [
            Stat::make('Paket Foto', PaketFoto::count())
                ->description('Jumlah paket foto')
                ->descriptionIcon('heroicon-m-camera')
                ->color('success'),

            Stat::make('Fotografer', Fotografer::count())
                ->description('Jumlah fotografer')
                ->descriptionIcon('heroicon-m-user')
                ->color('info'),

            Stat::make('Pemesanan', Pemesanan::count())
                ->description('Total pemesanan')
                ->descriptionIcon('heroicon-m-clipboard-document-list')
                ->color('warning'),

            Stat::make(
                'Pendapatan Studio',
                'Rp ' . number_format(
                    Pembayaran::sum('jumlah_bayar'),
                    0,
                    ',',
                    '.'
                )
            )
                ->description('Total pendapatan')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('success'),
        ];
    }
}