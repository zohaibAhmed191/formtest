<?php

namespace App\Filament\Resources\Messages\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Hidden;
use EduardoRibeiroDev\FilamentLeaflet\Fields\MapPicker;
use EduardoRibeiroDev\FilamentLeaflet\Enums\TileLayer;

class MessageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Textarea::make('body')
                ->label('Message')
                ->required()
                ->columnSpanFull(),

            // 🗺 Correct Map Field
            MapPicker::make('location')
                ->label('Location')
                ->height(300)
                ->center(24.8607, 67.0011) // Karachi example
                ->zoom(10)
                ->live()
                ->latitudeFieldName('latitude')
                ->longitudeFieldName('longitude')
                ->columnSpanFull(),

            Hidden::make('latitude'),
            Hidden::make('longitude'),

        ]);
    }
}
