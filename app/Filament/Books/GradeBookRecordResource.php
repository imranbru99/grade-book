<?php

namespace App\Filament\Books;

use App\Filament\Books\GradeBookRecordResource\Pages;
use App\Models\GradeBookRecord;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class GradeBookRecordResource extends Resource
{
    protected static ?string $model = GradeBookRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Grade Book';

    protected static ?string $modelLabel = 'Grade Book';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('student_code')->label('Learner code')->required()->maxLength(180),
                Forms\Components\TextInput::make('course_name')->label('Course')->required()->maxLength(180),
                Forms\Components\TextInput::make('fee_balance')->label('Fee balance')->numeric(),
                Forms\Components\TextInput::make('money_amount')->label('Amount')->numeric(),
                Forms\Components\TextInput::make('handler_name')->label('Handler')->required()->maxLength(180),
                Forms\Components\DatePicker::make('renewal_on')->label('Renewal'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('student_code')->label('Learner code')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('course_name')->label('Course')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('fee_balance')->label('Fee balance')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('money_amount')->label('Amount')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('handler_name')->label('Handler')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('renewal_on')->label('Renewal')->date()->sortable(),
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
