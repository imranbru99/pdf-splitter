<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TimeEntryResource\Pages;
use App\Models\TimeEntry;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TimeEntryResource extends Resource
{
    protected static ?string $model = TimeEntry::class;

    protected static ?string $navigationIcon = 'heroicon-o-clock';

    protected static ?string $navigationGroup = 'Operations';

    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('employee_id')->relationship('employee', 'name')->searchable()->preload(),
            Forms\Components\Select::make('project_id')->relationship('project', 'title')->searchable()->preload(),
            Forms\Components\Select::make('work_order_id')->relationship('workOrder', 'title')->searchable()->preload(),
            Forms\Components\DatePicker::make('work_date')->required()->default(now()),
            Forms\Components\TextInput::make('hours')->numeric()->required()->default(1)->step(0.25),
            Forms\Components\TextInput::make('hourly_rate')->numeric()->prefix('$')->default(0),
            Forms\Components\Toggle::make('billable')->default(true),
            Forms\Components\Textarea::make('notes')->rows(3)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('work_date')->date()->sortable(),
                Tables\Columns\TextColumn::make('employee.name')->searchable(),
                Tables\Columns\TextColumn::make('project.title')->limit(25)->toggleable(),
                Tables\Columns\TextColumn::make('workOrder.wo_number')->label('WO')->toggleable(),
                Tables\Columns\TextColumn::make('hours')->sortable(),
                Tables\Columns\TextColumn::make('hourly_rate')->money('USD')->toggleable(),
                Tables\Columns\IconColumn::make('billable')->boolean(),
                Tables\Columns\TextColumn::make('notes')->limit(30)->toggleable(),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('billable'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([Tables\Actions\DeleteBulkAction::make()]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTimeEntries::route('/'),
            'create' => Pages\CreateTimeEntry::route('/create'),
            'edit' => Pages\EditTimeEntry::route('/{record}/edit'),
        ];
    }
}
