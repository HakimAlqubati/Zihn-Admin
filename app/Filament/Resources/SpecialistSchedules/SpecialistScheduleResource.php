<?php

namespace App\Filament\Resources\SpecialistSchedules;

use App\Filament\Resources\SpecialistSchedules\Pages\CreateSpecialistSchedule;
use App\Filament\Resources\SpecialistSchedules\Pages\EditSpecialistSchedule;
use App\Filament\Resources\SpecialistSchedules\Pages\ListSpecialistSchedules;
use App\Filament\Resources\SpecialistSchedules\Pages\ViewSpecialistSchedule;
use App\Filament\Resources\SpecialistSchedules\Schemas\SpecialistScheduleForm;
use App\Filament\Resources\SpecialistSchedules\Schemas\SpecialistScheduleInfolist;
use App\Filament\Resources\SpecialistSchedules\Tables\SpecialistSchedulesTable;
use App\Models\SpecialistSchedule;
use BackedEnum;
use Filament\Pages\Enums\SubNavigationPosition;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Colors\Color;
use Filament\Tables\Table;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

class SpecialistScheduleResource extends Resource
{
    protected static ?string $model = SpecialistSchedule::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-calendar-days';
    protected static string|UnitEnum|null $navigationGroup = 'Clinic';
    protected static ?string $recordTitleAttribute = 'id';
    protected static ?SubNavigationPosition $subNavigationPosition = SubNavigationPosition::Top;

    public static function getNavigationSort(): ?int
    {
        return 4;
    }

    public static function getModelLabel(): string
    {
        return 'Schedule';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Schedules';
    }

    /** شارة بعدد الجداول المفعّلة */
    public static function getNavigationBadge(): ?string
    {
        $count = static::getModel()::query()->where('is_active', true)->count();
        return $count ? (string) $count : null;
    }
 
    /** تحسين البحث العام */
    public static function getGloballySearchableAttributes(): array
    {
        return ['weekday', 'start_time', 'end_time', 'slot_minutes'];
    }

    public static function getGlobalSearchResultTitle(Model $record): string|Htmlable
    {
        $name = optional($record->specialist)->name ?? 'Unknown';
        return "{$name} — {$record->start_time}→{$record->end_time}";
    }

    public static function getGlobalSearchResultDetails(Model $record): array
    {
        $days = self::weekdayLabels();
        return array_filter([
            'Specialist'   => optional($record->specialist)->name,
            'Weekday'      => $days[$record->weekday] ?? (string) $record->weekday,
            'Slot Minutes' => $record->slot_minutes ? "{$record->slot_minutes}m" : null,
            'Active'       => $record->is_active ? 'Yes' : 'No',
        ]);
    }

    /** مخزن تسميات الأيام */
    public static function weekdayLabels(): array
    {
        return [
            0 => 'Sunday',
            1 => 'Monday',
            2 => 'Tuesday',
            3 => 'Wednesday',
            4 => 'Thursday',
            5 => 'Friday',
            6 => 'Saturday',
        ];
    }

    public static function form(Schema $schema): Schema
    {
        return SpecialistScheduleForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return SpecialistScheduleInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SpecialistSchedulesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            // RelationManagers لو احتجت
        ];
    }

    public static function getPages(): array
    {
        return [
            'index'  => ListSpecialistSchedules::route('/'),
            'create' => CreateSpecialistSchedule::route('/create'),
            'view'   => ViewSpecialistSchedule::route('/{record}'),
            'edit'   => EditSpecialistSchedule::route('/{record}/edit'),
        ];
    }
}
