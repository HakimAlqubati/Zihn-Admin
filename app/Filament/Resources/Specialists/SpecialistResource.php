<?php

namespace App\Filament\Resources\Specialists;

use App\Filament\Resources\Specialists\Pages\CreateSpecialist;
use App\Filament\Resources\Specialists\Pages\EditSpecialist;
use App\Filament\Resources\Specialists\Pages\ListSpecialists;
use App\Filament\Resources\Specialists\Pages\ViewSpecialist;
use App\Filament\Resources\Specialists\Schemas\SpecialistForm;
use App\Filament\Resources\Specialists\Schemas\SpecialistInfolist;
use App\Filament\Resources\Specialists\Tables\SpecialistsTable;
use App\Models\Specialist;
use BackedEnum;
use Filament\Pages\Enums\SubNavigationPosition;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Colors\Color;
use Filament\Tables\Table;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

class SpecialistResource extends Resource
{
    protected static ?string $model = Specialist::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-user';
    protected static string|UnitEnum|null $navigationGroup = 'Clinic';
    protected static ?string $recordTitleAttribute = 'name';
    protected static ?SubNavigationPosition $subNavigationPosition = SubNavigationPosition::Top;

    public static function getNavigationSort(): ?int
    {
        return 3;
    }

    public static function getModelLabel(): string
    {
        return 'Specialist';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Specialists';
    }

    /** شارة بعدد المختصين المفعّلين */
    public static function getNavigationBadge(): ?string
    {
        $count = static::getModel()::query()->where('is_active', true)->count();
        return $count ? (string) $count : null;
    }

     
    /** تحسين البحث العام */
    public static function getGloballySearchableAttributes(): array
    {
        return ['name', 'specialty', 'bio', 'phone', 'whatsapp'];
    }

    public static function getGlobalSearchResultTitle(Model $record): string|Htmlable
    {
        return (string) ($record->name ?? 'Unnamed');
    }

    public static function getGlobalSearchResultDetails(Model $record): array
    {
        return array_filter([
            'Specialty' => $record->specialty,
            'Phone'     => $record->phone,
            'WhatsApp'  => $record->whatsapp,
            'Active'    => $record->is_active ? 'Yes' : 'No',
        ]);
    }

    public static function form(Schema $schema): Schema
    {
        return SpecialistForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return SpecialistInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SpecialistsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            // RelationManagers (لو حبيت تضيف إدارة للجداول/المواعيد لاحقًا)
        ];
    }

    public static function getPages(): array
    {
        return [
            'index'  => ListSpecialists::route('/'),
            'create' => CreateSpecialist::route('/create'),
            'view'   => ViewSpecialist::route('/{record}'),
            'edit'   => EditSpecialist::route('/{record}/edit'),
        ];
    }
}
