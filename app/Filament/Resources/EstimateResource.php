<?php

namespace App\Filament\Resources;

use App\Filament\Resources\EstimateResource\Pages;
use App\Models\Customer;
use App\Models\Estimate;
use App\Models\Lead;
use App\Models\Product;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class EstimateResource extends Resource
{
    protected static ?string $model = Estimate::class;
    protected static ?string $navigationIcon = 'heroicon-o-document-magnifying-glass';
    protected static ?string $navigationGroup = 'Operations';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('estimate_number')->required()->unique(ignoreRecord: true)->maxLength(40)->default(fn () => 'EST-'.now()->format('ymd').'-'.random_int(100, 999)),
            Forms\Components\TextInput::make('title')->required()->maxLength(180)->columnSpan(2),
            Forms\Components\Select::make('customer_id')->label('Customer')->options(fn () => Customer::query()->pluck('name', 'id'))->searchable(),
            Forms\Components\Select::make('lead_id')->label('Lead')->options(fn () => Lead::query()->pluck('name', 'id'))->searchable(),
            Forms\Components\Select::make('status')->options([
                'draft' => 'Draft', 'sent' => 'Sent', 'accepted' => 'Accepted', 'rejected' => 'Rejected', 'expired' => 'Expired',
            ])->required(),
            Forms\Components\DatePicker::make('valid_until'),
            Forms\Components\TextInput::make('subtotal')->numeric()->prefix('$')->default(0),
            Forms\Components\TextInput::make('tax')->numeric()->prefix('$')->default(0),
            Forms\Components\TextInput::make('total')->numeric()->prefix('$')->default(0),
            Forms\Components\Textarea::make('notes')->rows(2)->columnSpanFull(),
            Forms\Components\Repeater::make('items')
                ->relationship()
                ->schema([
                    Forms\Components\Select::make('product_id')->label('Product')->options(fn () => Product::query()->pluck('name', 'id'))->searchable(),
                    Forms\Components\TextInput::make('description')->required()->maxLength(200)->columnSpan(2),
                    Forms\Components\TextInput::make('qty')->numeric()->default(1)->required()
                        ->live(onBlur: true)
                        ->afterStateUpdated(function (Get $get, Set $set) {
                            $set('line_total', round(((float) $get('qty')) * ((float) $get('unit_price')), 2));
                        }),
                    Forms\Components\TextInput::make('unit_price')->numeric()->prefix('$')->default(0)->required()
                        ->live(onBlur: true)
                        ->afterStateUpdated(function (Get $get, Set $set) {
                            $set('line_total', round(((float) $get('qty')) * ((float) $get('unit_price')), 2));
                        }),
                    Forms\Components\TextInput::make('line_total')->numeric()->prefix('$')->default(0),
                ])
                ->columns(3)
                ->columnSpanFull()
                ->defaultItems(1)
                ->collapsible(),
        ])->columns(3);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('estimate_number')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('title')->limit(40)->searchable(),
                Tables\Columns\TextColumn::make('customer.name')->label('Customer'),
                Tables\Columns\TextColumn::make('status')->badge(),
                Tables\Columns\TextColumn::make('total')->money('USD')->sortable(),
                Tables\Columns\TextColumn::make('valid_until')->date(),
            ])
            ->actions([Tables\Actions\EditAction::make(), Tables\Actions\DeleteAction::make()])
            ->bulkActions([Tables\Actions\BulkActionGroup::make([Tables\Actions\DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListEstimates::route('/'),
            'create' => Pages\CreateEstimate::route('/create'),
            'edit' => Pages\EditEstimate::route('/{record}/edit'),
        ];
    }
}
