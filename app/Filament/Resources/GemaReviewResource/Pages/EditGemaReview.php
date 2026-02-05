<?php

namespace App\Filament\Resources\GemaReviewResource\Pages;

use App\Filament\Resources\GemaReviewResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditGemaReview extends EditRecord
{
    protected static string $resource = GemaReviewResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
