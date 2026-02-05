<?php

namespace App\Filament\Resources\GemaLoanResource\Pages;

use App\Filament\Resources\GemaLoanResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListGemaLoans extends ListRecords
{
    protected static string $resource = GemaLoanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
