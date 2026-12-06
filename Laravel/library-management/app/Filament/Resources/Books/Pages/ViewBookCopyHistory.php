<?php

namespace App\Filament\Resources\Books\Pages;

use App\Filament\Resources\Books\BookResource;
use App\Models\BookCopy;
use App\Models\BookInventoryHistory;
use Filament\Resources\Pages\Page;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Concerns\InteractsWithTable;
use Illuminate\Database\Eloquent\Builder;

class ViewBookCopyHistory extends Page implements HasTable
{
    use InteractsWithTable;

    protected static string $resource = BookResource::class;

    protected string $view = 'filament.resources.books.pages.view-book-copy-history';

    public BookCopy $copy;

    public function mount(int|string $record): void
    {
        $this->copy = BookCopy::with('book')->findOrFail($record);
    }

    public function getTitle(): string
    {
        return 'History - ' . $this->copy->book->title .
            ' (Book ' . $this->copy->copy_id . ')';
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(
                BookInventoryHistory::query()
                    ->leftJoin('borrowing', function ($join) {
                        $join->on(
                            'borrowing.copy_id',
                            '=',
                            'book_inventory_histories.copy_id'
                        )->whereRaw("
                            (
                                (
                                    book_inventory_histories.activity_type = 'BORROWED'
                                    AND DATE(book_inventory_histories.activity_date) = DATE(borrowing.borrow_date)
                                )
                                OR
                                (
                                    book_inventory_histories.activity_type = 'RETURNED'
                                    AND DATE(book_inventory_histories.activity_date) = DATE(borrowing.return_date)
                                )
                                OR
                                (
                                    book_inventory_histories.activity_type = 'MARKED_LOST'
                                    AND borrowing.borrowing_status = 'LOST'
                                )
                            )
                        ");
                    })
                    ->leftJoin(
                        'library_user',
                        'library_user.user_id',
                        '=',
                        'borrowing.user_id'
                    )
                    ->where(
                        'book_inventory_histories.copy_id',
                        $this->copy->copy_id
                    )
                    ->select([
                        'book_inventory_histories.*',
                        'library_user.user_name as member_name',
                        'borrowing.borrow_date as borrow_date',
                        'borrowing.due_date as due_date',
                        'borrowing.return_date as return_date',
                    ])
            )
            ->columns([
               
                TextColumn::make('member_name')
                    ->label('Borrowed By')
                    ->placeholder('—')
                    ->searchable(),

                TextColumn::make('activity_type')
                    ->label('Activity')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'BOOK_ADDED' => 'success',
                        'BORROWED' => 'warning',
                        'RETURNED' => 'success',
                        'MARKED_LOST' => 'danger',
                        'MARKED_DAMAGED' => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('activity_date')
                    ->label('Activity Date')
                    ->dateTime('d M Y, h:i A')
                    ->sortable(),

                TextColumn::make('borrow_date')
                    ->label('Borrow Date')
                    ->date()
                    ->placeholder('—'),

                TextColumn::make('due_date')
                    ->label('Due Date')
                    ->date()
                    ->placeholder('—'),

                TextColumn::make('return_date')
                    ->label('Return Date')
                    ->date()
                    ->placeholder('—'),

                TextColumn::make('description')
                    ->label('Description')
                    ->wrap(),
            ])
            ->filters([
                SelectFilter::make('activity_type')
                    ->label('Activity Type')
                    ->options([
                        'BOOK_ADDED' => 'Book Added',
                        'BORROWED' => 'Borrowed',
                        'RETURNED' => 'Returned',
                        'MARKED_LOST' => 'Marked Lost',
                        'MARKED_DAMAGED' => 'Marked Damaged',
                    ]),
            ])
            ->defaultSort('activity_date', 'desc')
            ->striped();
    }
}
