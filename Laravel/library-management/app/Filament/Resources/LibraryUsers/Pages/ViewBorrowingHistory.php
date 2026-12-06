<?php

namespace App\Filament\Resources\LibraryUsers\Pages;

use App\Filament\Resources\LibraryUsers\LibraryUserResource;
use App\Models\Borrowing;
use Filament\Resources\Pages\Concerns\InteractsWithRecord;
use Filament\Resources\Pages\Page;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Table;
use Carbon\Carbon;

class ViewBorrowingHistory extends Page implements HasTable
{
    use InteractsWithRecord;
    use InteractsWithTable;

    protected static string $resource = LibraryUserResource::class;

    protected string $view = 'filament.resources.library-users.pages.view-borrowing-history';

    public function mount(int|string $record): void
    {
        $this->record = $this->resolveRecord($record);
    }

    public function getTitle(): string
    {
        return 'Borrowing History - ' . $this->record->user_name;
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Borrowing::query()
                    ->where('user_id', $this->record->user_id)
                    ->with(['book', 'bookCopy'])
            )
            ->columns([
                TextColumn::make('borrowing_id')
                    ->label('Borrowing ID')
                    ->sortable(),

                TextColumn::make('book.title')
                    ->label('Book Name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('bookCopy.copy_id')
                    ->label('Book ID'),

                TextColumn::make('borrow_date')
                    ->label('Borrow Date')
                    ->date(),

                TextColumn::make('due_date')
                    ->label('Due Date')
                    ->date(),

                TextColumn::make('return_date')
                    ->label('Return Date')
                    ->date()
                    ->placeholder('Not returned'),

                TextColumn::make('days_held')
                    ->label('Days Held')
                    ->state(function (Borrowing $record): int {
                        $endDate = $record->return_date ?? today();

                        return (int) Carbon::parse($record->borrow_date)
                            ->diffInDays($endDate);
                    })
                    ->suffix(' days'),

                TextColumn::make('borrowing_status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'BORROWED' => 'warning',
                        'RETURNED' => 'success',
                        'LOST' => 'danger',
                        default => 'gray',
                    }),
            ])
            ->defaultSort('borrowing_id', 'desc');
    }
}
