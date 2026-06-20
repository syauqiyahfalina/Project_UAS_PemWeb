<?php

namespace App\Filament\Resources\PaketFotos\Pages;

use App\Filament\Resources\PaketFotos\PaketFotoResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPaketFotos extends ListRecords
{
    protected static string $resource = PaketFotoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
