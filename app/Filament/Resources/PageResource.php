<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PageResource\Pages;
use App\Models\Page;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class PageResource extends Resource
{
    protected static ?string $model = Page::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $navigationLabel = 'Halaman Profil';

    protected static ?string $navigationGroup = 'Konten CMS';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Konten Halaman')
                    ->columns(2)
                    ->schema([
                        Forms\Components\Select::make('unit_id')
                            ->label('Unit / Domain')
                            ->relationship('unit', 'name')
                            ->searchable()
                            ->preload(),

                        Forms\Components\Select::make('status')
                            ->label('Status')
                            ->options([
                                'draft' => 'Draft',
                                'published' => 'Published',
                            ])
                            ->default('published')
                            ->required(),

                        Forms\Components\TextInput::make('title')
                            ->label('Judul')
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (Get $get, Set $set, ?string $state): void {
                                if (! filled($get('slug')) && filled($state)) {
                                    $set('slug', Str::slug($state));
                                }
                            }),

                        Forms\Components\TextInput::make('slug')
                            ->label('Slug')
                            ->required()
                            ->unique(ignoreRecord: true),

                        Forms\Components\Textarea::make('excerpt')
                            ->label('Ringkasan')
                            ->rows(2)
                            ->columnSpanFull(),

                        Forms\Components\RichEditor::make('content')
                            ->label('Isi Halaman (HTML / Teks)')
                            ->columnSpanFull(),
                    ]),

                Forms\Components\Section::make('Navigasi & SEO')
                    ->columns(3)
                    ->schema([
                        Forms\Components\Select::make('menu_group')
                            ->label('Grup Menu')
                            ->options([
                                'none' => 'Tidak Tampil di Menu',
                                'profil' => 'Profil',
                                'unit' => 'Unit',
                            ])
                            ->default('none'),

                        Forms\Components\TextInput::make('menu_order')
                            ->label('Urutan Menu')
                            ->numeric()
                            ->default(0),

                        Forms\Components\TextInput::make('icon')
                            ->label('Nama Ikon'),

                        Forms\Components\FileUpload::make('featured_image')
                            ->label('Gambar Utama')
                            ->disk('public')
                            ->directory('pages')
                            ->image()
                            ->columnSpanFull(),

                        Forms\Components\Textarea::make('meta_description')
                            ->label('Meta Description')
                            ->rows(2)
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Judul')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('slug')
                    ->label('Slug')
                    ->copyable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('unit.short_name')
                    ->label('Unit')
                    ->badge()
                    ->placeholder('Global'),

                Tables\Columns\TextColumn::make('menu_group')
                    ->label('Menu')
                    ->badge(),

                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => $state === 'published' ? 'success' : 'warning'),

                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Diperbarui')
                    ->dateTime('d M Y')
                    ->sortable(),
            ])
            ->defaultSort('menu_order')
            ->filters([
                Tables\Filters\SelectFilter::make('unit_id')
                    ->label('Unit')
                    ->relationship('unit', 'short_name'),
                Tables\Filters\SelectFilter::make('menu_group')
                    ->options([
                        'none' => 'None',
                        'profil' => 'Profil',
                        'unit' => 'Unit',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPages::route('/'),
            'create' => Pages\CreatePage::route('/create'),
            'edit' => Pages\EditPage::route('/{record}/edit'),
        ];
    }
}