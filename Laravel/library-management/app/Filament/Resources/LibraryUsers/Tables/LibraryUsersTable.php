<?php

namespace App\Filament\Resources\LibraryUsers\Tables;

use App\Filament\Resources\LibraryUsers\LibraryUserResource;
use App\Models\LibraryUser;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class LibraryUsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user_id')
                    ->label('Member ID')
                    ->sortable(),

                TextColumn::make('user_name')
                    ->label('Member Name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('email')
                    ->searchable(),

                TextColumn::make('phone')
                    ->label('Phone'),

                TextColumn::make('category.category_name')
                    ->label('Category')
                    ->sortable(),

                // Total books borrowed
                TextColumn::make('total_books_borrowed')
                    ->label('Total Books Borrowed')
                    ->state(fn (LibraryUser $record): int =>
                        $record->borrowings()->count()
                    )
                    ->sortable(),

                // Currently borrowed books
                TextColumn::make('current_borrowed_books')
                    ->label('Current Borrowed Books')
                    ->state(fn (LibraryUser $record): int =>
                        $record->borrowings()
                            ->where('borrowing_status', 'BORROWED')
                            ->count()
                    ),

                // Total days held
                // TextColumn::make('days_held')
                //     ->label('Days Held')
                //     ->state(fn (LibraryUser $record): int =>
                //         (int) ($record->borrowings()
                //             ->selectRaw(
                //                 'COALESCE(SUM(DATEDIFF(COALESCE(return_date, CURDATE()), borrow_date)), 0) AS total_days'
                //             )
                //             ->value('total_days') ?? 0)
                //     )
                //     ->suffix(' days'),

                // Current days held
                TextColumn::make('days_held')
                    ->label('Current Days Held')
                    ->state(fn (LibraryUser $record): int =>
                        (int) ($record->borrowings()
                            ->where('borrowing_status', 'BORROWED')
                            ->selectRaw(
                                'COALESCE(SUM(DATEDIFF(CURDATE(), borrow_date)), 0) AS total_days'
                            )
                            ->value('total_days') ?? 0)
                    )
                    ->suffix(' days'),


                TextColumn::make('account_status')
                    ->label('Account Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'ACTIVE' => 'success',
                        'INACTIVE' => 'danger',
                        default => 'gray',
                    }),
            ])
            ->filters([
                SelectFilter::make('account_status')
                    ->label('Account Status')
                    ->options([
                        'ACTIVE' => 'Active',
                        'INACTIVE' => 'Inactive',
                    ]),
            ])
            ->recordActions([
                Action::make('history')
                    ->label('View History')
                    ->icon('heroicon-o-clock')
                    ->url(fn (LibraryUser $record): string =>
                        LibraryUserResource::getUrl('history', [
                            'record' => $record,
                        ])
                    ),

                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
