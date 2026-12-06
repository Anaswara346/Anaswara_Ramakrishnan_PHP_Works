<?php

namespace App\Filament\Resources\LibraryUsers\Pages;

use App\Filament\Resources\LibraryUsers\LibraryUserResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListLibraryUsers extends ListRecords
{
    protected static string $resource = LibraryUserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
