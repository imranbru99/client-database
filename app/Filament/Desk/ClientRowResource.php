<?php

namespace App\Filament\Desk;

use App\Filament\Desk\ClientRowResource\Pages;
use App\Models\ClientRow;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ClientRowResource extends Resource
{
    protected static ?string $model = ClientRow::class;

    protected static ?string $navigationIcon = 'heroicon-o-circle-stack';

    protected static ?string $navigationLabel = 'Clients';

    protected static ?string $modelLabel = 'Client Database';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('client')->label('Client')->required()->maxLength(180),
                Forms\Components\TextInput::make('city')->label('City')->required()->maxLength(180),
                Forms\Components\TextInput::make('segment')->label('Segment')->required()->maxLength(180),
                Forms\Components\TextInput::make('started_year')->label('Started')->numeric(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('client')->label('Client')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('city')->label('City')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('segment')->label('Segment')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('started_year')->label('Started')->searchable()->sortable(),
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
