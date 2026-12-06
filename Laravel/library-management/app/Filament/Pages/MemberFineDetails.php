<?php

namespace App\Filament\Pages;

use App\Filament\Clusters\Fees\FeesCluster;
use App\Models\LibraryUser;
use App\Models\Fee;
use Filament\Pages\Page;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;

class MemberFineDetails extends Page implements HasTable
{
    use InteractsWithTable;

    protected static ?string $cluster = FeesCluster::class;

    protected static ?string $slug = 'member-fine-details/{record}';

    protected string $view = 'filament.pages.member-fine-details';
    
    protected static bool $shouldRegisterNavigation = false;

    public LibraryUser $member;

    public function mount(int|string $record): void
    {
        $this->member = LibraryUser::findOrFail($record);
    }

    public function getTitle(): string
    {
        return 'Fine Details - ' . $this->member->user_name;
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Fee::query()
                    ->where('fee.user_id', $this->member->user_id)
                    ->leftJoin(
                        'borrowing',
                        'fee.borrowing_id',
                        '=',
                        'borrowing.borrowing_id'
                    )
                    ->leftJoin(
                        'book',
                        'borrowing.item_id',
                        '=',
                        'book.item_id'
                    )
                    ->select([
                        'fee.*',
                        'book.title as book_title',
                    ])
            )
            ->columns([
                TextColumn::make('fee_id')
                    ->label('Fine ID')
                    ->sortable(),

                TextColumn::make('book_title')
                    ->label('Book')
                    ->placeholder('—')
                    ->searchable(),

                TextColumn::make('fee_type')
                    ->label('Fine Type')
                    ->badge()
                    ->color(fn (string $state): string =>
                        $state === 'LATE' ? 'warning' : 'danger'
                    ),

                TextColumn::make('amount')
                    ->label('Amount')
                    ->prefix('₹ ')
                    ->numeric(decimalPlaces: 2)
                    ->sortable(),

                TextColumn::make('fee_date')
                    ->label('Fine Date')
                    ->date('d M Y')
                    ->sortable(),

                TextColumn::make('paid')
                    ->label('Payment Status')
                    ->badge()
                    ->formatStateUsing(fn ($state) =>
                        $state ? 'Paid' : 'Unpaid'
                    )
                    ->color(fn ($state): string =>
                        $state ? 'success' : 'warning'
                    ),

                TextColumn::make('payment_date')
                    ->label('Payment Date')
                    ->date('d M Y')
                    ->placeholder('Not paid'),
            ])
            ->defaultSort('fee_date', 'desc')
            ->striped();
    }
}
