<?php

namespace App\Filament\Resources\GemaBooksResource\Pages;

use App\Filament\Resources\GemaBooksResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListGemaBooks extends ListRecords
{
    protected static string $resource = GemaBooksResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
