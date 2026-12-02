<?php

namespace App\Filament\Books;

use App\Filament\Books\PurchaseOrderFoodRecordResource\Pages;
use App\Models\PurchaseOrderFoodRecord;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PurchaseOrderFoodRecordResource extends Resource
{
    protected static ?string $model = PurchaseOrderFoodRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Purchase Order Food';

    protected static ?string $modelLabel = 'Purchase Order Food';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('po_number')->label('Purchase order number')->required()->maxLength(180),
                Forms\Components\TextInput::make('vendor_name')->label('Vendor')->required()->maxLength(180),
                Forms\Components\DatePicker::make('needed_by')->label('Needed by'),
                Forms\Components\Select::make('po_state')->label('PO state')->options(['draft' => 'Draft', 'sent' => 'Sent', 'partial' => 'Partial', 'received' => 'Received'])->required(),
                Forms\Components\TextInput::make('ticket_no')->label('Ticket')->required()->maxLength(180),
                Forms\Components\TextInput::make('table_code')->label('Table')->required()->maxLength(180),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('po_number')->label('Purchase order number')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('vendor_name')->label('Vendor')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('needed_by')->label('Needed by')->date()->sortable(),
                Tables\Columns\TextColumn::make('po_state')->label('PO state')->badge()->searchable(),
                Tables\Columns\TextColumn::make('ticket_no')->label('Ticket')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('table_code')->label('Table')->searchable()->sortable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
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
            'index' => Pages\ListRecords::route('/'),
            'create' => Pages\CreateRecord::route('/create'),
            'edit' => Pages\EditRecord::route('/{record}/edit'),
        ];
    }
}
