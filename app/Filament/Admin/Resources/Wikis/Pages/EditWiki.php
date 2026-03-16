<?php

namespace App\Filament\Admin\Resources\Wikis\Pages;

use App\Filament\Admin\Resources\Wikis\WikiResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditWiki extends EditRecord
{
    protected static string $resource = WikiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
