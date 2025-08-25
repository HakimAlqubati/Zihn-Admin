<?php

namespace App\Filament\Resources\HeroSlides\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class HeroSlidesTable
{
    public static function configure(Table $table): Table
    {
        return $table->striped()
            ->defaultSort('sort_order')
            ->columns([
                TextColumn::make('title')
                    ->label('Title')
                    ->searchable()
                    ->sortable()
                    ->limit(40),

                TextColumn::make('desc')
                    ->label('Description')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->limit(60)
                    ->wrap(),

                TextColumn::make('icon_name')
                    ->label('Icon')
                    ->badge()
                    ->color('info'),

                TextColumn::make('gradient_key')
                    ->label('Gradient')
                    ->badge()
                    ->color('warning'),

                BadgeColumn::make('is_active')
                    ->label('Active')
                    ->colors([
                        'success' => fn (bool $state) => $state === true,
                        'danger'  => fn (bool $state) => $state === false,
                    ])
                    ->formatStateUsing(fn ($state) => $state ? 'Yes' : 'No'),

                TextColumn::make('starts_at')
                    ->label('Starts')
                    ->dateTime('Y-m-d H:i')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('ends_at')
                    ->label('Ends')
                    ->dateTime('Y-m-d H:i')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('sort_order')
                    ->label('Order')
                    ->numeric()
                    ->sortable(),
            ])
            ->filters([
                Filter::make('active')
                    ->label('Active only')
                    ->query(fn (Builder $q) => $q->where('is_active', true)),

                Filter::make('running')
                    ->label('Running Now')
                    ->query(function (Builder $q) {
                        $now = now();
                        $q->where('is_active', true)
                          ->where(function ($q) use ($now) {
                              $q->whereNull('starts_at')->orWhere('starts_at', '<=', $now);
                          })
                          ->where(function ($q) use ($now) {
                              $q->whereNull('ends_at')->orWhere('ends_at', '>=', $now);
                          });
                    }),

                Filter::make('upcoming')
                    ->label('Upcoming (scheduled)')
                    ->query(function (Builder $q) {
                        $now = now();
                        $q->where('is_active', true)
                          ->whereNotNull('starts_at')
                          ->where('starts_at', '>', $now);
                    }),

                Filter::make('expired')
                    ->label('Expired')
                    ->query(function (Builder $q) {
                        $now = now();
                        $q->whereNotNull('ends_at')
                          ->where('ends_at', '<', $now);
                    }),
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
