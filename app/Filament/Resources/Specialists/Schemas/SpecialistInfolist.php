<?php

namespace App\Filament\Resources\Specialists\Schemas;
 
use Filament\Infolists\Components\ImageEntry; 
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SpecialistInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Overview')
                ->schema([
                    Grid::make(3)->schema([
                        ImageEntry::make('photo')->circular()->height(96),
                        TextEntry::make('name')->label('Name'),
                        TextEntry::make('specialty')->label('Specialty'),
                    ]),
                    TextEntry::make('bio')->label('Bio')->columnSpanFull(),
                ]),

            Section::make('Contact & Flags')
                ->schema([
                    Grid::make(3)->schema([
                        TextEntry::make('phone')->label('Phone'),
                        TextEntry::make('whatsapp')->label('WhatsApp'),
                        TextEntry::make('is_active')->label('Active')
                            ->formatStateUsing(fn ($s) => $s ? 'Yes' : 'No'),
                    ]),
                ]),

            Section::make('Relations')
                ->schema([
                    Grid::make(2)->schema([
                        TextEntry::make('schedules_count')->label('Schedules')->counts('schedules'),
                        TextEntry::make('appointments_count')->label('Appointments')->counts('appointments'),
                    ]),
                ]),
        ]);
    }
}
