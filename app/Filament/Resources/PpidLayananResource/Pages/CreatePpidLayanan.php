<?php

namespace App\Filament\Resources\PpidLayananResource\Pages;

use App\Filament\Resources\PpidLayananResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePpidLayanan extends CreateRecord
{
    protected static string $resource = PpidLayananResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}