@props([
    'edit',
    'delete',
    'alert'
])

<flux:dropdown>
    <flux:button icon="ellipsis-horizontal" />

        <flux:menu>
            <flux:menu.item icon="pencil" href="{{ $edit }}">Edit</flux:menu.item>

            <flux:menu.separator />

            <flux:menu.item variant="danger" icon="trash" wire:click="{{ $delete }}"
            wire:confirm="Yakin ingin menghapus {{ $alert }}?">Delete</flux:menu.item>
        </flux:menu>
</flux:dropdown>