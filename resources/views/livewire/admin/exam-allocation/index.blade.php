<flux:container>
    <div class="mb-6">
        <flux:heading size="lg">Daftar Alokasi Peserta Ujian</flux:heading>
        <flux:subheading>Kelola alokasi peserta ujian yang telah dibuat.</flux:subheading>
    </div>

    {{-- Pesan Status (Sukses/Gagal) --}}
    @if (session()->has('success'))
        <div class="p-4 mb-4 rounded-xl bg-green-50 border border-green-400 text-green-800 shadow-md">
            <p class="font-bold">Aksi Berhasil!</p>
            <p class="text-sm">{{ session('success') }}</p>
        </div>
    @elseif (session()->has('error'))
        <div class="p-4 mb-4 rounded-xl bg-red-50 border border-red-400 text-red-800 shadow-md">
            <p class="font-bold">Aksi Gagal!</p>
            <p class="text-sm">{{ session('error') }}</p>
        </div>
    @endif

    {{-- Filter dan Pencarian --}}
    <div class="flex flex-col md:flex-row justify-between items-center mb-6 space-y-4 md:space-y-0">
        <div class="w-full md:w-1/3">
            <input type="text"
                   wire:model.live.debounce.300ms="search"
                   placeholder="Cari NIM, Nama Mahasiswa, atau Mata Kuliah..."
                   class="w-full py-2.5 px-4 border border-gray-300 rounded-lg shadow-sm focus:ring-teal-500 focus:border-teal-500 transition duration-150">
        </div>
        {{-- Tombol Tambah (Link ke Halaman Form Massal) --}}
        <div>
            <flux:button href="{{ route('admin.exam-allocations.create') }}" variant="primary">
                <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                Alokasi Peserta Baru (Massal)
            </flux:button>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 shadow-lg rounded-lg overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
            <thead class="bg-gray-50 dark:bg-gray-700">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">NIM</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Nama Mahasiswa</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Semester</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Mata Kuliah</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Waktu Ujian</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                @forelse ($allocations as $allocation)
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">{{ $allocation->nim_nip }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300">{{ $allocation->user_name }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300">{{ $allocation->semester }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300">{{ $allocation->subject_name }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300">
                        {{ \Carbon\Carbon::parse($allocation->start_time)->isoFormat('DD MMMM YYYY, HH:mm') }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                        <flux:button href="{{ route('admin.exam-allocations.edit', ['examAllocation' => $allocation->allocation_id]) }}" variant="outline" size="sm" color="blue">Edit</flux:button>
                        <flux:button wire:click="deleteAllocation({{ $allocation->allocation_id }})" wire:confirm="Apakah Anda yakin ingin menghapus alokasi untuk NIM {{ $allocation->nim_nip }} dari ujian ini?" variant="danger" size="sm">Hapus</flux:button>
                    </td>
                </tr>

                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400 text-lg">
                            Tidak ada data alokasi yang ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $allocations->links() }}
    </div>
</flux:container>
