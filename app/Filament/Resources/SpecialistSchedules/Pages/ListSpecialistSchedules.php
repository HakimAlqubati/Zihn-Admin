<?php

namespace App\Filament\Resources\SpecialistSchedules\Pages;

use App\Filament\Resources\SpecialistSchedules\SpecialistScheduleResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSpecialistSchedules extends ListRecords
{
    protected static string $resource = SpecialistScheduleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
