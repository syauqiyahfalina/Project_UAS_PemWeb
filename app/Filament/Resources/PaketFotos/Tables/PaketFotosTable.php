<?php

namespace App\Filament\Resources\PaketFotos\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
class PaketFotosTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                // Kolom data master Paket Foto dipasang di sini
                TextColumn::make('id_paket')->label('ID')->sortable(),
                TextColumn::make('nama_paket')->label('Nama Paket')->searchable(),
                TextColumn::make('harga')->label('Harga')->money('IDR'),
                TextColumn::make('durasi_menit')->label('Durasi')->suffix(' Menit'),
            ])
            ->filters([
                //
            ])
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