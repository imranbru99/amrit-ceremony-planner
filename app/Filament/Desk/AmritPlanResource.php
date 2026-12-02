<?php

namespace App\Filament\Desk;

use App\Filament\Desk\AmritPlanResource\Pages;
use App\Models\AmritPlan;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class AmritPlanResource extends Resource
{
    protected static ?string $model = AmritPlan::class;

    protected static ?string $navigationIcon = 'heroicon-o-flag';

    protected static ?string $navigationLabel = 'Amrit';

    protected static ?string $modelLabel = 'Amrit Ceremony Planner';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('candidate_name')->label('Candidate')->required()->maxLength(180),
                Forms\Components\DatePicker::make('ceremony_on')->label('Date'),
                Forms\Components\TextInput::make('gurdwara_name')->label('Gurdwara')->required()->maxLength(180),
                Forms\Components\Toggle::make('nitnem_ready')->label('Nitnem ready'),
                Forms\Components\TextInput::make('guide_name')->label('Guide')->required()->maxLength(180),
                Forms\Components\Toggle::make('family_told')->label('Family told'),
                Forms\Components\Textarea::make('prep')->label('Preparation')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('candidate_name')->label('Candidate')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('ceremony_on')->label('Date')->date()->sortable(),
                Tables\Columns\TextColumn::make('gurdwara_name')->label('Gurdwara')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('nitnem_ready')->label('Nitnem ready')->boolean(),
                Tables\Columns\TextColumn::make('guide_name')->label('Guide')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('family_told')->label('Family told')->boolean(),
                Tables\Columns\TextColumn::make('prep')->label('Preparation')->limit(40)->toggleable(),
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
