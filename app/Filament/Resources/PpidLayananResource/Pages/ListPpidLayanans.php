<?php

namespace App\Filament\Resources\PpidLayananResource\Pages;

use App\Filament\Resources\PpidLayananResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPpidLayanans extends ListRecords
{
    protected static string $resource = PpidLayananResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}