<?php

namespace App\Filament\Resources\Testimonials;

use App\Filament\Resources\Testimonials\Pages\CreateTestimonial;
use App\Filament\Resources\Testimonials\Pages\EditTestimonial;
use App\Filament\Resources\Testimonials\Pages\ListTestimonials;
use App\Filament\Resources\Testimonials\Pages\ViewTestimonial;
use App\Filament\Resources\Testimonials\Schemas\TestimonialForm;
use App\Filament\Resources\Testimonials\Schemas\TestimonialInfolist;
use App\Filament\Resources\Testimonials\Tables\TestimonialsTable;
use App\Models\Testimonial;
use BackedEnum;
use Filament\Pages\Enums\SubNavigationPosition;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Colors\Color;
use Filament\Tables\Table;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

class TestimonialResource extends Resource
{
    protected static ?string $model = Testimonial::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-chat-bubble-left-right';
    protected static string|UnitEnum|null $navigationGroup = 'CMS';
    protected static ?string $recordTitleAttribute = 'author_name';
    protected static ?SubNavigationPosition $subNavigationPosition = SubNavigationPosition::Top;

    public static function getNavigationSort(): ?int
    {
        return 2;
    }

    public static function getModelLabel(): string
    {
        return 'Testimonial';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Testimonials';
    }

    /** شارة بعدد العناصر الظاهرة الآن */
    public static function getNavigationBadge(): ?string
    {
        $count = static::getModel()::query()->where('is_visible', true)->count();
        return $count ? (string) $count : null;
    }

   
    /** تحسين البحث العام */
    public static function getGloballySearchableAttributes(): array
    {
        return ['author_name', 'author_title', 'content'];
    }

    public static function getGlobalSearchResultTitle(Model $record): string|Htmlable
    {
        return (string) ($record->author_name ?? 'Anonymous');
    }

    public static function getGlobalSearchResultDetails(Model $record): array
    {
        return array_filter([
            'Title'  => $record->author_title,
            'Rating' => $record->rating ? "{$record->rating}/5" : null,
            'Visible'=> $record->is_visible ? 'Yes' : 'No',
        ]);
    }

    public static function form(Schema $schema): Schema
    {
        return TestimonialForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return TestimonialInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TestimonialsTable::configure($table);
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
            'index'  => ListTestimonials::route('/'),
            'create' => CreateTestimonial::route('/create'),
            'view'   => ViewTestimonial::route('/{record}'),
            'edit'   => EditTestimonial::route('/{record}/edit'),
        ];
    }
}
