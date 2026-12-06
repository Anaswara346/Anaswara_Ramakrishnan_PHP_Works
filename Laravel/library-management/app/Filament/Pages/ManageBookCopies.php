<?php

namespace App\Filament\Pages;

use App\Models\Book;
use App\Models\BookCopy;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ManageBookCopies extends Page
{
    protected string $view = 'filament.pages.manage-book-copies';

    protected static string|\BackedEnum|null $navigationIcon =
        \Filament\Support\Icons\Heroicon::OutlinedBookOpen;

    protected static ?string $navigationLabel = 'Manage Book Copies';

    protected static ?int $navigationSort = 7;

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill();
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('item_id')
                    ->label('Select Book')
                    ->options(
                        Book::query()
                            ->orderBy('title')
                            ->pluck('title', 'item_id')
                    )
                    ->searchable()
                    ->preload()
                    ->required()
                    ->live()
                    ->afterStateUpdated(fn () => $this->loadCopyCounts()),

                TextInput::make('existing_copies')
                    ->label('Existing Copies')
                    ->disabled()
                    ->dehydrated(false),

                TextInput::make('available_copies')
                    ->label('Available Copies')
                    ->disabled()
                    ->dehydrated(false),

                TextInput::make('number_of_copies')
                    ->label('Number of Additional Copies')
                    ->numeric()
                    ->integer()
                    ->minValue(1)
                    ->required(),
            ])
            ->statePath('data');
    }

    public function loadCopyCounts(): void
    {
        $itemId = $this->data['item_id'] ?? null;

        $this->data['existing_copies'] = $itemId
            ? BookCopy::where('item_id', $itemId)->count()
            : null;

        $this->data['available_copies'] = $itemId
            ? BookCopy::where('item_id', $itemId)
                ->where('copy_status', 'AVAILABLE')
                ->count()
            : null;
    }

    public function addCopies(): void
    {
        $data = $this->form->getState();

        $numberOfCopies = (int) $data['number_of_copies'];

        DB::transaction(function () use ($data, $numberOfCopies) {
            $book = Book::where('item_id', $data['item_id'])
                ->lockForUpdate()
                ->firstOrFail();

            for ($i = 0; $i < $numberOfCopies; $i++) {
                $copy = BookCopy::create([
                    'item_id' => $book->item_id,
                    'copy_status' => 'AVAILABLE',
                    'date_added' => now(),
                ]);

                \App\Models\BookInventoryHistory::create([
                    'copy_id' => $copy->copy_id,
                    'item_id' => $book->item_id,
                    'activity_type' => 'BOOK_ADDED',
                    'description' => 'New book copy added to library inventory.',
                    'activity_date' => now(),
                ]);
            }
        });

        $this->form->fill([
            'item_id' => $data['item_id'],
            'number_of_copies' => null,
        ]);

        $this->loadCopyCounts();

        Notification::make()
            ->title('Book copies added successfully')
            ->success()
            ->send();
    }
}
