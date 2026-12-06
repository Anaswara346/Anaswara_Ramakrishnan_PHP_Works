<?php

namespace App\Filament\Resources\Books\Pages;

use App\Filament\Resources\Books\BookResource;
use App\Models\BookInventoryHistory;
use Filament\Resources\Pages\CreateRecord;

class CreateBook extends CreateRecord
{
    protected static string $resource = BookResource::class;

    protected function getFormActions(): array
    {
        return [
            $this->getCreateFormAction(),
            $this->getCancelFormAction(),
        ];
    }

    protected function afterCreate(): void
    {
        $numberOfCopies = (int) $this->data['number_of_copies'];

        for ($i = 0; $i < $numberOfCopies; $i++) {

            $copy = $this->record->copies()->create([
                'copy_status' => 'AVAILABLE',
                'date_added' => now(),
            ]);

            BookInventoryHistory::create([
                'copy_id' => $copy->copy_id,
                'item_id' => $this->record->item_id,
                'activity_type' => 'BOOK_ADDED',
                'description' => 'New book added to inventory.',
                'activity_date' => now(),
            ]);
        }
    }

    // to redirect page 
    protected function getRedirectUrl(): string 
    {
        return $this->getResource()::getUrl('index');
    }
}
