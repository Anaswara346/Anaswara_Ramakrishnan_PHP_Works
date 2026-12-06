<?php

namespace App\Filament\Resources\Borrowings\Pages;

use App\Filament\Resources\Borrowings\BorrowingResource;
use App\Models\BookCopy;
use App\Models\LibraryUser;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\DB;
use App\Models\BookInventoryHistory;

use App\Models\Borrowing;
use Illuminate\Validation\ValidationException;

class CreateBorrowing extends CreateRecord
{
    protected static string $resource = BorrowingResource::class;

    protected function getFormActions(): array
    {
        return [
            $this->getCreateFormAction()
            ->label('Borrow'),

            $this->getCancelFormAction(),
        ];
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $member = LibraryUser::with('category')
            ->findOrFail($data['user_id']);

        // Check member account status
        if ($member->account_status !== 'ACTIVE') {
            throw ValidationException::withMessages([
                'data.user_id' => 'This member account is not active and cannot borrow books.',
            ]);
        }

        // Check member category
        if (! $member->category) {
            throw ValidationException::withMessages([
                'data.user_id' => 'This member does not have a valid category.',
            ]);
        }

        // Count currently borrowed books
        $currentBorrowings = Borrowing::where('user_id', $member->user_id)
            ->where('borrowing_status', 'BORROWED')
            ->count();

        // Check maximum borrowing limit
        if ($currentBorrowings >= $member->category->max_items) {
            throw ValidationException::withMessages([
                'data.user_id' => 'This member has reached the maximum borrowing limit.',
            ]);
        }

        // Automatically calculate borrowing dates
        $data['borrow_date'] = today()->toDateString();

        $data['due_date'] = today()
            ->addDays($member->category->loan_days)
            ->toDateString();

        $data['return_date'] = null;
        $data['borrowing_status'] = 'BORROWED';

        return $data;
    }

    
        protected function afterCreate(): void
        {
            DB::transaction(function () {
                $copy = BookCopy::where('copy_id', $this->record->copy_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if (
                    $copy->item_id != $this->record->item_id ||
                    $copy->copy_status !== 'AVAILABLE'
                ) {
                    throw new \Exception(
                        'This book copy is no longer available. Please select another copy.'
                    );
                }

                $copy->update([
                    'copy_status' => 'BORROWED',
                ]);

                BookInventoryHistory::create([
                    'copy_id' => $copy->copy_id,
                    'item_id' => $this->record->item_id,
                    'activity_type' => 'BORROWED',
                    'description' => 'Book copy borrowed by a library member.',
                    'activity_date' => now(),
                ]);
            });
        }


    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
