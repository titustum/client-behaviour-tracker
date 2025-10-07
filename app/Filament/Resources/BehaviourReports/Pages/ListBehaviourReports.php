<?php

namespace App\Filament\Resources\BehaviourReports\Pages;

use App\Filament\Resources\BehaviourReports\BehaviourReportResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBehaviourReports extends ListRecords
{
    protected static string $resource = BehaviourReportResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
