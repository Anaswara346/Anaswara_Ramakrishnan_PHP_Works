<?php

namespace App\Filament\Resources\LibraryUsers\Schemas;

use App\Models\UserCategory;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class LibraryUserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('user_name')
                    ->label('Member Name')
                    ->required()
                    ->maxLength(150),

                TextInput::make('email')
                    ->label('Email')
                    ->email()
                    ->required()
                    ->regex('/^[A-Za-z0-9._%+-]+@[A-Za-z0-9-]+(?:\.[A-Za-z0-9-]+)+$/')
                    ->unique(table: 'library_user', column: 'email', ignoreRecord: true)
                    ->maxLength(150)
                    ->validationMessages([
                        'email' => 'Please enter a valid email address.',
                        'regex' => 'Email must contain a valid domain extension, such as gmail.com.',
                        'unique' => 'This email address is already registered.',
                    ]),

                TextInput::make('phone')
                    ->label('Phone')
                    ->tel()
                    ->required()
                    ->regex('/^[6-9][0-9]{9}$/')
                    ->unique(table: 'library_user', column: 'phone', ignoreRecord: true)
                    ->maxLength(10)
                    ->validationMessages([
                        'regex' => 'Enter a valid 10-digit mobile number.',
                        'unique' => 'This phone number is already registered.',
                    ]),

                Select::make('category_id')
                    ->label('Member Category')
                    ->options(
                        UserCategory::pluck('category_name', 'category_id')
                    )
                    ->searchable()
                    ->required(),

                Select::make('account_status')
                    ->label('Account Status')
                    ->options([
                        'ACTIVE' => 'Active',
                        'INACTIVE' => 'Inactive',
                        // 'SUSPENDED' => 'Suspended',
                    ])
                    ->default('ACTIVE')
                    ->required(),
            ]);
    }
}
