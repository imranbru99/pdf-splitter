<?php

namespace App\Filament\Resources;

use App\Filament\Resources\EmployeeResource\Pages;
use App\Models\Employee;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class EmployeeResource extends Resource
{
    protected static ?string $model = Employee::class;
    protected static ?string $navigationIcon = 'heroicon-o-identification';
    protected static ?string $navigationGroup = 'Workforce';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('name')->required(),
            Forms\Components\TextInput::make('email')->email(),
            Forms\Components\TextInput::make('phone')->tel(),
            Forms\Components\TextInput::make('role_title')->label('Title'),
            Forms\Components\TextInput::make('department'),
            Forms\Components\DatePicker::make('hire_date'),
            Forms\Components\TextInput::make('hourly_rate')->numeric()->prefix('$')->default(0),
            Forms\Components\Select::make('employment_status')->options([
                'active' => 'Active', 'leave' => 'Leave', 'terminated' => 'Terminated',
            ])->default('active')->required(),
            Forms\Components\Select::make('user_id')->relationship('user', 'name')->searchable()->label('Linked user'),
            Forms\Components\Textarea::make('notes')->rows(2)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('role_title')->label('Title'),
                Tables\Columns\TextColumn::make('department'),
                Tables\Columns\TextColumn::make('hourly_rate')->money('USD'),
                Tables\Columns\TextColumn::make('employment_status')->badge(),
                Tables\Columns\TextColumn::make('hire_date')->date(),
            ])
            ->actions([Tables\Actions\EditAction::make(), Tables\Actions\DeleteAction::make()])
            ->bulkActions([Tables\Actions\BulkActionGroup::make([Tables\Actions\DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListEmployees::route('/'),
            'create' => Pages\CreateEmployee::route('/create'),
            'edit' => Pages\EditEmployee::route('/{record}/edit'),
        ];
    }
}
