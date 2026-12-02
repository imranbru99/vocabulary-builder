<?php

namespace App\Filament\Desk;

use App\Filament\Desk\VocabWordResource\Pages;
use App\Models\VocabWord;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class VocabWordResource extends Resource
{
    protected static ?string $model = VocabWord::class;

    protected static ?string $navigationIcon = 'heroicon-o-language';

    protected static ?string $navigationLabel = 'Words';

    protected static ?string $modelLabel = 'Vocabulary Builder';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('word')->label('Word')->required()->maxLength(180),
                Forms\Components\TextInput::make('gloss')->label('Gloss')->required()->maxLength(180),
                Forms\Components\Textarea::make('example')->label('Your example')->rows(4)->columnSpanFull(),
                Forms\Components\Toggle::make('said_aloud')->label('Said aloud'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('word')->label('Word')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('gloss')->label('Gloss')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('example')->label('Your example')->limit(40)->toggleable(),
                Tables\Columns\IconColumn::make('said_aloud')->label('Said aloud')->boolean(),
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
