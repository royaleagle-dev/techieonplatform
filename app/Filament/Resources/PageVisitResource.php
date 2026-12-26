<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PageVisitResource\Pages;
use App\Models\PageVisit;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\Summarizers\Sum;
use Filament\Tables\Grouping\Group;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class PageVisitResource extends Resource
{
    protected static ?string $model = PageVisit::class;

    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';

    protected static ?string $navigationLabel = 'Page Visits';

    protected static ?string $modelLabel = 'Page Visit';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('last_visited_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('visit_date')
                    ->label('Day')
                    ->date('D, M j, Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('route_name')
                    ->label('Page')
                    ->formatStateUsing(fn (?string $state, PageVisit $record): string => $record->page_label)
                    ->description(fn (PageVisit $record): string => $record->path)
                    ->sortable(),
                Tables\Columns\TextColumn::make('user_email')
                    ->label('User')
                    ->placeholder('Anonymous visitor')
                    ->searchable()
                    ->copyable(),
                Tables\Columns\TextColumn::make('visitor_id')
                    ->label('Visitor ID')
                    ->formatStateUsing(fn (string $state): string => substr($state, 0, 8))
                    ->tooltip(fn (PageVisit $record): string => $record->visitor_id)
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('visits')
                    ->label('Views')
                    ->numeric()
                    ->sortable()
                    ->summarize(Sum::make()->label('Total views')),
                Tables\Columns\TextColumn::make('first_visited_at')
                    ->label('First view')
                    ->time('g:i A')
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('last_visited_at')
                    ->label('Last view')
                    ->dateTime('M j, g:i A')
                    ->sortable(),
            ])
            ->groups([
                Group::make('route_name')
                    ->label('Page')
                    ->getTitleFromRecordUsing(fn (PageVisit $record): string => $record->page_label),
                Group::make('visit_date')
                    ->label('Day')
                    ->date(),
                Group::make('user_email')
                    ->label('User'),
            ])
            ->filters([
                Tables\Filters\Filter::make('visit_date')
                    ->form([
                        Forms\Components\DatePicker::make('from')->label('From'),
                        Forms\Components\DatePicker::make('until')->label('Until'),
                    ])
                    ->query(fn (Builder $query, array $data): Builder => $query
                        ->when($data['from'] ?? null, fn (Builder $q, $date) => $q->whereDate('visit_date', '>=', $date))
                        ->when($data['until'] ?? null, fn (Builder $q, $date) => $q->whereDate('visit_date', '<=', $date)))
                    ->indicateUsing(function (array $data): array {
                        $indicators = [];
                        if ($data['from'] ?? null) {
                            $indicators[] = 'From '.$data['from'];
                        }
                        if ($data['until'] ?? null) {
                            $indicators[] = 'Until '.$data['until'];
                        }

                        return $indicators;
                    }),
                Tables\Filters\SelectFilter::make('route_name')
                    ->label('Page')
                    ->options(PageVisit::PAGE_LABELS),
                Tables\Filters\TernaryFilter::make('user_email')
                    ->label('Visitor type')
                    ->placeholder('All visitors')
                    ->trueLabel('Signed-in users only')
                    ->falseLabel('Anonymous only')
                    ->queries(
                        true: fn (Builder $query) => $query->whereNotNull('user_email'),
                        false: fn (Builder $query) => $query->whereNull('user_email'),
                    ),
            ])
            ->actions([])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getWidgets(): array
    {
        return [
            PageVisitResource\Widgets\PageVisitStats::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPageVisits::route('/'),
        ];
    }
}
