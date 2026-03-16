<?php

namespace App\Filament\Admin\Resources\WikiLabels\Pages;

use App\Filament\Admin\Resources\WikiLabels\WikiLabelResource;
use Filament\Resources\Pages\ListRecords;

class ListWikiLabels extends ListRecords
{
    protected static string $resource = WikiLabelResource::class;

    protected function getHeaderActions(): array
    {
        return [
            \Filament\Actions\CreateAction::make(),
        ];
    }
}