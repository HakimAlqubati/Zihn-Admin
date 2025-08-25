<?php

namespace App\Filament\Resources\Testimonials\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class TestimonialsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->columns([
                ImageColumn::make('avatar')
                    ->label('')
                    ->circular()
                    ->size(40),

                TextColumn::make('author_name')
                    ->label('Author')
                    ->searchable()
                    ->sortable()
                    ->limit(40),

                TextColumn::make('author_title')
                    ->label('Title')
                    ->searchable()
                    ->toggleable()
                    ->limit(40),

                // نجوم التقييم
                IconColumn::make('rating')
                    ->label('Rating')
                    ->icon(fn ($state) => 'heroicon-o-star')
                    ->size(16)
                    ->color(fn ($state) => match (true) {
                        $state >= 4 => 'success',
                        $state == 3 => 'warning',
                        default     => 'danger',
                    })
                    ->tooltip(fn ($state) => "{$state}/5")
                    ->extraAttributes(['style' => 'letter-spacing:2px'])
                    ->getStateUsing(fn ($record) => str_repeat('★', (int) $record->rating)) // للتلوين فقط؛ عرض بصري
                    ->toggleable(),

                TextColumn::make('rating')
                    ->label('Score')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('is_visible')
                    ->label('Visible')
                    ->formatStateUsing(fn ($s) => $s ? 'Yes' : 'No')
                    ->badge()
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
                Filter::make('visible')
                    ->label('Visible only')
                    ->query(fn (Builder $q) => $q->where('is_visible', true)),

                Filter::make('high_rating')
                    ->label('Rating ≥ 4')
                    ->query(fn (Builder $q) => $q->where('rating', '>=', 4)),

                Filter::make('hidden')
                    ->label('Hidden only')
                    ->query(fn (Builder $q) => $q->where('is_visible', false)),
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
