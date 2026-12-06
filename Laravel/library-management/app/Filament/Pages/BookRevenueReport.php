<?php

namespace App\Filament\Pages;

use App\Filament\Clusters\Fees\FeesCluster;
use App\Models\BookCopy;
use Filament\Pages\Page;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Concerns\InteractsWithTable;
use BackedEnum;
use Filament\Support\Icons\Heroicon;

class BookRevenueReport extends Page implements HasTable
{
    use InteractsWithTable;

    protected static ?string $cluster = FeesCluster::class;

    protected static string|BackedEnum|null $navigationIcon =
        Heroicon::OutlinedBanknotes;

    protected static ?string $navigationLabel = 'Book-wise Revenue';

    protected static ?int $navigationSort = 3;

    protected string $view = 'filament.pages.book-revenue-report';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                BookCopy::query()
                    ->leftJoin(
                        'book',
                        'book_copy.item_id',
                        '=',
                        'book.item_id'
                    )
                    ->leftJoin(
                        'borrowing',
                        'book_copy.copy_id',
                        '=',
                        'borrowing.copy_id'
                    )
                    ->leftJoin(
                        'fee',
                        'borrowing.borrowing_id',
                        '=',
                        'fee.borrowing_id'
                    )
                    ->select([
                        'book_copy.copy_id',
                        'book_copy.item_id',
                        'book.title',
                    ])
                    ->selectRaw("
                        COALESCE(SUM(
                            CASE
                                WHEN fee.fee_type = 'LATE'
                                AND fee.paid = 1
                                THEN fee.amount
                                ELSE 0
                            END
                        ), 0) AS paid_late_fees
                    ")
                    ->selectRaw("
                        COALESCE(SUM(
                            CASE
                                WHEN fee.fee_type = 'LOST'
                                AND fee.paid = 1
                                THEN fee.amount
                                ELSE 0
                            END
                        ), 0) AS paid_lost_fees
                    ")
                    ->selectRaw("
                        COALESCE(SUM(
                            CASE
                                WHEN fee.paid = 1
                                THEN fee.amount
                                ELSE 0
                            END
                        ), 0) AS total_paid
                    ")
                    ->groupBy(
                        'book_copy.copy_id',
                        'book_copy.item_id',
                        'book.title'
                    )
            )
            ->columns([
                TextColumn::make('copy_id')
                    ->label('Book ID')
                    ->sortable(),

                TextColumn::make('title')
                    ->label('Book Name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('paid_late_fees')
                    ->label('Late Fee Collected')
                    ->formatStateUsing(
                        fn ($state) => '₹ ' . number_format((float) $state, 2)
                    ),

                TextColumn::make('paid_lost_fees')
                    ->label('Lost Fee Collected')
                    ->formatStateUsing(
                        fn ($state) => '₹ ' . number_format((float) $state, 2)
                    ),

                TextColumn::make('total_paid')
                    ->label('Total Revenue')
                    ->weight('semibold')
                    ->color('success')
                    ->formatStateUsing(
                        fn ($state) => '₹ ' . number_format((float) $state, 2)
                    )
                    ->sortable(),
            ])
            ->defaultSort('total_paid', 'desc')
            ->striped();
    }
}
