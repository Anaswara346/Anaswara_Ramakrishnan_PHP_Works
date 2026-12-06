<?php

namespace App\Filament\Resources\LibraryUsers;

use App\Filament\Resources\LibraryUsers\Pages\CreateLibraryUser;
use App\Filament\Resources\LibraryUsers\Pages\EditLibraryUser;
use App\Filament\Resources\LibraryUsers\Pages\ListLibraryUsers;
use App\Filament\Resources\LibraryUsers\Schemas\LibraryUserForm;
use App\Filament\Resources\LibraryUsers\Tables\LibraryUsersTable;
use App\Models\LibraryUser;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;


use App\Filament\Resources\LibraryUsers\Pages\ViewBorrowingHistory;
use App\Filament\Resources\LibraryUsers\RelationManagers\BorrowingsRelationManager;

class LibraryUserResource extends Resource
{
    protected static ?string $model = LibraryUser::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUsers;

    protected static ?string $recordTitleAttribute = 'user_name';

    public static function form(Schema $schema): Schema
    {
        return LibraryUserForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return LibraryUsersTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListLibraryUsers::route('/'),
            'create' => CreateLibraryUser::route('/create'),
            'edit' => EditLibraryUser::route('/{record}/edit'),
            'history' => ViewBorrowingHistory::route('/{record}/history'),
        ];
    }

    public static function getRelations(): array
    {
        return [
            // BorrowingsRelationManager::class,
        ];
    }
}
