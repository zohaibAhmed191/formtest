<?php

namespace App\Filament\Resources\Topics\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Hidden;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;

class TopicForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')
                ->label('Topic Title')
                ->required()
                ->maxLength(255)
                ->columnSpanFull(),

            Hidden::make('user_id')
                ->default(fn () => Auth::id()),
        ]);
    }
}
