<?php

namespace App\Filament\Resources\Advantages\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;

class AdvantageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required()
                    ->label('Judul Keunggulan'),
                Textarea::make('description')
                    ->required()
                    ->label('Deskripsi'),
            ]);
    }
}
