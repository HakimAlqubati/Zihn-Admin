<?php

namespace App\Filament\Resources\Testimonials\Schemas;

use Filament\Infolists\Components\ImageEntry; 
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class TestimonialInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Overview')
                ->schema([
                    Grid::make(3)->schema([
                        ImageEntry::make('avatar')->circular()->height(80),
                        TextEntry::make('author_name')->label('Author')->columnSpan(1),
                        TextEntry::make('author_title')->label('Title')->columnSpan(1),
                    ]),
                    TextEntry::make('content')->label('Content')->columnSpanFull(),
                ]),

            Section::make('Details')
                ->schema([
                    Grid::make(3)->schema([
                        TextEntry::make('rating')->label('Rating'),
                        TextEntry::make('is_visible')->label('Visible')->formatStateUsing(fn ($s) => $s ? 'Yes' : 'No'),
                        TextEntry::make('sort_order')->label('Order'),
                    ]),
                ]),
        ]);
    }
}
