<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CityResource\Pages;
use App\Models\City;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class CityResource extends Resource
{
    protected static ?string $model = City::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-office';
    protected static ?string $navigationGroup = 'Manajemen Kota';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Kota')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('Nama Kota')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\Textarea::make('description')
                            ->label('Deskripsi')
                            ->rows(3),
                        Forms\Components\TextInput::make('seed')
                            ->label('Seed Minecraft')
                            ->maxLength(100),
                        Forms\Components\Select::make('owner_id')
                            ->label('Pemilik')
                            ->relationship('owner', 'name')
                            ->searchable()
                            ->required(),
                    ])->columns(2),

                Forms\Components\Section::make('Konfigurasi Minecraft')
                    ->schema([
                        Forms\Components\Select::make('mode')
                            ->label('Mode')
                            ->options([
                                'survival' => 'Survival',
                                'creative' => 'Creative',
                            ])
                            ->required(),
                        Forms\Components\Select::make('status')
                            ->label('Status')
                            ->options([
                                'active' => 'Aktif',
                                'archived' => 'Diarsipkan',
                                'maintenance' => 'Maintenance',
                            ])
                            ->required(),
                        Forms\Components\TextInput::make('minecraft_version')
                            ->label('Versi Minecraft')
                            ->default('1.20.1'),
                        Forms\Components\TextInput::make('world_size')
                            ->label('Ukuran Dunia (blok)')
                            ->numeric()
                            ->default(1000),
                    ])->columns(2),

                Forms\Components\Section::make('Media')
                    ->schema([
                        Forms\Components\FileUpload::make('banner_url')
                            ->label('Banner Kota')
                            ->image()
                            ->directory('cities/banners')
                            ->maxSize(2048),
                    ]),

                Forms\Components\Section::make('Pengaturan Tambahan')
                    ->schema([
                        Forms\Components\KeyValue::make('settings')
                            ->label('Pengaturan')
                            ->keyLabel('Kunci')
                            ->valueLabel('Nilai'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('banner_url')
                    ->label('Banner')
                    ->circular(),
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama Kota')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('owner.name')
                    ->label('Pemilik')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('mode')
                    ->label('Mode')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'survival' => 'danger',
                        'creative' => 'success',
                    }),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'active' => 'success',
                        'archived' => 'gray',
                        'maintenance' => 'warning',
                    }),
                Tables\Columns\TextColumn::make('projects_count')
                    ->label('Proyek')
                    ->counts('projects')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('mode')
                    ->options([
                        'survival' => 'Survival',
                        'creative' => 'Creative',
                    ]),
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'active' => 'Aktif',
                        'archived' => 'Diarsipkan',
                        'maintenance' => 'Maintenance',
                    ]),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCities::route('/'),
            'create' => Pages\CreateCity::route('/create'),
            // 'view' => Pages\ViewCity::route('/{record}'),
            'edit' => Pages\EditCity::route('/{record}/edit'),
        ];
    }
}
