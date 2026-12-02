<?php

namespace App\Filament\Desk;

use App\Filament\Desk\EmberFastResource\Pages;
use App\Models\EmberFast;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class EmberFastResource extends Resource
{
    protected static ?string $model = EmberFast::class;

    protected static ?string $navigationIcon = 'heroicon-o-clock';

    protected static ?string $navigationLabel = 'Fasts';

    protected static ?string $modelLabel = 'Fasting Tracker Christian';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('fast_name')->label('Fast')->required()->maxLength(180),
                Forms\Components\DatePicker::make('kept_on')->label('Day'),
                Forms\Components\Select::make('rule_name')->label('Rule')->options(['ember' => 'Ember', 'lent' => 'Lent', 'friday' => 'Friday', 'private' => 'Private'])->required(),
                Forms\Components\Toggle::make('kept')->label('Kept'),
                Forms\Components\TextInput::make('broke_with')->label('Broke with')->required()->maxLength(180),
                Forms\Components\TextInput::make('hours')->label('Hours')->numeric(),
                Forms\Components\Textarea::make('intention')->label('Intention')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('fast_name')->label('Fast')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('kept_on')->label('Day')->date()->sortable(),
                Tables\Columns\TextColumn::make('rule_name')->label('Rule')->badge()->searchable(),
                Tables\Columns\IconColumn::make('kept')->label('Kept')->boolean(),
                Tables\Columns\TextColumn::make('broke_with')->label('Broke with')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('hours')->label('Hours')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('intention')->label('Intention')->limit(40)->toggleable(),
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
