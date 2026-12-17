<?php

namespace App\Filament\Resources\PpidLayananResource\Pages;

use App\Filament\Resources\PpidLayananResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPpidLayanan extends EditRecord
{
    protected static string $resource = PpidLayananResource::class;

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