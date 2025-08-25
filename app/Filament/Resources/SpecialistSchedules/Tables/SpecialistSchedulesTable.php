<?php

namespace App\Filament\Resources\SpecialistSchedules\Tables;

use App\Filament\Resources\SpecialistSchedules\SpecialistScheduleResource;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class SpecialistSchedulesTable
{
    public static function configure(Table $table): Table
    {
        $days = SpecialistScheduleResource::weekdayLabels();

        return $table
            ->defaultSort('specialist_id')
            ->columns([
                TextColumn::make('specialist.name')
                    ->label('Specialist')
                    ->searchable()
                    ->sortable()
                    ->limit(40),

                BadgeColumn::make('weekday')
                    ->label('Day')
                    ->formatStateUsing(fn ($s) => $days[$s] ?? (string) $s)
                    ->colors([
                        'info' => fn () => true,
                    ])
                    ->sortable(),

                TextColumn::make('start_time')
                    ->label('Start')
                    ->sortable(),

                TextColumn::make('end_time')
                    ->label('End')
                    ->sortable(),

                TextColumn::make('slot_minutes')
                    ->label('Slot (m)')
                    ->numeric()
                    ->sortable(),

                TextColumn::make('is_active')
                    ->label('Active')
                    ->badge()
                    ->formatStateUsing(fn ($s) => $s ? 'Yes' : 'No')
                    ->colors([
                        'success' => fn ($s) => $s === true,
                        'danger'  => fn ($s) => $s === false,
                    ]),
            ])
            ->filters([
                SelectFilter::make('specialist_id')
                    ->relationship('specialist', 'name')
                    ->label('Specialist'),

                SelectFilter::make('weekday')
                    ->label('Day')
                    ->options($days),

                Filter::make('active')
                    ->label('Active only')
                    ->query(fn (Builder $q) => $q->where('is_active', true)),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
