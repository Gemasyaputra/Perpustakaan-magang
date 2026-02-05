<?php

namespace App\Filament\Resources\GemaBooksResource\Pages;

use App\Filament\Resources\GemaBooksResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditGemaBooks extends EditRecord
{
    protected static string $resource = GemaBooksResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
