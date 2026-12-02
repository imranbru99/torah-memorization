<?php

namespace App\Filament\Desk;

use App\Filament\Desk\PasukPackResource\Pages;
use App\Models\PasukPack;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PasukPackResource extends Resource
{
    protected static ?string $model = PasukPack::class;

    protected static ?string $navigationIcon = 'heroicon-o-bookmark';

    protected static ?string $navigationLabel = 'Memory';

    protected static ?string $modelLabel = 'Torah Memorization';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('pasuk_ref')->label('Pasuk')->required()->maxLength(180),
                Forms\Components\DatePicker::make('clean_on')->label('Clean recitation'),
                Forms\Components\TextInput::make('teacher_name')->label('Teacher')->required()->maxLength(180),
                Forms\Components\TextInput::make('attempts')->label('Attempts')->numeric(),
                Forms\Components\Toggle::make('clean')->label('Clean'),
                Forms\Components\TextInput::make('parasha')->label('Parasha')->required()->maxLength(180),
                Forms\Components\Textarea::make('stumble')->label('Where you stumbled')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('pasuk_ref')->label('Pasuk')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('clean_on')->label('Clean recitation')->date()->sortable(),
                Tables\Columns\TextColumn::make('teacher_name')->label('Teacher')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('attempts')->label('Attempts')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('clean')->label('Clean')->boolean(),
                Tables\Columns\TextColumn::make('parasha')->label('Parasha')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('stumble')->label('Where you stumbled')->limit(40)->toggleable(),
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
