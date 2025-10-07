<?php

namespace App\Filament\Resources\BehaviourReports\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class BehaviourReportsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('client_id')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('user_id')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('report_date')
                    ->date()
                    ->sortable(),
                IconColumn::make('behaviour_occurred')
                    ->boolean(),
                TextColumn::make('time_of_day')
                    ->searchable(),
                TextColumn::make('location')
                    ->searchable(),
                TextColumn::make('location_other')
                    ->searchable(),
                TextColumn::make('behaviour_type')
                    ->searchable(),
                TextColumn::make('behaviour_type_other')
                    ->searchable(),
                TextColumn::make('trigger')
                    ->searchable(),
                TextColumn::make('trigger_other')
                    ->searchable(),
                TextColumn::make('outcome')
                    ->searchable(),
                TextColumn::make('outcome_other')
                    ->searchable(),
                TextColumn::make('overnight_status')
                    ->searchable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
