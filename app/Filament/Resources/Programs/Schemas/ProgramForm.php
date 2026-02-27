<?php

namespace App\Filament\Resources\Programs\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;

class ProgramForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required()
                    ->label('Nama Program / Layanan'),
                Select::make('kategori')
                    ->required()
                    ->options([
                        'Pendidikan' => 'Pendidikan',
                        'Layanan Ekstrakurikuler' => 'Layanan Ekstrakurikuler',
                        'Layanan Bimbingan' => 'Layanan Bimbingan',
                        'Layanan Umum' => 'Layanan Umum',
                    ])
                    ->label('Kategori'),
                Textarea::make('description')
                    ->required()
                    ->label('Deskripsi Singkat (1–2 kalimat)'),
                Textarea::make('deskripsi_panjang')
                    ->required()
                    ->label('Deskripsi Panjang / Selengkapnya'),
            ]);
    }
}
