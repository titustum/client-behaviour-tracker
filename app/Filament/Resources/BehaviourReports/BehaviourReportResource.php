<?php

namespace App\Filament\Resources\BehaviourReports;

use App\Filament\Resources\BehaviourReports\Pages\CreateBehaviourReport;
use App\Filament\Resources\BehaviourReports\Pages\EditBehaviourReport;
use App\Filament\Resources\BehaviourReports\Pages\ListBehaviourReports;
use App\Filament\Resources\BehaviourReports\Pages\ViewBehaviourReport;
use App\Filament\Resources\BehaviourReports\Schemas\BehaviourReportForm;
use App\Filament\Resources\BehaviourReports\Schemas\BehaviourReportInfolist;
use App\Filament\Resources\BehaviourReports\Tables\BehaviourReportsTable;
use App\Models\BehaviourReport;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class BehaviourReportResource extends Resource
{
    protected static ?string $model = BehaviourReport::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'report_date';

    public static function form(Schema $schema): Schema
    {
        return BehaviourReportForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return BehaviourReportInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BehaviourReportsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBehaviourReports::route('/'),
            'create' => CreateBehaviourReport::route('/create'),
            'view' => ViewBehaviourReport::route('/{record}'),
            'edit' => EditBehaviourReport::route('/{record}/edit'),
        ];
    }

    public static function mutateFormDataBeforeCreate(array $data): array
    {
        $data['user_id'] = Auth::id();
        return $data;
    }


}
