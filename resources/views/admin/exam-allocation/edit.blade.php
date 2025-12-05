<x-layouts.app.sidebar title="Edit Alokasi Ujian">
    <flux:main>
        @livewire('admin.exam-allocation-form', ['examAllocation' => $examAllocation])
    </flux:main>
</x-layouts.app.sidebar>