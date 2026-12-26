<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CoursePriceResource\Pages;
use App\Models\CoursePrice;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CoursePriceResource extends Resource
{
    protected static ?string $model = CoursePrice::class;

    protected static ?string $navigationIcon = 'heroicon-o-currency-dollar';

    protected static ?string $navigationLabel = 'Course Prices';

    protected static ?string $modelLabel = 'Course Price';

    protected static ?string $pluralModelLabel = 'Course Prices';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('course_name')
                    ->label('Course')
                    ->options(static::courseOptions())
                    ->searchable()
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->columnSpanFull(),

                Forms\Components\TextInput::make('physical_price')
                    ->label('Physical price')
                    ->numeric()
                    ->prefix('₦')
                    ->helperText('Price for physical / on-site training.'),

                Forms\Components\TextInput::make('online_price')
                    ->label('Online price')
                    ->numeric()
                    ->prefix('₦')
                    ->helperText('Price for online training.'),
            ])
            ->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('course_name')
                    ->label('Course')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('physical_price')
                    ->label('Physical')
                    ->money('NGN')
                    ->sortable(),
                Tables\Columns\TextColumn::make('online_price')
                    ->label('Online')
                    ->money('NGN')
                    ->sortable(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Updated')
                    ->since()
                    ->sortable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('course_name');
    }

    public static function courseOptions(): array
    {
        return collect(config('courses.names', []))
            ->map(fn (array $courses) => collect($courses)
                ->mapWithKeys(fn (string $course) => [$course => $course])
                ->all())
            ->all();
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCoursePrices::route('/'),
            'create' => Pages\CreateCoursePrice::route('/create'),
            'edit' => Pages\EditCoursePrice::route('/{record}/edit'),
        ];
    }
}
