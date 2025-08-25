<?php

namespace App\Filament\Resources\HeroSlides;

use App\Filament\Resources\HeroSlides\Pages\CreateHeroSlide;
use App\Filament\Resources\HeroSlides\Pages\EditHeroSlide;
use App\Filament\Resources\HeroSlides\Pages\ListHeroSlides;
use App\Filament\Resources\HeroSlides\Pages\ViewHeroSlide;
use App\Filament\Resources\HeroSlides\Schemas\HeroSlideForm;
use App\Filament\Resources\HeroSlides\Schemas\HeroSlideInfolist;
use App\Filament\Resources\HeroSlides\Tables\HeroSlidesTable;
use App\Models\HeroSlide;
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

class HeroSlideResource extends Resource
{
    protected static ?string $model = HeroSlide::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-megaphone';
    protected static string|UnitEnum|null $navigationGroup = 'CMS';
    protected static ?string $recordTitleAttribute = 'title';
    protected static ?SubNavigationPosition $subNavigationPosition = SubNavigationPosition::Top;

    public static function getNavigationSort(): ?int
    {
        return 0;
    }

    public static function getModelLabel(): string
    {
        return 'Hero Slide';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Hero Slides';
    }

    /** شارة بعدد السلايدات الفعّالة حالياً (بناءً على scopeActive) */
    public static function getNavigationBadge(): ?string
    {
        $count = static::getModel()::active()->count();
        return $count ? (string) $count : null;
    }

   
    /** تحسين البحث العام */
    public static function getGloballySearchableAttributes(): array
    {
        return ['title', 'desc', 'button_label', 'icon_name', 'gradient_key', 'link_url'];
    }

    public static function getGlobalSearchResultTitle(Model $record): string|Htmlable
    {
        return (string) ($record->title ?? 'Untitled');
    }

    public static function getGlobalSearchResultDetails(Model $record): array
    {
        return array_filter([
            'Icon'        => $record->icon_name,
            'Gradient'    => $record->gradient_key,
            'Active'      => $record->is_active ? 'Yes' : 'No',
            'Starts'      => optional($record->starts_at)->format('Y-m-d H:i'),
            'Ends'        => optional($record->ends_at)->format('Y-m-d H:i'),
            'Sort Order'  => $record->sort_order,
        ]);
    }

    public static function form(Schema $schema): Schema
    {
        return HeroSlideForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return HeroSlideInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return HeroSlidesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            // RelationManagers إن وُجدت
        ];
    }

    public static function getPages(): array
    {
        return [
            'index'  => ListHeroSlides::route('/'),
            'create' => CreateHeroSlide::route('/create'),
            'view'   => ViewHeroSlide::route('/{record}'),
            'edit'   => EditHeroSlide::route('/{record}/edit'),
        ];
    }
}
