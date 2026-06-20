<?php

namespace App\Filament\Resources\PaketFotos;

use App\Filament\Resources\PaketFotos\Pages\CreatePaketFoto;
use App\Filament\Resources\PaketFotos\Pages\EditPaketFoto;
use App\Filament\Resources\PaketFotos\Pages\ListPaketFotos;
use App\Filament\Resources\PaketFotos\Schemas\PaketFotoForm;
use App\Filament\Resources\PaketFotos\Tables\PaketFotosTable;
use App\Models\PaketFoto;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PaketFotoResource extends Resource
{
    protected static ?string $model = PaketFoto::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'nama_paket';

    // 🔒 FITUR MULTI-ROLE: Membatasi hak akses menu Paket Foto
    public static function canViewAny(): bool
    {
        return auth()->user()?->role === 'admin';
    }

    public static function form(Schema $schema): Schema
    {
        return PaketFotoForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PaketFotosTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPaketFotos::route('/'),
            'create' => CreatePaketFoto::route('/create'),
            'edit' => EditPaketFoto::route('/{record}/edit'),
        ];
    }
}