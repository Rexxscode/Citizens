<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TaskResource\Pages;
use App\Models\Task;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TaskResource extends Resource
{
    protected static ?string $model = Task::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-check';

    protected static ?string $navigationGroup = 'Project Command';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('project_id')->relationship('project', 'name')->required(),
            Forms\Components\Select::make('assigned_worker_id')->relationship('assignedWorker', 'name')->searchable(),
            Forms\Components\TextInput::make('title')->required(),
            Forms\Components\Textarea::make('description')->rows(3),
            Forms\Components\Select::make('priority')->options([
                'low' => 'Low',
                'medium' => 'Medium',
                'high' => 'High',
                'critical' => 'Critical',
            ])->required(),
            Forms\Components\Select::make('status')->options([
                'backlog' => 'Backlog',
                'in_progress' => 'In Progress',
                'review' => 'Review',
                'completed' => 'Completed',
                'blocked' => 'Blocked',
            ])->required(),
            Forms\Components\DateTimePicker::make('deadline'),
            Forms\Components\TextInput::make('progress_percentage')->numeric()->minValue(0)->maxValue(100)->required(),
            Forms\Components\TextInput::make('estimated_hours')->numeric()->minValue(0),
            Forms\Components\TextInput::make('actual_hours')->numeric()->minValue(0),
            Forms\Components\TextInput::make('blueprint_path')->maxLength(2048),
            Forms\Components\TextInput::make('screenshot_path')->maxLength(2048),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')->searchable(),
                Tables\Columns\TextColumn::make('project.name')->label('Project')->searchable(),
                Tables\Columns\TextColumn::make('assignedWorker.name')->label('Worker'),
                Tables\Columns\TextColumn::make('status')->badge(),
                Tables\Columns\TextColumn::make('priority')->badge(),
                Tables\Columns\TextColumn::make('progress_percentage')->suffix('%')->sortable(),
                Tables\Columns\TextColumn::make('deadline')->dateTime(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')->options([
                    'backlog' => 'Backlog',
                    'in_progress' => 'In Progress',
                    'review' => 'Review',
                    'completed' => 'Completed',
                    'blocked' => 'Blocked',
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
            'index' => Pages\ListTasks::route('/'),
            'create' => Pages\CreateTask::route('/create'),
            'edit' => Pages\EditTask::route('/{record}/edit'),
        ];
    }
}
