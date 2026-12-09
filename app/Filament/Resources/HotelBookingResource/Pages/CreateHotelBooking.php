<?php

namespace App\Filament\Resources\HotelBookingResource\Pages;

use App\Filament\Resources\HotelBookingResource;
use App\Modules\Hotels\Models\HotelBooking;
use App\Modules\Hotels\Services\HotelBookingService;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

class CreateHotelBooking extends CreateRecord
{
    protected static string $resource = HotelBookingResource::class;

    protected function afterCreate(): void
    {
        /** @var HotelBooking $record */
        $record = $this->record;
        if (app(HotelBookingService::class)->hasOverlap($record)) {
            Notification::make()
                ->title('Overlapping Hotel Booking Warning')
                ->body('This customer already has another active booking at this hotel on overlapping dates.')
                ->warning()
                ->send();
        }
    }
}
