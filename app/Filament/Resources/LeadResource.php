<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LeadResource\Pages;
use App\Models\Lead;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class LeadResource extends Resource
{
    protected static ?string $model = Lead::class;
    protected static ?string $navigationIcon = 'heroicon-o-funnel';
    protected static ?string $navigationGroup = 'CRM';
    protected static ?int $navigationSort = 0;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('name')->required()->maxLength(120),
            Forms\Components\TextInput::make('company')->maxLength(120),
            Forms\Components\TextInput::make('email')->email()->maxLength(180),
            Forms\Components\TextInput::make('phone')->tel()->maxLength(40),
            Forms\Components\Select::make('source')->options([
                'website' => 'Website', 'referral' => 'Referral', 'ads' => 'Ads',
                'walk_in' => 'Walk-in', 'partner' => 'Partner', 'other' => 'Other',
            ])->required(),
            Forms\Components\Select::make('status')->options([
                'new' => 'New', 'contacted' => 'Contacted', 'qualified' => 'Qualified',
                'won' => 'Won', 'lost' => 'Lost',
            ])->default('new')->required(),
            Forms\Components\TextInput::make('score')->numeric()->minValue(0)->maxValue(100)->default(50),
            Forms\Components\TextInput::make('estimated_value')->numeric()->prefix('$')->default(0),
            Forms\Components\Select::make('assigned_to')->label('Owner')->relationship('assignee', 'name')->searchable()->preload(),
            Forms\Components\DateTimePicker::make('next_follow_up'),
            Forms\Components\Textarea::make('notes')->rows(3)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('company')->toggleable(),
                Tables\Columns\TextColumn::make('source')->badge(),
                Tables\Columns\TextColumn::make('status')->badge()
                    ->color(fn (string $state) => match ($state) {
                        'won' => 'success', 'lost' => 'danger', 'qualified' => 'warning', default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('score')->sortable(),
                Tables\Columns\TextColumn::make('estimated_value')->money('USD')->sortable(),
                Tables\Columns\TextColumn::make('next_follow_up')->date()->sortable(),
                Tables\Columns\TextColumn::make('assignee.name')->label('Owner'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')->options([
                    'new' => 'New', 'contacted' => 'Contacted', 'qualified' => 'Qualified', 'won' => 'Won', 'lost' => 'Lost',
                ]),
            ])
            ->actions([Tables\Actions\EditAction::make(), Tables\Actions\DeleteAction::make()])
            ->bulkActions([Tables\Actions\BulkActionGroup::make([Tables\Actions\DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListLeads::route('/'),
            'create' => Pages\CreateLead::route('/create'),
            'edit' => Pages\EditLead::route('/{record}/edit'),
        ];
    }
}
