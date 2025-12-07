<flux:container>
    <div class="mb-6">
        <flux:heading size="lg">Daftar Mata Kuliah</flux:heading>
        <flux:subheading>Kelola mata kuliah yang telah dibuat.</flux:subheading>
    </div>

    <div class="mb-6">
        <flux:button href="{{ route('admin.subjects.create') }}" variant="primary">Buat Mata Kuliah Baru</flux:button>
    </div>

    <div class="bg-white dark:bg-gray-800 shadow-lg rounded-lg overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
            <thead class="bg-gray-50 dark:bg-gray-700">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Kode</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Nama</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Semester</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                @foreach ( $subjects as $subject )
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">{{ $subject->code }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300">{{ $subject->name }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300">{{ $subject->semester }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                        <flux:button href="{{ route('admin.subjects.edit', $subject) }}" variant="outline" size="sm" color="blue">Edit</flux:button>
                        <flux:button wire:click="delete({{ $subject->id }})" wire:confirm="Apakah Anda yakin ingin menghapus mata kuliah ini?" variant="danger" size="sm">Delete</flux:button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $subjects->links() }}
    </div>
</flux:container>
