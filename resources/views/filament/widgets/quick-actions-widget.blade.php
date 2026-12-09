<x-filament-widgets::widget>
    <x-filament::section heading="Quick Actions">
        <div class="flex flex-wrap gap-2">
            @if(auth()->user()?->can('leads.create'))
                <x-filament::button tag="a" href="{{ \App\Filament\Resources\LeadResource::getUrl('create') }}" icon="heroicon-o-plus" size="sm">
                    New Lead
                </x-filament::button>
            @endif
            @if(auth()->user()?->can('customers.create'))
                <x-filament::button tag="a" href="{{ \App\Filament\Resources\CustomerResource::getUrl('create') }}" color="gray" icon="heroicon-o-user-plus" size="sm">
                    New Customer
                </x-filament::button>
            @endif
            @if(auth()->user()?->can('visa.create'))
                <x-filament::button tag="a" href="{{ \App\Filament\Resources\VisaFileResource::getUrl('create') }}" color="info" icon="heroicon-o-identification" size="sm">
                    New Visa File
                </x-filament::button>
            @endif
            @if(auth()->user()?->can('hotel_bookings.create'))
                <x-filament::button tag="a" href="{{ \App\Filament\Resources\HotelBookingResource::getUrl('create') }}" color="warning" icon="heroicon-o-building-storefront" size="sm">
                    New Hotel Booking
                </x-filament::button>
            @endif
            @if(auth()->user()?->can('receipts.create'))
                <x-filament::button tag="a" href="{{ \App\Filament\Resources\ReceiptResource::getUrl('index') }}" color="success" icon="heroicon-o-banknotes" size="sm">
                    Receive Payment
                </x-filament::button>
            @endif
            @if(auth()->user()?->can('reports.view'))
                <x-filament::button tag="a" href="{{ \App\Filament\Pages\FinancialReportsCenter::getUrl() }}" color="gray" icon="heroicon-o-chart-bar" size="sm">
                    Reports Center
                </x-filament::button>
            @endif
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
