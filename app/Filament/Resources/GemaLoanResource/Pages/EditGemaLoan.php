<?php

namespace App\Filament\Resources\GemaLoanResource\Pages;

use App\Filament\Resources\GemaLoanResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditGemaLoan extends EditRecord
{
    protected static string $resource = GemaLoanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
