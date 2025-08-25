<?php

namespace App\Filament\Resources\HeroSlides\Schemas;

use Filament\Forms\Components\DateTimePicker; 
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class HeroSlideForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Main')
                ->schema([
                    Grid::make(2)->schema([
                        TextInput::make('title')
                            ->label('Title')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('button_label')
                            ->label('Button Label')
                            ->maxLength(80),
                    ]),

                    Textarea::make('desc')
                        ->label('Description')
                        ->rows(3)
                        ->columnSpanFull(),

                    Grid::make(3)->schema([
                        Select::make('icon_name')
                            ->label('Icon')
                            ->options([
                                'lightbulb' => 'Lightbulb',
                                'heart'     => 'Heart',
                                'comments'  => 'Comments',
                                'megaphone' => 'Megaphone',
                                'bolt'      => 'Bolt',
                                'star'      => 'Star',
                            ])
                            ->searchable(),

                        Select::make('gradient_key')
                            ->label('Gradient')
                            ->options([
                                'sunrise'   => 'Sunrise',
                                'ocean'     => 'Ocean',
                                'forest'    => 'Forest',
                                'flamingo'  => 'Flamingo',
                                'night'     => 'Night',
                            ])
                            ->searchable(),

                        TextInput::make('sort_order')
                            ->numeric()
                            ->default(0)
                            ->minValue(0)
                            ->label('Sort Order'),
                    ]),
                ]),

            Section::make('Scheduling')
                ->schema([
                    Grid::make(2)->schema([
                        DateTimePicker::make('starts_at')
                            ->label('Starts At')
                            ->seconds(false),

                        DateTimePicker::make('ends_at')
                            ->label('Ends At')
                            ->seconds(false),
                    ]),
                ])
                ->collapsed(),

            Section::make('Link')
                ->schema([
                    Grid::make(2)->schema([
                        TextInput::make('link_url')
                            ->label('URL')
                            ->url()
                            ->maxLength(2048),

                        Select::make('link_target')
                            ->label('Target')
                            ->options([
                                '_self'  => 'Same tab',
                                '_blank' => 'New tab',
                            ])
                            ->default('_self'),
                    ]),
                ])
                ->collapsed(),

            Section::make('Flags')
                ->schema([
                    Toggle::make('is_active')
                        ->label('Active')
                        ->default(true),
                ]),
        ]);
    }
}
