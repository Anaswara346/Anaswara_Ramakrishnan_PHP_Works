<?php

namespace App\Filament\Resources\BorrowingRenewals;

use App\Filament\Resources\BorrowingRenewals\Pages\ListBorrowingRenewals;
use App\Models\BorrowingRenewal;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use App\Filament\Resources\BorrowingRenewals\Tables\BorrowingRenewalsTable;

class BorrowingRenewalResource extends Resource
{
    protected static ?string $model = BorrowingRenewal::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClock;

    protected static ?string $recordTitleAttribute = 'renewal_id';

    protected static ?string $navigationLabel = 'Renewal History';

    protected static ?int $navigationSort = 7;

    public static function table(Table $table): Table
    {
        return BorrowingRenewalsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBorrowingRenewals::route('/'),
        ];
    }
}
