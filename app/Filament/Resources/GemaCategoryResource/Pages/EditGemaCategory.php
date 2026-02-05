<?php

namespace App\Filament\Resources\GemaCategoryResource\Pages;

use App\Filament\Resources\GemaCategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditGemaCategory extends EditRecord
{
    protected static string $resource = GemaCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
