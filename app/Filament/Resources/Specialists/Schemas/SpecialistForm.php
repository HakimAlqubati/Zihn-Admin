<?php

namespace App\Filament\Resources\Specialists\Schemas;

use Filament\Forms\Components\FileUpload; 
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SpecialistForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Main')
                ->schema([
                    Grid::make(2)->schema([
                        TextInput::make('name')
                            ->label('Name')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('specialty')
                            ->label('Specialty')
                            ->required()
                            ->maxLength(255),
                    ]),

                    Textarea::make('bio')
                        ->label('Bio')
                        ->rows(4)
                        ->columnSpanFull(),
                ]),

            Section::make('Photo')
                ->schema([
                    FileUpload::make('photo')
                        ->image()
                        ->imageEditor()
                        ->directory('specialists/photos')
                        ->visibility('public')
                        ->imagePreviewHeight('180')
                        ->downloadable()
                        ->openable(),
                ])
                ->collapsed(),

            Section::make('Contact')
                ->schema([
                    Grid::make(2)->schema([
                        TextInput::make('phone')
                            ->label('Phone')
                            ->tel()
                            ->maxLength(30)
                            ->helperText('e.g. +9677xxxxxxx'),

                        TextInput::make('whatsapp')
                            ->label('WhatsApp')
                            ->tel()
                            ->maxLength(30)
                            ->helperText('e.g. +9677xxxxxxx'),
                    ]),
                ])
                ->collapsed(),

            Section::make('Flags & Order')
                ->schema([
                    Grid::make(3)->schema([
                        Toggle::make('is_active')
                            ->label('Active')
                            ->default(true),

                        TextInput::make('sort_order')
                            ->label('Sort Order')
                            ->numeric()
                            ->default(0)
                            ->minValue(0),
                    ]),
                ]),
        ]);
    }
}
