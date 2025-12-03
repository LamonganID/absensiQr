<x-layouts.app.sidebar :title="'Edit'">
    <flux:main>
        @livewire('admin.exam-form', ['exam' => $exam])
    </flux:main>
</x-layouts.app.sidebar>