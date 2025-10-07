<?php

namespace App\Filament\Resources\BehaviourReports\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class BehaviourReportInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('client_id')
                    ->numeric(),
                TextEntry::make('user_id')
                    ->numeric(),
                TextEntry::make('report_date')
                    ->date(),
                IconEntry::make('behaviour_occurred')
                    ->boolean(),
                TextEntry::make('time_of_day')
                    ->placeholder('-'),
                TextEntry::make('location')
                    ->placeholder('-'),
                TextEntry::make('location_other')
                    ->placeholder('-'),
                TextEntry::make('behaviour_type')
                    ->placeholder('-'),
                TextEntry::make('behaviour_type_other')
                    ->placeholder('-'),
                TextEntry::make('trigger')
                    ->placeholder('-'),
                TextEntry::make('trigger_other')
                    ->placeholder('-'),
                TextEntry::make('outcome')
                    ->placeholder('-'),
                TextEntry::make('outcome_other')
                    ->placeholder('-'),
                TextEntry::make('overnight_status')
                    ->placeholder('-'),
                TextEntry::make('overnight_notes')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
