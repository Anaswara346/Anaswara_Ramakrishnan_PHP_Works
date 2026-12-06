<?php

namespace App\Filament\Resources\BorrowingRenewals\Pages;

use App\Filament\Resources\BorrowingRenewals\BorrowingRenewalResource;
use Filament\Resources\Pages\ListRecords;

class ListBorrowingRenewals extends ListRecords
{
    protected static string $resource = BorrowingRenewalResource::class;
}