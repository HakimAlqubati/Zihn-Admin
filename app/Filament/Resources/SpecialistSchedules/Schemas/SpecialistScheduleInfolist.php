<?php

namespace App\Filament\Resources\SpecialistSchedules\Schemas;

use App\Filament\Resources\SpecialistSchedules\SpecialistScheduleResource; 
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SpecialistScheduleInfolist
{
    public static function configure(Schema $schema): Schema
    {
        $days = SpecialistScheduleResource::weekdayLabels();

        return $schema->components([
            Section::make('Overview')
                ->schema([
                    Grid::make(2)->schema([
                        TextEntry::make('specialist.name')->label('Specialist'),
                        TextEntry::make('weekday')->label('Day')
                            ->formatStateUsing(fn ($s) => $days[$s] ?? (string) $s),
                    ]),
                ]),

            Section::make('Timing')
                ->schema([
                    Grid::make(3)->schema([
                        TextEntry::make('start_time')->label('Start'),
                        TextEntry::make('end_time')->label('End'),
                        TextEntry::make('slot_minutes')->label('Slot (m)'),
                    ]),
                ]),

            Section::make('Flags')
                ->schema([
                    TextEntry::make('is_active')->label('Active')
                        ->formatStateUsing(fn ($s) => $s ? 'Yes' : 'No'),
                ]),
        ]);
    }
}
