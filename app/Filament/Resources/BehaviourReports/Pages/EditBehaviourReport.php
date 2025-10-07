<?php

namespace App\Filament\Resources\BehaviourReports\Pages;

use App\Filament\Resources\BehaviourReports\BehaviourReportResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditBehaviourReport extends EditRecord
{
    protected static string $resource = BehaviourReportResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
