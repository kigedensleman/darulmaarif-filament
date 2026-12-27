<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UnitResource\Pages;
use App\Models\Unit;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class UnitResource extends Resource
{
    protected static ?string $model = Unit::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-office-2';

    protected static ?string $navigationLabel = 'Unit & Domain';

    protected static ?string $navigationGroup = 'Yayasan';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Identitas & Domain')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('code')
                            ->label('Kode Unit')
                            ->required()
                            ->maxLength(50)
                            ->unique(ignoreRecord: true)
                            ->helperText('Contoh: yayasan, paud, mdtu, mts'),

                        Forms\Components\TextInput::make('domain')
                            ->label('Domain / Subdomain')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->helperText('Contoh: paud.darulmaarif.biz.id'),

                        Forms\Components\TextInput::make('name')
                            ->label('Nama Lengkap')
                            ->required()
                            ->maxLength(255),

                        Forms\Components\TextInput::make('short_name')
                            ->label('Nama Singkat')
                            ->maxLength(100),

                        Forms\Components\Select::make('scope')
                            ->label('Cakupan')
                            ->options([
                                'foundation' => 'Yayasan',
                                'unit' => 'Jenjang / Satuan Pendidikan',
                            ])
                            ->default('unit')
                            ->required(),

                        Forms\Components\TextInput::make('smart_unit_code')
                            ->label('Kode Unit di SMART')
                            ->maxLength(100)
                            ->helperText('Mapping ke smart.darulmaarif.biz.id (mis. paud-tk, tpq-mdtu, mts)'),
                    ]),

                Forms\Components\Section::make('Tampilan & Media')
                    ->columns(3)
                    ->schema([
                        Forms\Components\ColorPicker::make('theme_color')
                            ->label('Warna Tema')
                            ->default('#0f766e'),

                        Forms\Components\TextInput::make('sort_order')
                            ->label('Urutan')
                            ->numeric()
                            ->default(0),

                        Forms\Components\Toggle::make('is_active')
                            ->label('Aktif')
                            ->default(true),

                        Forms\Components\FileUpload::make('logo')
                            ->label('Logo')
                            ->disk('public')
                            ->directory('units/logos')
                            ->image()
                            ->imageEditor(),

                        Forms\Components\FileUpload::make('hero_image')
                            ->label('Gambar Hero')
                            ->disk('public')
                            ->directory('units/heroes')
                            ->image()
                            ->imageEditor()
                            ->columnSpan(2),
                    ]),

                Forms\Components\Section::make('Kontak & Lokasi')
                    ->columns(3)
                    ->schema([
                        Forms\Components\TextInput::make('phone')
                            ->label('Telepon')
                            ->tel(),

                        Forms\Components\TextInput::make('whatsapp')
                            ->label('WhatsApp')
                            ->helperText('Format angka saja, mis. 6281234567890'),

                        Forms\Components\TextInput::make('email')
                            ->label('Email')
                            ->email(),

                        Forms\Components\Textarea::make('address')
                            ->label('Alamat')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('logo')
                    ->label('Logo')
                    ->disk('public')
                    ->circular(),

                Tables\Columns\TextColumn::make('domain')
                    ->label('Domain')
                    ->searchable()
                    ->sortable()
                    ->copyable(),

                Tables\Columns\TextColumn::make('name')
                    ->label('Nama')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('scope')
                    ->label('Cakupan')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'foundation' => 'Yayasan',
                        'unit' => 'Jenjang',
                        default => $state,
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'foundation' => 'success',
                        'unit' => 'info',
                        default => 'gray',
                    }),

                Tables\Columns\ColorColumn::make('theme_color')
                    ->label('Tema'),

                Tables\Columns\TextColumn::make('smart_unit_code')
                    ->label('Kode SMART')
                    ->toggleable(),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean()
                    ->sortable(),
            ])
            ->defaultSort('sort_order')
            ->filters([
                Tables\Filters\SelectFilter::make('scope')
                    ->label('Cakupan')
                    ->options([
                        'foundation' => 'Yayasan',
                        'unit' => 'Jenjang',
                    ]),
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Status Aktif'),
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
            'index' => Pages\ListUnits::route('/'),
            'create' => Pages\CreateUnit::route('/create'),
            'edit' => Pages\EditUnit::route('/{record}/edit'),
        ];
    }

    public static function clearDomainCache(Unit $unit): void
    {
        Cache::forget('site_unit:' . strtolower($unit->domain));
    }
}