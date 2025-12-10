<flux:container>
    {{-- Header --}}
    <div class="mb-6">
        <flux:heading size="lg">Manajemen Peserta Ujian</flux:heading>
        <flux:subheading>Filter, cari, edit, atau hapus alokasi peserta ujian.</flux:subheading>
    </div>

        {{-- Pesan Status --}}
    {{-- @if ($successMessage)
        <flux:callout variant="success" class="mb-6">
            <p class="font-bold">Sukses!</p>
            <p class="text-sm mt-1">{!! nl2br(e($successMessage)) !!}</p>
        </flux:callout>
    @endif
    @if ($errorMessage)
        <flux:callout variant="danger" class="mb-6">
            <p class="font-bold">Gagal!</p>
            <p class="text-sm mt-1">{!! nl2br(e($errorMessage)) !!}</p>
        </flux:callout>
    @endif --}}
    {{-- Pesan Status --}}
    @if (session()->has('success'))
        <flux:callout variant="success" class="mb-6">{{ session('success') }}</flux:callout>
    @endif
    @if (session()->has('error'))
        <flux:callout variant="danger" class="mb-6">{{ session('error') }}</flux:callout>
    @endif

    {{-- Filter, Pencarian, dan Aksi --}}
    <div class="flex flex-col md:flex-row justify-between items-center mb-6 space-y-4 md:space-y-0">
        
        {{-- Filter & Search Group --}}
        <div class="flex flex-col sm:flex-row space-y-3 sm:space-y-0 sm:space-x-4 w-full md:w-2/3">
            {{-- FILTER JADWAL --}}
            <flux:select wire:model.live="filterExamId" class="w-full sm:w-1/2" placeholder="-- Filter Berdasarkan Ujian --">
                <option value="">-- Tampilkan Semua Ujian --</option>
                @foreach ($examsForFilter as $exam)
                    <option value="{{ $exam->id }}">
                        [{{ $exam->subject->code }}] {{ $exam->subject->name }} ({{ \Carbon\Carbon::parse($exam->start_time)->format('d/m H:i') }})
                    </option>
                @endforeach
            </flux:select>
            
            {{-- SEARCH --}}
            <flux:input type="text" 
                    wire:model.live.debounce.300ms="search"
                    placeholder="Cari NIM, Nama, atau Mata Kuliah..."
                    class="w-full sm:w-1/2"/>
        </div>

        {{-- Tombol Tambah --}}
        <div class="w-full md:w-auto flex justify-end">
            <flux:button href="{{ route('admin.exam-allocations.create') }}" wire:navigate variant="primary" color="danger">
                <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
                Alokasi Peserta Baru (Massal)
            </flux:button>
        </div>
    </div>

    {{-- Tabel Data --}}
    <div class="overflow-x-auto rounded-xl shadow-lg border dark:bg-gray-800 dark:border-gray-500">
        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 ">
            <thead class="bg-gray-50 dark:bg-gray-700">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-bold dark:text-gray-300  text-gray-500 uppercase tracking-wider">NIM</th>
                    <th class="px-6 py-3 text-left text-xs font-bold dark:text-gray-300 text-gray-500 uppercase tracking-wider">Nama Mahasiswa</th>
                    <th class="px-6 py-3 text-left text-xs font-bold dark:text-gray-300 text-gray-500 uppercase tracking-wider">Mata Kuliah</th>
                    <th class="px-6 py-3 text-left text-xs font-bold dark:text-gray-300 text-gray-500 uppercase tracking-wider">Waktu & Ruangan</th>
                    <th class="px-6 py-3 text-center text-xs font-bold dark:text-gray-300 text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                @forelse ($allocations as $allocation)
                    <tr class="hover:bg-gray-50 text-white transition dark:hover:bg-gray-600 duration-150">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-gray-300">{{ $allocation->nim_nip }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 dark:text-gray-300">{{ $allocation->user_name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 dark:text-gray-300">{{ $allocation->subject_name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300">
                            {{ \Carbon\Carbon::parse($allocation->start_time)->isoFormat('HH:mm') }} | {{ $allocation->room_name ?? 'N/A' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium space-x-2">
                            
                            {{-- Tautan EDIT BARU --}}
                            <flux:button href="{{ route('admin.exam-allocations.edit', $allocation->allocation_id) }}"
                                        wire:navigate
                                        variant="outline" size="sm" class="text-xs">
                                Edit
                            </flux:button>
                            
                            {{-- Tombol Hapus --}}
                            <flux:button 
                                wire:click="deleteAllocation({{ $allocation->allocation_id }})" 
                                wire:confirm="Yakin ingin menghapus alokasi NIM {{ $allocation->nim_nip }}?"
                                variant="danger" size="sm" class="text-xs">
                                Hapus
                            </flux:button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-gray-500 text-lg">
                            Tidak ada data alokasi yang ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Paginasi --}}
    <div class="mt-4">
        {{ $allocations->links() }}
    </div>
</flux:container>
