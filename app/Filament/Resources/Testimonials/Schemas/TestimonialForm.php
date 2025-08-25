<?php

namespace App\Filament\Resources\Testimonials\Schemas;

use Filament\Forms\Components\FileUpload; 
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class TestimonialForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Main')
                ->schema([
                    Grid::make(2)->schema([
                        TextInput::make('author_name')
                            ->label('Author Name')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('author_title')
                            ->label('Author Title')
                            ->maxLength(255),
                    ]),

                    Textarea::make('content')
                        ->label('Content')
                        ->rows(4)
                        ->required()
                        ->columnSpanFull(),
                ]),

            Section::make('Avatar')
                ->schema([
                    FileUpload::make('avatar')
                        ->image()
                        ->imageEditor()
                        ->directory('testimonials/avatars')
                        ->visibility('public')
                        ->imagePreviewHeight('160')
                        ->downloadable()
                        ->openable(),
                ])
                ->collapsed(),

            Section::make('Visibility & Order')
                ->schema([
                    Grid::make(3)->schema([
                        Select::make('rating')
                            ->label('Rating')
                            ->options([
                                1 => '★☆☆☆☆',
                                2 => '★★☆☆☆',
                                3 => '★★★☆☆',
                                4 => '★★★★☆',
                                5 => '★★★★★',
                            ])
                            ->required()
                            ->default(5),

                        TextInput::make('sort_order')
                            ->label('Sort Order')
                            ->numeric()
                            ->default(0)
                            ->minValue(0),

                        Toggle::make('is_visible')
                            ->label('Visible')
                            ->default(true),
                    ]),
                ]),
        ]);
    }
}
