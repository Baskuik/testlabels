<?php

namespace App\Filament\Admin\Resources\WikiLabels\Pages;

use App\Filament\Admin\Resources\WikiLabels\WikiLabelResource;
use Filament\Resources\Pages\CreateRecord;

class CreateWikiLabel extends CreateRecord
{
    protected static string $resource = WikiLabelResource::class;
}
