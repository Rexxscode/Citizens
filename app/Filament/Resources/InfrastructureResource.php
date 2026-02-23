<?php

namespace App\Filament\Resources;

use App\Filament\Resources\InfrastructureResource\Pages;
use App\Models\Infrastructure;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class InfrastructureResource extends Resource
{
    protected static ?string $model = Infrastructure::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-office-2';

    protected static ?string $navigationGroup = 'Project Command';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('project_id')->relationship('project', 'name')->required(),
            Forms\Components\TextInput::make('name')->required(),
            Forms\Components\Select::make('type')->options([
                'smp' => 'SMP',
                'city_build' => 'City Build',
                'mega_base' => 'Mega Base',
                'redstone_automation' => 'Redstone Automation',
                'railway_system' => 'Railway System',
                'villager_trading_hall' => 'Villager Trading Hall',
                'custom' => 'Custom',
            ])->required(),
            Forms\Components\Select::make('tier')->options([
                'basic' => 'Basic',
                'advanced' => 'Advanced',
                'legendary' => 'Legendary',
            ])->required(),
            Forms\Components\Select::make('status')->options([
                'planned' => 'Planned',
                'building' => 'Building',
                'operational' => 'Operational',
                'maintenance' => 'Maintenance',
            ])->required(),
            Forms\Components\Grid::make(3)->schema([
                Forms\Components\TextInput::make('x')->numeric(),
                Forms\Components\TextInput::make('y')->numeric(),
                Forms\Components\TextInput::make('z')->numeric(),
            ]),
            Forms\Components\Textarea::make('description')->rows(3),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->searchable(),
                Tables\Columns\TextColumn::make('project.name')->label('Project')->searchable(),
                Tables\Columns\TextColumn::make('type')->badge(),
                Tables\Columns\TextColumn::make('tier')->badge(),
                Tables\Columns\TextColumn::make('status')->badge(),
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
            'index' => Pages\ListInfrastructures::route('/'),
            'create' => Pages\CreateInfrastructure::route('/create'),
            'edit' => Pages\EditInfrastructure::route('/{record}/edit'),
        ];
    }
}
