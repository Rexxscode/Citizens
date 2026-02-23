<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ResourceItemResource\Pages;
use App\Models\ResourceItem;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ResourceItemResource extends Resource
{
    protected static ?string $model = ResourceItem::class;

    protected static ?string $navigationLabel = 'Resources';

    protected static ?string $navigationIcon = 'heroicon-o-cube-transparent';

    protected static ?string $navigationGroup = 'Global Monitoring';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('name')->required(),
            Forms\Components\TextInput::make('slug')->required(),
            Forms\Components\TextInput::make('category')->required(),
            Forms\Components\Select::make('rarity')->options([
                'common' => 'Common',
                'uncommon' => 'Uncommon',
                'rare' => 'Rare',
                'epic' => 'Epic',
                'legendary' => 'Legendary',
            ])->required(),
            Forms\Components\TextInput::make('unit')->default('blocks'),
            Forms\Components\Toggle::make('is_custom')->default(false),
            Forms\Components\TextInput::make('global_stock')->numeric()->minValue(0)->required(),
            Forms\Components\TextInput::make('reserved_stock')->numeric()->minValue(0)->required(),
            Forms\Components\TextInput::make('threshold')->numeric()->minValue(0),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->searchable(),
                Tables\Columns\TextColumn::make('category')->searchable(),
                Tables\Columns\TextColumn::make('rarity')->badge(),
                Tables\Columns\TextColumn::make('global_stock')->numeric(),
                Tables\Columns\TextColumn::make('reserved_stock')->numeric(),
                Tables\Columns\TextColumn::make('available_stock')->label('Available')->numeric(),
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
            'index' => Pages\ListResourceItems::route('/'),
            'create' => Pages\CreateResourceItem::route('/create'),
            'edit' => Pages\EditResourceItem::route('/{record}/edit'),
        ];
    }
}
