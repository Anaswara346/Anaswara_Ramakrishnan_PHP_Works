<?php

namespace App\Filament\Pages;

use App\Filament\Clusters\Fees\FeesCluster;
use App\Models\LibraryUser;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;

use App\Filament\Pages\MemberFineDetails;
use Filament\Actions\Action;

class MemberFineReport extends Page implements HasTable
{
    use InteractsWithTable;

    protected static ?string $cluster = FeesCluster::class;

    protected static string|\BackedEnum|null $navigationIcon =
        Heroicon::OutlinedChartBar;

    protected static ?string $navigationLabel = 'Member-wise Fine Report';

    protected static ?int $navigationSort = 2;

    protected string $view = 'filament.pages.member-fine-report';

   
    public function table(Table $table): Table
    {
        return $table
            ->query(
                LibraryUser::query()
                    ->leftJoin(
                        'fee',
                        'library_user.user_id',
                        '=',
                        'fee.user_id'
                    )
                    ->select([
                        'library_user.user_id',
                        'library_user.user_name',
                    ])
                    ->selectRaw('COUNT(fee.fee_id) AS fine_count')
                    ->selectRaw(
                        'COALESCE(SUM(fee.amount), 0) AS total_fines'
                    )
                    ->selectRaw(
                        'COALESCE(SUM(CASE WHEN fee.paid = 1 THEN fee.amount ELSE 0 END), 0) AS paid_amount'
                    )
                    ->selectRaw(
                        'COALESCE(SUM(CASE WHEN fee.paid = 0 THEN fee.amount ELSE 0 END), 0) AS unpaid_amount'
                    )
                    ->groupBy(
                        'library_user.user_id',
                        'library_user.user_name'
                    )
            )
            ->columns([
                TextColumn::make('user_id')
                    ->label('Member ID')
                    ->sortable(),

                TextColumn::make('user_name')
                    ->label('Member Name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('fine_count')
                    ->label('Number of Fines')
                    ->numeric()
                    ->sortable(),

                TextColumn::make('total_fines')
                    ->label('Total Fines')
                    ->prefix('₹ ')
                    ->numeric(decimalPlaces: 2)
                    ->sortable(),

                TextColumn::make('paid_amount')
                    ->label('Paid Amount')
                    ->prefix('₹ ')
                    ->numeric(decimalPlaces: 2)
                    ->sortable(),

                TextColumn::make('unpaid_amount')
                    ->label('Unpaid Amount')
                    ->prefix('₹ ')
                    ->numeric(decimalPlaces: 2)
                    ->sortable(),
            ])
            ->recordActions([
                \Filament\Actions\Action::make('viewDetails')
                    ->label('View Details')
                    ->icon('heroicon-o-eye')
                    ->url(fn (LibraryUser $record): string =>
                        MemberFineDetails::getUrl([
                            'record' => $record->user_id,
                        ])
                    ),
            ])
            ->defaultSort('total_fines', 'desc')
            ->striped();
    }

}
