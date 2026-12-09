<?php

namespace App\Filament\Pages;

use App\Modules\Umrah\Models\UmrahGroup;
use App\Modules\Umrah\Models\UmrahPassenger;
use App\Modules\Umrah\Models\UmrahRoom;
use App\Modules\Umrah\Services\UmrahService;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use InvalidArgumentException;

class UmrahRoomingBoard extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-home-modern';

    protected static ?string $navigationGroup = 'Operations';

    protected static ?string $navigationLabel = 'Umrah Rooming Board';

    protected static ?int $navigationSort = 5;

    protected static string $view = 'filament.pages.umrah-rooming-board';

    public ?int $selectedGroupId = null;

    public string $city = 'makkah';

    public static function canAccess(): bool
    {
        $user = Auth::user();

        return $user !== null && ($user->can('umrah.view') || $user->can('umrah.view_any'));
    }

    public function mount(): void
    {
        $this->selectedGroupId = UmrahGroup::query()->orderBy('departure_date')->value('id');
    }

    /**
     * @return Collection<int, UmrahGroup>
     */
    public function getGroupsProperty(): Collection
    {
        return UmrahGroup::query()->orderBy('departure_date')->get();
    }

    /**
     * @return Collection<int, UmrahRoom>
     */
    public function getRoomsProperty(): Collection
    {
        if ($this->selectedGroupId === null) {
            return collect();
        }

        return UmrahRoom::query()
            ->where('umrah_group_id', $this->selectedGroupId)
            ->where('city', $this->city)
            ->with(['makkahPassengers.customer', 'madinahPassengers.customer'])
            ->orderBy('room_number')
            ->get();
    }

    /**
     * @return Collection<int, UmrahPassenger>
     */
    public function getUnassignedPassengersProperty(): Collection
    {
        if ($this->selectedGroupId === null) {
            return collect();
        }

        $column = $this->city === 'madinah' ? 'madinah_room_id' : 'makkah_room_id';

        return UmrahPassenger::query()
            ->where('umrah_group_id', $this->selectedGroupId)
            ->where('status', '!=', 'cancelled')
            ->whereNull($column)
            ->with('customer')
            ->get();
    }

    public function assignToRoom(int $passengerId, int $roomId, UmrahService $service): void
    {
        try {
            $passenger = UmrahPassenger::query()->findOrFail($passengerId);
            $room = UmrahRoom::query()->findOrFail($roomId);
            $service->assignRoom($passenger, $room);
            Notification::make()->title("Assigned {$passenger->customer->name} to Room {$room->room_number}")->success()->send();
        } catch (InvalidArgumentException $e) {
            Notification::make()->title($e->getMessage())->danger()->send();
        }
    }

    public function unassignPassenger(int $passengerId): void
    {
        $passenger = UmrahPassenger::query()->findOrFail($passengerId);
        $column = $this->city === 'madinah' ? 'madinah_room_id' : 'makkah_room_id';
        $passenger->update([$column => null]);
        Notification::make()->title("Unassigned {$passenger->customer->name}")->info()->send();
    }
}
