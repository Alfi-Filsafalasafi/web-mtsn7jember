<?php

namespace App\Filament\Resources\PpidPageResource\Pages;

use App\Filament\Resources\PpidPageResource;
use Filament\Resources\Pages\EditRecord;

class EditPpidPage extends EditRecord
{
    protected static string $resource = PpidPageResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}