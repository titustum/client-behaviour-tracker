<?php

namespace App\Filament\Resources\Assignments\Schemas;

use App\Models\User;
use App\Models\Client;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class AssignmentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Assignment Details')
                ->columns(2)
                ->columnSpanFull()
                ->schema([
                    Select::make('user_id')
                        ->label('Support Staff')
                        ->required()
                        ->searchable()
                        ->options(
                            User::where('role', 'staff')->pluck('name', 'id')
                        ),

                    Select::make('client_id')
                        ->label('Client')
                        ->required()
                        ->searchable()
                        ->options(
                            Client::where('active', true)->pluck('name', 'id')
                        ),
                ]),
        ]);
    }
}
