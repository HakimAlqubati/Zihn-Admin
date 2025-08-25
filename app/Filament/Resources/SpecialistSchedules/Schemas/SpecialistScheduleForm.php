<?php

namespace App\Filament\Resources\SpecialistSchedules\Schemas;

use App\Filament\Resources\SpecialistSchedules\SpecialistScheduleResource; 
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SpecialistScheduleForm
{
    public static function configure(Schema $schema): Schema
    {
        $days = SpecialistScheduleResource::weekdayLabels();

        return $schema->components([
            Section::make('Main')
                ->schema([
                    Grid::make(3)->schema([
                        Select::make('specialist_id')
                            ->relationship('specialist', 'name')
                            ->label('Specialist')
                            ->searchable()
                            ->preload()
                            ->required(),

                        Select::make('weekday')
                            ->label('Weekday')
                            ->options($days)
                            ->required(),

                        Toggle::make('is_active')
                            ->label('Active')
                            ->default(true),
                    ]),

                    Grid::make(3)->schema([
                        TimePicker::make('start_time')
                            ->label('Start Time')
                            ->seconds(false)
                            ->required(),

                        TimePicker::make('end_time')
                            ->label('End Time')
                            ->seconds(false)
                            ->required()
                            ->rule('after:start_time'),

                        TextInput::make('slot_minutes')
                            ->label('Slot (minutes)')
                            ->numeric()
                            ->minValue(5)
                            ->maxValue(240)
                            ->step(5)
                            ->default(30)
                            ->required(),
                    ]),
                ]),
        ]);
    }
}
