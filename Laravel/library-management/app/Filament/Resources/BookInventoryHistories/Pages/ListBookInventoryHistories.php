<?php

namespace App\Filament\Resources\BookInventoryHistories\Pages;

use App\Filament\Resources\BookInventoryHistories\BookInventoryHistoryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBookInventoryHistories extends ListRecords
{
    protected static string $resource = BookInventoryHistoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // CreateAction::make(),
        ];
    }
}
