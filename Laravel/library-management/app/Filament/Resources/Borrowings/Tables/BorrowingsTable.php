<?php

namespace App\Filament\Resources\Borrowings\Tables;

use App\Models\BookCopy;
use App\Models\Borrowing;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\DB;

use App\Models\Fee;
use App\Models\Book;
use App\Models\BorrowingRenewal;
use App\Models\LibraryUser;
use App\Models\BookInventoryHistory;
use Carbon\Carbon;

class BorrowingsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('borrowing_id')
                    ->label('Borrowing ID')
                    ->sortable(),

                TextColumn::make('libraryUser.user_name')
                    ->label('Member')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('book.title')
                    ->label('Book')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('copy_id')
                    ->label('Book ID'),

                TextColumn::make('borrow_date')
                    ->label('Borrow Date')
                    ->date()
                    ->sortable(),

                TextColumn::make('days_held')
                    ->label('Days Held')
                    ->state(fn (Borrowing $record): int =>
                        (int)Carbon::parse($record->borrow_date)
                            ->startOfDay()
                            ->diffInDays(
                                Carbon::parse(
                                    $record->return_date ?? today()->toDateString()
                                )->startOfDay()
                            ))
                            ->suffix('days')
                            ->sortable(false),

                TextColumn::make('due_date')
                    ->label('Due Date')
                    ->date('d M Y')
                    ->sortable(),

                TextColumn::make('overdue_status')
                    ->label('Overdue')
                    ->state(fn (Borrowing $record): string =>
                        $record->borrowing_status === 'BORROWED'
                        && $record->due_date < today()->toDateString()
                            ? 'Overdue'
                            : 'On time'
                    )
                    ->badge()
                    ->color(fn (string $state): string =>
                        $state === 'Overdue' ? 'danger' : 'success'
                    ),

                TextColumn::make('return_date')
                    ->label('Return Date')
                    ->date()
                    ->placeholder('Not returned'),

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
            ->filters([
                SelectFilter::make('borrowing_status')
                    ->label('Borrowing Status')
                    ->options([
                        'BORROWED' => 'Borrowed',
                        'RETURNED' => 'Returned',
                        'LOST' => 'Lost',
                    ]),

                SelectFilter::make('overdue')
                    ->label('Overdue Books')
                    ->options([
                        'yes' => 'Overdue',
                        'no' => 'Not Overdue',
                    ])
                    ->query(function ($query, array $data) {
                        if ($data['value'] === 'yes') {
                            $query
                                ->where('borrowing_status', 'BORROWED')
                                ->whereDate('due_date', '<', today());
                        }

                        if ($data['value'] === 'no') {
                            $query->where(function ($query) {
                                $query->where('borrowing_status', '!=', 'BORROWED')
                                    ->orWhereDate('due_date', '>=', today());
                            });
                        }
                    }),
            ])
            ->recordActions([
                Action::make('returnBook')
                    ->label('Return Book')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Return Book')
                    ->modalDescription('Are you sure you want to mark this book as returned?')
                    ->modalSubmitActionLabel('Confirm Return')
                    ->visible(fn (Borrowing $record): bool =>
                        $record->borrowing_status === 'BORROWED'
                    )
                    
                    ->action(function (Borrowing $record): void {

                        DB::transaction(function () use ($record) {

                            $borrowing = Borrowing::where(
                                'borrowing_id',
                                $record->borrowing_id
                            )
                                ->lockForUpdate()
                                ->firstOrFail();

                            if ($borrowing->borrowing_status !== 'BORROWED') {
                                return;
                            }

                            $copy = BookCopy::where(
                                'copy_id',
                                $borrowing->copy_id
                            )
                                ->lockForUpdate()
                                ->firstOrFail();

                            $today = today();

                            $dueDate = Carbon::parse($borrowing->due_date);

                            // Check whether the book is overdue
                            if ($today->gt($dueDate->startOfDay())) {

                                $overdueDays = (int) $dueDate->diffInDays($today);

                                // Get the member's category and late fee
                                $member = LibraryUser::with('category')
                                    ->findOrFail($borrowing->user_id);

                                if (! $member->category) {
                                    throw new \RuntimeException(
                                        'The member does not have a valid category.'
                                    );
                                }

                                $lateFeePerDay = (float) $member->category->late_fee_per_day;

                                $totalFee = $overdueDays * $lateFeePerDay;

                                // Check whether a late fee already exists
                                $feeExists = Fee::where('borrowing_id', $borrowing->borrowing_id)
                                    ->where('fee_type', 'LATE')
                                    ->exists();

                                // Create the fee
                                if ($totalFee > 0 && ! $feeExists) {

                                    Fee::create([
                                        'user_id' => $borrowing->user_id,
                                        'borrowing_id' => $borrowing->borrowing_id,
                                        'fee_type' => 'LATE',
                                        'amount' => $totalFee,
                                        'fee_date' => $today->toDateString(),
                                        'paid' => 0,
                                        'payment_date' => null,
                                    ]);
                                }
                            }

                            // Mark borrowing as returned
                            $borrowing->update([
                                'borrowing_status' => 'RETURNED',
                                'return_date' => $today->toDateString(),
                            ]);

                            // Make the book copy available
                            $copy->update([
                                'copy_status' => 'AVAILABLE',
                            ]);
                            BookInventoryHistory::create([
                                'copy_id' => $copy->copy_id,
                                'item_id' => $borrowing->item_id,
                                'activity_type' => 'RETURNED',
                                'description' => 'Book copy returned to the library',
                                'activity_date' => now(),
                            ]);
                        });
                    }),
                               // Mark Book as Lost
                Action::make('markLost')
                    ->label('Mark as Lost')
                    ->icon('heroicon-o-exclamation-triangle')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->modalHeading('Mark Book as Lost')
                    ->modalDescription(
                        'Are you sure? This will mark the borrowing and book copy as lost and generate a fee equal to the book price.'
                    )
                    ->modalSubmitActionLabel('Confirm Lost')
                    ->visible(fn (Borrowing $record): bool =>
                        $record->borrowing_status === 'BORROWED')
                    // ->visible(true)
                    ->action(function (Borrowing $record): void {

                        DB::transaction(function () use ($record) {

                            $borrowing = Borrowing::where(
                                'borrowing_id',
                                $record->borrowing_id
                            )
                                ->lockForUpdate()
                                ->firstOrFail();

                            if ($borrowing->borrowing_status !== 'BORROWED') {
                                return;
                            }

                            $copy = BookCopy::where(
                                'copy_id',
                                $borrowing->copy_id
                            )
                                ->lockForUpdate()
                                ->firstOrFail();

                            $book = Book::findOrFail($borrowing->item_id);

                            // Check for an existing lost fee
                            $feeExists = Fee::where(
                                'borrowing_id',
                                $borrowing->borrowing_id
                            )
                                ->where('fee_type', 'LOST')
                                ->exists();

                            // Generate lost book fee
                            if (! $feeExists) {
                                Fee::create([
                                    'user_id' => $borrowing->user_id,
                                    'borrowing_id' => $borrowing->borrowing_id,
                                    'fee_type' => 'LOST',
                                    'amount' => $book->price,
                                    'fee_date' => today()->toDateString(),
                                    'paid' => 0,
                                    'payment_date' => null,
                                ]);
                            }

                            // Update borrowing status
                            $borrowing->update([
                                'borrowing_status' => 'LOST',
                            ]);

                            // Update book copy status
                            $copy->update([
                                'copy_status' => 'LOST',
                            ]);

                            BookInventoryHistory::create([
                                'copy_id' => $copy->copy_id,
                                'item_id' => $borrowing->item_id,
                                'activity_type' => 'MARKED_LOST',
                                'description' => 'Book copy marked as lost.',
                                'activity_date' => now(),
                            ]);
                        });
                    }),


            Action::make('renewBook')
                ->label('Renew Book')
                ->icon('heroicon-o-arrow-path')
                ->color('info')
                ->requiresConfirmation()
                ->modalHeading('Renew Book')
                ->modalDescription('Are you sure you want to extend the borrowing period?')
                ->modalSubmitActionLabel('Confirm Renewal')
                ->visible(fn (Borrowing $record): bool =>
                    $record->borrowing_status === 'BORROWED'
                    && $record->due_date >= today()->toDateString()
                )
                ->action(function (Borrowing $record): void {

                    DB::transaction(function () use ($record) {

                        $borrowing = Borrowing::where(
                            'borrowing_id',
                            $record->borrowing_id
                        )
                            ->lockForUpdate()
                            ->firstOrFail();

                        // Check borrowing status and overdue date again
                        if (
                            $borrowing->borrowing_status !== 'BORROWED'
                            || $borrowing->due_date < today()->toDateString()
                        ) {
                            return;
                        }

                        // Get member category and loan period
                        $member = LibraryUser::with('category')
                            ->findOrFail($borrowing->user_id);

                        if (! $member->category) {
                            throw new \RuntimeException(
                                'The member does not have a valid category.'
                            );
                        }

                        $previousDueDate = Carbon::parse($borrowing->due_date);

                        // Calculate the extended due date
                        $newDueDate = $previousDueDate->copy()
                            ->addDays($member->category->loan_days);

                        // Save renewal history
                        BorrowingRenewal::create([
                            'borrowing_id' => $borrowing->borrowing_id,
                            'previous_due_date' => $previousDueDate->toDateString(),
                            'new_due_date' => $newDueDate->toDateString(),
                            'renewed_at' => now(),
                        ]);

                        // Update borrowing due date
                        $borrowing->update([
                            'due_date' => $newDueDate->toDateString(),
                        ]);
                    });
                }),


                // EditAction::make(),
            ]);
    }
}
