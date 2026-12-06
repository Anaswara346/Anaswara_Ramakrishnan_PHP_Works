
<x-filament-panels::page>

    <x-filament::section>
        <x-slot name="heading">
            Add Copies to Existing Book
        </x-slot>

        <x-slot name="description">
            Select an existing book and specify how many additional physical copies you want to add.
        </x-slot>

        <form wire:submit="addCopies" class="space-y-6 mt-6">

            {{ $this->form }}

            <div style="margin-top: 35px; display: flex; justify-content: flex-end;">
                <x-filament::button
                    type="submit"
                    icon="heroicon-o-plus"
                >
                    Add Copies
                </x-filament::button>
            </div>

        </form>
    </x-filament::section>

</x-filament-panels::page>
