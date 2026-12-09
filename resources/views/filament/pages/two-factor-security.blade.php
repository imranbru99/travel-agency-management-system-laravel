<x-filament-panels::page>
    <div class="max-w-xl space-y-6">
        <x-filament::section heading="Two-Factor Authentication (TOTP)" description="Protect your staff account using Google Authenticator, Authy, or 1Password.">
            @if(auth()->user()?->hasTwoFactorEnabled())
                <div class="space-y-4">
                    <div class="rounded-xl bg-emerald-50 dark:bg-emerald-950/50 border border-emerald-200 dark:border-emerald-800 p-4 text-sm text-emerald-800 dark:text-emerald-200">
                        2FA is currently <strong>active</strong> on your account (confirmed {{ auth()->user()->two_factor_confirmed_at->diffForHumans() }}).
                    </div>
                    <x-filament::button color="danger" wire:click="disableTwoFactor" wire:confirm="Disable Two-Factor Authentication?">
                        Disable 2FA
                    </x-filament::button>
                </div>
            @elseif($pendingSecret)
                <div class="space-y-4">
                    <p class="text-sm text-gray-600 dark:text-gray-300">Scan this QR code in your authenticator app or enter the secret key manually:</p>
                    <div class="inline-block bg-white p-4 rounded-xl border">{!! $qrSvg !!}</div>
                    <p class="text-xs font-mono bg-gray-100 dark:bg-gray-800 px-3 py-2 rounded-lg select-all">Secret: {{ $pendingSecret }}</p>
                    <div class="flex items-center gap-3">
                        <input type="text" wire:model="verificationCode" placeholder="Enter 6-digit code"
                               class="rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 px-3 py-2 text-sm font-mono w-48">
                        <x-filament::button wire:click="confirmSetup">Confirm & Enable</x-filament::button>
                    </div>
                </div>
            @else
                <div class="space-y-4">
                    <p class="text-sm text-gray-600 dark:text-gray-300">2FA is not yet enabled on your account. Recommended for all Admin, Owner, Manager, and Accountant roles.</p>
                    <x-filament::button wire:click="startSetup">Enable Two-Factor Authentication</x-filament::button>
                </div>
            @endif
        </x-filament::section>
    </div>
</x-filament-panels::page>
