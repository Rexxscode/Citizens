<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProjectResource\Pages;
use App\Models\Project;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ProjectResource extends Resource
{
    protected static ?string $model = Project::class;

    protected static ?string $navigationIcon = 'heroicon-o-folder-open';

    protected static ?string $navigationGroup = 'Project Command';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('name')->required(),
            Forms\Components\Textarea::make('description')->rows(3),
            Forms\Components\TextInput::make('server_name')->required(),
            Forms\Components\Select::make('manager_id')->relationship('manager', 'name')->searchable()->required(),
            Forms\Components\Grid::make(3)->schema([
                Forms\Components\TextInput::make('world_x')->numeric(),
                Forms\Components\TextInput::make('world_y')->numeric(),
                Forms\Components\TextInput::make('world_z')->numeric(),
            ]),
            Forms\Components\DatePicker::make('estimated_completion'),
            Forms\Components\Select::make('status')->options([
                'planning' => 'Planning',
                'in_progress' => 'In Progress',
                'completed' => 'Completed',
                'delayed' => 'Delayed',
            ])->required(),
            Forms\Components\Select::make('risk_indicator')->options([
                'low' => 'Low',
                'medium' => 'Medium',
                'high' => 'High',
                'critical' => 'Critical',
            ])->required(),
            Forms\Components\Select::make('infrastructure_tier')->options([
                'basic' => 'Basic',
                'advanced' => 'Advanced',
                'legendary' => 'Legendary',
            ])->required(),
            Forms\Components\TextInput::make('difficulty_level')->numeric()->minValue(1)->maxValue(5),
            Forms\Components\TextInput::make('difficulty_rating')->numeric()->minValue(1)->maxValue(5),
            Forms\Components\TextInput::make('progress_percentage')->numeric()->minValue(0)->maxValue(100),
            Forms\Components\Select::make('approval_status')->options([
                'pending' => 'Pending',
                'approved' => 'Approved',
                'rejected' => 'Rejected',
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('manager.name')->label('Manager')->searchable(),
                Tables\Columns\TextColumn::make('server_name')->searchable(),
                Tables\Columns\TextColumn::make('status')->badge(),
                Tables\Columns\TextColumn::make('risk_indicator')->badge(),
                Tables\Columns\TextColumn::make('progress_percentage')->suffix('%')->sortable(),
                Tables\Columns\TextColumn::make('estimated_completion')->date(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')->options([
                    'planning' => 'Planning',
                    'in_progress' => 'In Progress',
                    'completed' => 'Completed',
                    'delayed' => 'Delayed',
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
            'index' => Pages\ListProjects::route('/'),
            'create' => Pages\CreateProject::route('/create'),
            'edit' => Pages\EditProject::route('/{record}/edit'),
        ];
    }
}
