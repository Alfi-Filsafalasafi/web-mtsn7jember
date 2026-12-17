<?php

namespace App\Filament\Resources\PpidPageResource\Pages;

use App\Filament\Resources\PpidPageResource;
use Filament\Resources\Pages\ListRecords;

class ListPpidPages extends ListRecords
{
    protected static string $resource = PpidPageResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}