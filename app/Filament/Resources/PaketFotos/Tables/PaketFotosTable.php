<?php

namespace App\Filament\Resources\PaketFotos\Tables;

use Filament\Tables\Table;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;

class PaketFotosTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                TextColumn::make('id')
                    ->sortable(),

                ImageColumn::make('foto')
                    ->disk('public')
                    ->label('Foto'),

                TextColumn::make('nama_paket')
                    ->searchable(),

                TextColumn::make('harga')
                    ->money('IDR'),

                TextColumn::make('durasi_menit')
                    ->suffix(' Menit'),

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