<?php

namespace App\Filament\Resources\LibraryUsers\Pages;

use App\Filament\Resources\LibraryUsers\LibraryUserResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditLibraryUser extends EditRecord
{
    protected static string $resource = LibraryUserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
