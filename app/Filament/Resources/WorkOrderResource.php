<?php

namespace App\Filament\Resources;

use App\Filament\Resources\WorkOrderResource\Pages;
use App\Models\WorkOrder;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class WorkOrderResource extends Resource
{
    protected static ?string $model = WorkOrder::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-check';

    protected static ?string $navigationGroup = 'Operations';

    protected static ?int $navigationSort = 0;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('wo_number')
                ->required()
                ->unique(ignoreRecord: true)
                ->default(fn () => 'WO-'.now()->format('ymd').'-'.random_int(100, 999)),
            Forms\Components\Select::make('customer_id')->relationship('customer', 'name')->searchable()->preload()->required(),
            Forms\Components\Select::make('project_id')->relationship('project', 'title')->searchable()->preload(),
            Forms\Components\Select::make('assigned_to')->relationship('assignee', 'name')->searchable()->preload(),
            Forms\Components\TextInput::make('title')->required()->maxLength(180)->columnSpanFull(),
            Forms\Components\Select::make('priority')->options([
                'low' => 'Low',
                'normal' => 'Normal',
                'high' => 'High',
                'urgent' => 'Urgent',
            ])->default('normal')->required(),
            Forms\Components\Select::make('status')->options([
                'open' => 'Open',
                'scheduled' => 'Scheduled',
                'in_progress' => 'In Progress',
                'blocked' => 'Blocked',
                'done' => 'Done',
                'cancelled' => 'Cancelled',
            ])->default('open')->required(),
            Forms\Components\DateTimePicker::make('scheduled_for'),
            Forms\Components\DateTimePicker::make('completed_at'),
            Forms\Components\TagsInput::make('checklist')->placeholder('Add checklist item')->columnSpanFull(),
            Forms\Components\Textarea::make('notes')->rows(3)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('wo_number')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('title')->searchable()->limit(30),
                Tables\Columns\TextColumn::make('customer.name')->searchable(),
                Tables\Columns\BadgeColumn::make('priority')->colors([
                    'gray' => 'low',
                    'info' => 'normal',
                    'warning' => 'high',
                    'danger' => 'urgent',
                ]),
                Tables\Columns\BadgeColumn::make('status')->colors([
                    'gray' => 'open',
                    'info' => 'scheduled',
                    'primary' => 'in_progress',
                    'warning' => 'blocked',
                    'success' => 'done',
                    'danger' => 'cancelled',
                ]),
                Tables\Columns\TextColumn::make('assignee.name')->label('Assigned')->toggleable(),
                Tables\Columns\TextColumn::make('scheduled_for')->dateTime()->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')->options([
                    'open' => 'Open', 'scheduled' => 'Scheduled', 'in_progress' => 'In Progress',
                    'blocked' => 'Blocked', 'done' => 'Done', 'cancelled' => 'Cancelled',
                ]),
                Tables\Filters\SelectFilter::make('priority')->options([
                    'low' => 'Low', 'normal' => 'Normal', 'high' => 'High', 'urgent' => 'Urgent',
                ]),
            ])
            ->actions([Tables\Actions\EditAction::make()])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([Tables\Actions\DeleteBulkAction::make()]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListWorkOrders::route('/'),
            'create' => Pages\CreateWorkOrder::route('/create'),
            'edit' => Pages\EditWorkOrder::route('/{record}/edit'),
        ];
    }
}
