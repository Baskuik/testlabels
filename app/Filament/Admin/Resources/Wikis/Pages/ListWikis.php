<?php

namespace App\Filament\Admin\Resources\Wikis\Pages;

use App\Filament\Admin\Resources\Wikis\WikiResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListWikis extends ListRecords
{
    protected static string $resource = WikiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
