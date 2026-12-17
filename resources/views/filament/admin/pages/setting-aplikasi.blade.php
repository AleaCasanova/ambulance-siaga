<x-filament-panels::page>
    <form wire:submit="save" style="display: flex; flex-direction: column; gap: 1.25rem;">
        {{ $this->form }}

        <div style="display: flex; justify-content: flex-end; gap: 0.75rem;">
            <x-filament::button type="submit">
                Simpan Pengaturan
            </x-filament::button>
        </div>
    </form>
</x-filament-panels::page>
