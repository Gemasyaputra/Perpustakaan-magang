<?php

namespace App\Filament\Resources\GemaCategoryResource\Pages;

use App\Filament\Resources\GemaCategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListGemaCategories extends ListRecords
{
    protected static string $resource = GemaCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
