<?php

namespace App\Filament\Admin\Resources\WikiLabels\Pages;

use App\Filament\Admin\Resources\WikiLabels\WikiLabelResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditWikiLabel extends EditRecord
{
    protected static string $resource = WikiLabelResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
