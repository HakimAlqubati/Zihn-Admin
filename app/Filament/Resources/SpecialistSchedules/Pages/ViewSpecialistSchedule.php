<?php

namespace App\Filament\Resources\SpecialistSchedules\Pages;

use App\Filament\Resources\SpecialistSchedules\SpecialistScheduleResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewSpecialistSchedule extends ViewRecord
{
    protected static string $resource = SpecialistScheduleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
