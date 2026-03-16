<?php

namespace App\Filament\Admin\Resources\WikiLabels;

use App\Filament\Admin\Resources\WikiLabels\Pages;
use App\Models\WikiLabel;
use Filament\Resources\Resource;
use App\Filament\Admin\Resources\WikiLabels\Schemas\WikiLabelForm;
use App\Filament\Admin\Resources\WikiLabels\Tables\WikiLabelsTable;
use Filament\Schemas\Schema; // Let op: Filament gebruikt meestal Form ipv Schema in v3
use Filament\Tables\Table;
use BackedEnum;

class WikiLabelResource extends Resource
{
    protected static ?string $model = WikiLabel::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-rectangle-stack';

// Verander de type-hints van Form naar Schema
public static function form(Schema $schema): Schema
{
    return WikiLabelForm::configure($schema);
}

    public static function table(Table $table): Table
    {
        return WikiLabelsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListWikiLabels::route('/'),
            'create' => Pages\CreateWikiLabel::route('/create'),
            'edit' => Pages\EditWikiLabel::route('/{record}/edit'),
        ];
    }
} // <--- Hier eindigt de Resource. Alles hieronder moet je VERWIJDEREN.