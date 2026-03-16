<?php

namespace App\Filament\Admin\Resources\Wikis\Pages;

use App\Filament\Admin\Resources\Wikis\WikiResource;
use Filament\Resources\Pages\CreateRecord;

class CreateWiki extends CreateRecord
{
    protected static string $resource = WikiResource::class;
}
