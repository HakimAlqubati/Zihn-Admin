<?php

namespace App\Filament\Resources\Categories;

use App\Filament\Resources\Categories\Pages\CreateCategory;
use App\Filament\Resources\Categories\Pages\EditCategory;
use App\Filament\Resources\Categories\Pages\ListCategories;
use App\Filament\Resources\Categories\Pages\ViewCategory;
use App\Filament\Resources\Categories\Schemas\CategoryForm;
use App\Filament\Resources\Categories\Schemas\CategoryInfolist;
use App\Filament\Resources\Categories\Tables\CategoriesTable;
use App\Models\Category;
use BackedEnum;
use Filament\Pages\Enums\SubNavigationPosition;
use Filament\Pages\Page;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Colors\Color;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;

class CategoryResource extends Resource
{
    protected static ?string $model = Category::class;

    /** أيقونة القائمة الجانبية */
   protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-tag';


    /** الحقل الذي يُعرض كعنوان للسجل */
    protected static ?string $recordTitleAttribute = 'name';

    protected static ?SubNavigationPosition $subNavigationPosition = SubNavigationPosition::Top;

    protected static string|UnitEnum|null $navigationGroup = 'Blog';

    public static function getNavigationSort(): ?int
    {
        return 1;
    }

    /** يمكنك أيضًا إرجاع نص الأيقونة مباشرةً إن رغبت */
    // public static function getNavigationIcon(): string|BackedEnum|Htmlable|null
    // {
    //     return 'heroicon-o-rectangle-stack';
    // }

    /** تسميات مفرد/جمع للواجهة */
    public static function getModelLabel(): string
    {
        return 'Category';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Categories';
    }

    /** شارة في القائمة (إجمالي التصنيفات) */
    public static function getNavigationBadge(): ?string
    {
        $count = static::getModel()::query()->count();
        return $count ? (string) $count : null;
    }
 

    /** تحسين نتائج البحث العام */
    public static function getGloballySearchableAttributes(): array
    {
        // عدّل الحقول حسب بنية جدولك (مثلاً: slug/description)
        return ['name', 'slug'];
    }

    public static function getGlobalSearchResultTitle(Model $record): string|Htmlable
    {
        return (string) ($record->name ?? 'Untitled');
    }

    public static function getGlobalSearchResultDetails(Model $record): array
    {
        return array_filter([
            'Slug' => $record->slug ?? null,
        ]);
    }

    /** Schemas */
    public static function form(Schema $schema): Schema
    {
        return CategoryForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return CategoryInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CategoriesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            // RelationManagers إن وجدت
        ];
    }

    public static function getPages(): array
    {
        return [
            'index'  => ListCategories::route('/'),
            'create' => CreateCategory::route('/create'),
            'view'   => ViewCategory::route('/{record}'),
            'edit'   => EditCategory::route('/{record}/edit'),
        ];
    }

    /** عناصر الساب-نِف للسجل */
    public static function getRecordSubNavigation(Page $page): array
    {
        return $page->generateNavigationItems([
            ViewCategory::class,
            EditCategory::class,
            CreateCategory::class,
            ListCategories::class,
        ]);
    }

    /** السماح بالوصول للسجل ولو محذوف (SoftDeletes) */
    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }

    // لو أردت إظهار المحذوفات في index افتراضيًا:
    // public static function getEloquentQuery(): Builder
    // {
    //     return parent::getEloquentQuery()
    //         ->withoutGlobalScopes([SoftDeletingScope::class]);
    // }
}
