<?php

namespace App\Filament\Resources\PpidRegulasiResource\Pages;

use App\Filament\Resources\PpidRegulasiResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePpidRegulasi extends CreateRecord
{
    protected static string $resource = PpidRegulasiResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}