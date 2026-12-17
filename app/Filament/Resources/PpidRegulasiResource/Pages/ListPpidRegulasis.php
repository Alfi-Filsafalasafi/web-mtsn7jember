<?php

namespace App\Filament\Resources\PpidRegulasiResource\Pages;

use App\Filament\Resources\PpidRegulasiResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPpidRegulasis extends ListRecords
{
    protected static string $resource = PpidRegulasiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}