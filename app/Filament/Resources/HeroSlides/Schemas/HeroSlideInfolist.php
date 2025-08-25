<?php

namespace App\Filament\Resources\HeroSlides\Schemas;
 
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class HeroSlideInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Overview')
                ->schema([
                    Grid::make(2)->schema([
                        TextEntry::make('title')->label('Title')->columnSpan(1),
                        TextEntry::make('button_label')->label('Button Label')->columnSpan(1),
                    ]),
                    TextEntry::make('desc')->label('Description')->columnSpanFull(),
                ]),

            Section::make('Display')
                ->schema([
                    Grid::make(3)->schema([
                        TextEntry::make('icon_name')->label('Icon'),
                        TextEntry::make('gradient_key')->label('Gradient'),
                        TextEntry::make('sort_order')->label('Order'),
                    ]),
                ]),

            Section::make('Scheduling')
                ->schema([
                    Grid::make(3)->schema([
                        TextEntry::make('is_active')->label('Active')->formatStateUsing(fn ($s) => $s ? 'Yes' : 'No'),
                        TextEntry::make('starts_at')->dateTime('Y-m-d H:i')->label('Starts'),
                        TextEntry::make('ends_at')->dateTime('Y-m-d H:i')->label('Ends'),
                    ]),
                ]),
        ]);
    }
}
