<?php

namespace App\Filament\Resources\PpidRegulasiResource\Pages;

use App\Filament\Resources\PpidRegulasiResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPpidRegulasi extends EditRecord
{
    protected static string $resource = PpidRegulasiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}