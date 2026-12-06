<?php

namespace App\Filament\Resources\LibraryUsers\Pages;

use App\Filament\Resources\LibraryUsers\LibraryUserResource;
use Filament\Resources\Pages\CreateRecord;

class CreateLibraryUser extends CreateRecord
{
    protected static string $resource = LibraryUserResource::class;

    protected function getFormActions(): array
    {
        return [
            $this->getCreateFormAction(),
            $this->getCancelFormAction(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
