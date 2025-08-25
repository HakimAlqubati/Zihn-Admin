<?php

namespace App\Filament\Resources\Specialists\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class SpecialistsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->columns([
                ImageColumn::make('photo')
                    ->label('')
                    ->circular()
                    ->size(44),

                TextColumn::make('name')
                    ->label('Name')
                    ->searchable()
                    ->sortable()
                    ->limit(40),

                TextColumn::make('specialty')
                    ->label('Specialty')
                    ->searchable()
                    ->limit(40),

                TextColumn::make('phone')
                    ->label('Phone')
                    ->url(fn ($record) => $record->phone ? 'tel:' . $record->phone : null, true)
                    ->copyable()
                    ->copyMessage('Phone copied')
                    ->toggleable(),

                TextColumn::make('whatsapp')
                    ->label('WhatsApp')
                    ->url(fn ($record) => $record->whatsapp ? 'https://wa.me/' . ltrim($record->whatsapp, '+') : null, true)
                    ->copyable()
                    ->copyMessage('WhatsApp copied')
                    ->toggleable(),

                // عدّادات سريعة
                TextColumn::make('schedules_count')
                    ->counts('schedules')
                    ->label('Schedules')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('appointments_count')
                    ->counts('appointments')
                    ->label('Appointments')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('is_active')
                    ->label('Active')
                    ->badge()
                    ->formatStateUsing(fn ($s) => $s ? 'Yes' : 'No')
                    ->colors([
                        'success' => fn ($s) => $s === true,
                        'danger'  => fn ($s) => $s === false,
                    ]),

                TextColumn::make('sort_order')
                    ->label('Order')
                    ->numeric()
                    ->sortable(),

                TextColumn::make('created_at')
                    ->dateTime('Y-m-d')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at')
                    ->dateTime('Y-m-d')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Filter::make('active')
                    ->label('Active only')
                    ->query(fn (Builder $q) => $q->where('is_active', true)),

                Filter::make('has_schedules')
                    ->label('Has Schedules')
                    ->query(fn (Builder $q) => $q->has('schedules')),

                Filter::make('has_appointments')
                    ->label('Has Appointments')
                    ->query(fn (Builder $q) => $q->has('appointments')),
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
