<?php

namespace App\Filament\Admin\Resources\Wikis;

use App\Models\Wiki;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Schemas\Schema; 
use Filament\Forms\Components\TextInput;
// Gebruik de basis-acties van Tables in plaats van specifieke sub-paden
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\DeleteBulkAction;
use Filament\Tables\Actions\BulkActionGroup;

class WikiResource extends Resource
{
    protected static ?string $model = Wiki::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('wiki_name')
                    ->required()
                    ->maxLength(255),
            ]);
    }

    public static function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('wiki_name')->searchable(),
            ])
            ->filters([
                // Laat dit even leeg om errors te voorkomen
            ])
            ->actions([
                EditAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListWikis::route('/'),
            'create' => Pages\CreateWiki::route('/create'),
            'edit' => Pages\EditWiki::route('/{record}/edit'),
        ];
    }
}