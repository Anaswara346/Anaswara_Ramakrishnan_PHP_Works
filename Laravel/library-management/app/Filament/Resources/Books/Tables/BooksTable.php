<?php

namespace App\Filament\Resources\Books\Tables;

use App\Filament\Resources\Books\BookResource;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Filters\SelectFilter;

class BooksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('copy_id')
                    ->label('Book ID')
                    ->sortable(),

                TextColumn::make('book.title')
                    ->label('Book Name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('book.publication_year')
                    ->label('Publication Year')
                    ->sortable(),

                TextColumn::make('book.isbn')
                    ->label('ISBN')
                    ->searchable(),

                TextColumn::make('book.physical_format')
                    ->label('Physical Format'),

                TextColumn::make('book.genre.genre_name')
                    ->label('Genre'),

                TextColumn::make('book.authors.author_name')
                    ->label('Author')
                    ->listWithLineBreaks(),

                TextColumn::make('book.price')
                    ->label('Price')
                    ->money('INR'),

                TextColumn::make('copy_status')
                    ->label('Status')
                    ->badge(),

                TextColumn::make('date_added')
                    ->label('Date Added')
                    ->date(),

                    
            ])
             ->filters([
                SelectFilter::make('genre_id')
                ->label('Genre')
                ->options(\App\Models\Genre::pluck('genre_name', 'genre_id'))
                ->query(function ($query, array $data) {
                    if (filled($data['value'] ?? null)) {
                        $query->whereHas('book', function ($bookQuery) use ($data) {
                            $bookQuery->where('genre_id', $data['value']);
                        });
                    }
                }),
        
                SelectFilter::make('copy_status') 
                    ->label('Status') 
                    ->options([
                        'AVAILABLE' => 'Available',
                        'BORROWED' => 'Borrowed',
                        'LOST' => 'Lost',
                    ]),
            ])
            ->recordActions([

                Action::make('history')
                        ->label('View History')
                        ->icon('heroicon-o-clock')
                        ->color('gray')
                        ->url(fn ($record): string => BookResource::getUrl('history', [
                            'record' => $record->copy_id,
                    ])),
                    
                Action::make('edit')
                    ->label('Edit Book')
                    ->icon('heroicon-o-pencil')
                    ->url(fn ($record) => BookResource::getUrl('edit', [
                        'record' => $record->item_id,
                    ])),
                    
            ]);

           
    }
}
