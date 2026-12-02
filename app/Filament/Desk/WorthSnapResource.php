<?php

namespace App\Filament\Desk;

use App\Filament\Desk\WorthSnapResource\Pages;
use App\Models\WorthSnap;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class WorthSnapResource extends Resource
{
    protected static ?string $model = WorthSnap::class;

    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';

    protected static ?string $navigationLabel = 'Worth';

    protected static ?string $modelLabel = 'Net Worth Tracker';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\DatePicker::make('as_of')->label('As of'),
                Forms\Components\TextInput::make('own')->label('Own')->numeric(),
                Forms\Components\TextInput::make('owe')->label('Owe')->numeric(),
                Forms\Components\Textarea::make('note')->label('Note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('as_of')->label('As of')->date()->sortable(),
                Tables\Columns\TextColumn::make('own')->label('Own')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('owe')->label('Owe')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('note')->label('Note')->limit(40)->toggleable(),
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
