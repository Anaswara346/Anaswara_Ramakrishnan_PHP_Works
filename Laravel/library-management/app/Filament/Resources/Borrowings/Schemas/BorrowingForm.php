<?php

namespace App\Filament\Resources\Borrowings\Schemas;

use App\Models\Book;
use App\Models\BookCopy;
use App\Models\LibraryUser;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class BorrowingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->label('Library Member')
                    ->options(
                        LibraryUser::pluck('user_name', 'user_id')
                    )
                    ->searchable()
                    ->required(),

                Select::make('item_id')
                    ->label('Book')
                    ->options(
                        Book::pluck('title', 'item_id')
                    )
                    ->searchable()
                    ->live()
                    ->afterStateUpdated(fn ($set) => $set('copy_id', null))
                    ->required()
                    ->visibleOn('create'),

                Select::make('copy_id')
                    ->label('Available Book Copy ID')
                    ->options(fn (Get $get): array =>
                        BookCopy::query()
                            ->where('item_id', $get('item_id'))
                            ->where('copy_status', 'AVAILABLE')
                            ->pluck('copy_id', 'copy_id')
                            ->mapWithKeys(fn ($id) => [
                                $id => 'Book ID - ' . $id,
                            ])
                            ->toArray()
                    )
                    ->disabled(fn (Get $get): bool => blank($get('item_id')))
                    ->required()
                    ->searchable()
                    ->visibleOn('create'),

                Select::make('item_id')
                    ->label('Book')
                    ->options(
                        Book::pluck('title', 'item_id')
                    )
                    ->disabled()
                    ->visibleOn('edit'),

                Select::make('copy_id')
                    ->label('Book Copy ID')
                    ->options(fn (Get $get): array =>
                        BookCopy::where('item_id', $get('item_id'))
                            ->pluck('copy_id', 'copy_id')
                            ->mapWithKeys(fn ($id) => [
                                $id => 'Copy ID - ' . $id,
                            ])
                            ->toArray()
                    )
                    ->disabled()
                    ->visibleOn('edit'),
            ]);
    }
}
