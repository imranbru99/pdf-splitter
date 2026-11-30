<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AssetResource\Pages;
use App\Models\Asset;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class AssetResource extends Resource
{
    protected static ?string $model = Asset::class;

    protected static ?string $navigationIcon = 'heroicon-o-cube';

    protected static ?string $navigationGroup = 'Procurement';

    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('asset_tag')
                ->required()
                ->unique(ignoreRecord: true)
                ->default(fn () => 'AST-'.now()->format('ymd').'-'.random_int(100, 999)),
            Forms\Components\TextInput::make('name')->required()->maxLength(120),
            Forms\Components\TextInput::make('category')->maxLength(80),
            Forms\Components\Select::make('status')->options([
                'available' => 'Available',
                'in_use' => 'In Use',
                'maintenance' => 'Maintenance',
                'retired' => 'Retired',
            ])->default('available')->required(),
            Forms\Components\Select::make('assigned_to')->relationship('assignee', 'name')->searchable()->preload(),
            Forms\Components\DatePicker::make('purchase_date'),
            Forms\Components\TextInput::make('purchase_cost')->numeric()->prefix('$')->default(0),
            Forms\Components\Textarea::make('notes')->rows(3)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('asset_tag')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('name')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('category')->searchable()->toggleable(),
                Tables\Columns\BadgeColumn::make('status')->colors([
                    'success' => 'available',
                    'info' => 'in_use',
                    'warning' => 'maintenance',
                    'gray' => 'retired',
                ]),
                Tables\Columns\TextColumn::make('assignee.name')->label('Assigned')->toggleable(),
                Tables\Columns\TextColumn::make('purchase_cost')->money('USD')->toggleable(),
                Tables\Columns\TextColumn::make('purchase_date')->date()->toggleable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')->options([
                    'available' => 'Available', 'in_use' => 'In Use',
                    'maintenance' => 'Maintenance', 'retired' => 'Retired',
                ]),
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
            'index' => Pages\ListAssets::route('/'),
            'create' => Pages\CreateAsset::route('/create'),
            'edit' => Pages\EditAsset::route('/{record}/edit'),
        ];
    }
}
