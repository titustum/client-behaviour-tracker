<?php

namespace App\Filament\Resources\BehaviourReports\Pages;

use App\Filament\Resources\BehaviourReports\BehaviourReportResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewBehaviourReport extends ViewRecord
{
    protected static string $resource = BehaviourReportResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
