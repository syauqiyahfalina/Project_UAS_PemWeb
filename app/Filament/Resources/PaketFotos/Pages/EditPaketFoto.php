<?php

namespace App\Filament\Resources\PaketFotos\Pages;

use App\Filament\Resources\PaketFotos\PaketFotoResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPaketFoto extends EditRecord
{
    protected static string $resource = PaketFotoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
