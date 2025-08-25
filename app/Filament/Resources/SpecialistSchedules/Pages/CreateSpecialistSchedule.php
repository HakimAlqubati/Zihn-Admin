<?php

namespace App\Filament\Resources\SpecialistSchedules\Pages;

use App\Filament\Resources\SpecialistSchedules\SpecialistScheduleResource;
use Filament\Resources\Pages\CreateRecord;

class CreateSpecialistSchedule extends CreateRecord
{
    protected static string $resource = SpecialistScheduleResource::class;
          protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
