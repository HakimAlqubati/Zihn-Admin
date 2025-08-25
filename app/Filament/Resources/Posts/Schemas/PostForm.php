<?php

namespace App\Filament\Resources\Posts\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload; 
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\RichEditor; 
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Get;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get as UtilitiesGet;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;
class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Main')
                ->description('Basic post information')
                ->schema([
                    Grid::make()
                        ->schema([
                            TextInput::make('title')
                                ->label('Title')
                                ->required()
                                ->live(debounce: 500)
                                ->afterStateUpdated(function (callable $set, UtilitiesGet $get, ?string $state) {
                                    // لو الـ slug فارغ نولّده من العنوان
                                    if (!filled($get('slug')) && filled($state)) {
                                        $set('slug', Str::slug($state));
                                    }
                                })
                                ->maxLength(255),

                            TextInput::make('slug')
                                ->label('Slug')
                                ->required()
                                ->unique(ignoreRecord: true)
                                ->maxLength(255),
                        ]),

                    FileUpload::make('cover_image')
                        ->image()
                        ->imageEditor()
                        // ->optimize('webp')
                        ->directory('posts/covers')
                        ->visibility('public')
                        ->imagePreviewHeight('200')
                        ->downloadable()
                        ->openable()
                        ->hint('Recommended: 1200×630'),

                    RichEditor::make('content')
                        ->label('Content')
                        ->toolbarButtons([
                            'bold', 'italic', 'strike', 'underline',
                            'blockquote', 'link', 'orderedList', 'bulletList',
                            'codeBlock', 'h2', 'h3', 'redo', 'undo',
                        ])
                        ->fileAttachmentsDirectory('posts/attachments')
                        ->columnSpanFull(),

                    Textarea::make('excerpt')
                        ->label('Excerpt')
                        ->rows(3)
                        ->columnSpanFull(),
                ])
                ->columns(1),

            Section::make('Publishing')
                ->schema([
                    Grid::make(3)->schema([
                        Select::make('status')
                            ->options([
                                'draft'     => 'Draft',
                                'published' => 'Published',
                            ])
                            ->native(false)
                            ->required()
                            ->default('draft'),

                        DateTimePicker::make('published_at')
                            ->label('Publish at')
                            ->seconds(false)
                            ->helperText('Used with status=published to schedule visibility.')
                            ->hidden(fn (UtilitiesGet $get) => $get('status') !== 'published'),

                        Select::make('author_id')
                            ->relationship('author', 'name')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->label('Author'),
                    ]),
                ]),

            Section::make('Relations')
                ->schema([
                    Select::make('categories')
                        ->label('Categories')
                        ->multiple()
                        ->preload()
                        ->searchable()
                        ->relationship('categories', 'name'),
                ]),

            Section::make('SEO')
                ->collapsed()
                ->schema([
                    TextInput::make('seo_title')
                        ->label('SEO Title')
                        ->maxLength(70),

                    Textarea::make('seo_desc')
                        ->label('SEO Description')
                        ->rows(3)
                        ->maxLength(160),

                    TagsInput::make('seo_keywords')
                        ->label('SEO Keywords')
                        ->helperText('Optional keywords; not all search engines use these.')
                        ->placeholder('Add keyword...')
                        ->separator(','),
                ])
                ->columns(2),

            Section::make('Meta / Extra')
                ->collapsed()
                ->schema([
                    KeyValue::make('meta')
                        ->keyLabel('Key')
                        ->valueLabel('Value')
                        ->addButtonLabel('Add meta')
                        ->reorderable()
                        ->nullable(),
                ]),
        ]);
    }
}
