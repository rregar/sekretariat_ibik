{{-- <x-filament-panels::form wire:submit="updateProfile">
    {{ $this->form }}

    <div class="fi-form-actions">
        <div class="flex flex-row-reverse flex-wrap items-center gap-3 fi-ac">
            <x-filament::button type="submit">
                {{ __('filament-edit-profile::default.save') }}
            </x-filament::button>
        </div>
    </div>
</x-filament-panels::form> --}}

<x-filament-panels::form wire:submit="updateProfile">
<x-filament::card>
        <div class="space-y-4">
            <div>
                <h3 class="text-lg font-semibold">Informasi Akun</h3>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <p class="text-sm font-medium text-gray-300">Nama</p>
                    <p class="text-base">{{ auth()->user()->name }}</p>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-300">Email</p>
                    <p class="text-base">{{ auth()->user()->email }}</p>
                </div>
            </div>
        </div>
    </x-filament::card>
</x-filament-panels::form>
