<?php

namespace App\Filament\Resources\BookInventoryHistories\Pages;

use App\Filament\Resources\BookInventoryHistories\BookInventoryHistoryResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditBookInventoryHistory extends EditRecord
{
    protected static string $resource = BookInventoryHistoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
