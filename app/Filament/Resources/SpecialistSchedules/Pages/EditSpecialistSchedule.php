<?php

namespace App\Filament\Resources\SpecialistSchedules\Pages;

use App\Filament\Resources\SpecialistSchedules\SpecialistScheduleResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditSpecialistSchedule extends EditRecord
{
    protected static string $resource = SpecialistScheduleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
