<?php

namespace App\Filament\Resources\BorrowingRenewals\Pages;

use App\Filament\Resources\BorrowingRenewals\BorrowingRenewalResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditBorrowingRenewal extends EditRecord
{
    protected static string $resource = BorrowingRenewalResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
