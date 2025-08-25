<?php

namespace App\Filament\Resources\Posts;

use App\Filament\Resources\Posts\Pages\CreatePost;
use App\Filament\Resources\Posts\Pages\EditPost;
use App\Filament\Resources\Posts\Pages\ListPosts;
use App\Filament\Resources\Posts\Pages\ViewPost;
use App\Filament\Resources\Posts\Schemas\PostForm;
use App\Filament\Resources\Posts\Schemas\PostInfolist;
use App\Filament\Resources\Posts\Tables\PostsTable;
use App\Models\Post;
use BackedEnum;
use Filament\Pages\Enums\SubNavigationPosition;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Colors\Color;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;

class PostResource extends Resource
{
    protected static ?string $model = Post::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::PaperAirplane;

    protected static ?string $recordTitleAttribute = 'title';

    protected static ?SubNavigationPosition $subNavigationPosition = SubNavigationPosition::Top;

    protected static string|UnitEnum|null $navigationGroup = 'Blog';

    public static function getNavigationSort(): ?int
    {
        return 2;
    }

    /**
     * تسمية مفرد/جمع للواجهة
     */
    public static function getModelLabel(): string
    {
        return 'Post';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Posts';
    }

    /**
     * شارة في القائمة: عدد المسودات
     */
    public static function getNavigationBadge(): ?string
    {
        $drafts = static::getModel()::query()->where('status', 'draft')->count();

        return $drafts > 0 ? (string) $drafts : null;
    }

     

    /**
     * تحسينات البحث العام Global Search
     */
    public static function getGloballySearchableAttributes(): array
    {
        // خلي البحث يشمل هذه الحقول
        return ['title', 'slug', 'excerpt', 'seo_title', 'seo_desc'];
    }
 

    public static function getGlobalSearchResultDetails(Model $record): array
    {
        return array_filter([
            'Slug'      => $record->slug,
            'Author'    => optional($record->author)->name,
            'Status'    => ucfirst((string) $record->status),
            'Published' => optional($record->published_at)->format('Y-m-d H:i'),
        ]);
    }

    /**
     * ربط الـ Schemas
     */
    public static function form(Schema $schema): Schema
    {
        return PostForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return PostInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PostsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            // علاقات داخلية (RelationManagers) إن وجدت
        ];
    }

    public static function getPages(): array
    {
        return [
            'index'  => ListPosts::route('/'),
            'create' => CreatePost::route('/create'),
            'view'   => ViewPost::route('/{record}'),
            'edit'   => EditPost::route('/{record}/edit'),
        ];
    }

    /**
     * السماح بعرض السجل حتى لو محذوف (SoftDeletes)
     */
    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }

    /**
     * إن احتجت تعديل الاستعلام الافتراضي (مثلاً تضمين المحذوفات في index)، فعّل هذا:
     */
    // public static function getEloquentQuery(): Builder
    // {
    //     return parent::getEloquentQuery()
    //         ->withoutGlobalScopes([SoftDeletingScope::class]);
    // }
}
