<?php

namespace App\Filament\Desk;

use App\Filament\Desk\DoseResource\Pages;
use App\Models\Dose;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class DoseResource extends Resource
{
    protected static ?string $model = Dose::class;

    protected static ?string $navigationIcon = 'heroicon-o-beaker';

    protected static ?string $navigationLabel = 'Doses';

    protected static ?string $modelLabel = 'Medicine Reminder';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('medicine')->label('Medicine')->required()->maxLength(180),
                Forms\Components\DateTimePicker::make('due_at')->label('Due'),
                Forms\Components\TextInput::make('amount')->label('Amount')->required()->maxLength(180),
                Forms\Components\Toggle::make('taken')->label('Taken'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('medicine')->label('Medicine')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('due_at')->label('Due')->date()->sortable(),
                Tables\Columns\TextColumn::make('amount')->label('Amount')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('taken')->label('Taken')->boolean(),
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
