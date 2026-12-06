<?php

namespace App\Filament\Resources\BookInventoryHistories;

use App\Filament\Resources\BookInventoryHistories\Pages\ListBookInventoryHistories;
use App\Filament\Resources\BookInventoryHistories\Schemas\BookInventoryHistoryForm;
use App\Filament\Resources\BookInventoryHistories\Tables\BookInventoryHistoriesTable;
use App\Models\BookInventoryHistory;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class BookInventoryHistoryResource extends Resource
{
    protected static ?string $model = BookInventoryHistory::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClock;

    protected static ?string $navigationLabel = 'Book Inventory';

    protected static ?string $modelLabel = 'Inventory Activity';

    protected static ?string $pluralModelLabel = 'Book Inventory';

    protected static ?int $navigationSort = 7;

    public static function form(Schema $schema): Schema
    {
        return BookInventoryHistoryForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BookInventoryHistoriesTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBookInventoryHistories::route('/'),
        ];
    }
}
