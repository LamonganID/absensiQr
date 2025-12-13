<flux:container>
{{-- Header --}}
<div class="mb-6">
    <flux:heading size="lg" class="dark:text-white">Laporan & Rekapitulasi Alokasi Ujian</flux:heading>
    <flux:subheading class="dark:text-gray-300">Tampilan komprehensif alokasi peserta, dilengkapi dengan filter per ujian dan ruangan.</flux:subheading>
</div>

{{-- Filter Group --}}
<div class="bg-white dark:bg-gray-700 p-6 rounded-xl shadow-lg mb-8 border border-gray-200 dark:border-gray-600 flex flex-col md:flex-row gap-4 items-end">
    
    {{-- FILTER JADWAL --}}
    <flux:field>
        <flux:label>Filter Jadwal Ujian</flux:label>
        <flux:select wire:model.live="filterExamId" placeholder="-- Semua Ujian --">
            <option value="">-- Semua Ujian --</option>
            @foreach ($exams as $exam)
                <option value="{{ $exam->id }}">
                    [{{ $exam->subject->code }}] {{ $exam->subject->name }} ({{ \Carbon\Carbon::parse($exam->start_time)->format('d/m H:i') }})
                </option>
            @endforeach
        </flux:select>
    </flux:field>

    {{-- FILTER RUANGAN --}}
    <flux:field>
        <flux:label>Filter Ruangan</flux:label>
        <flux:select wire:model.live="filterRoomId" placeholder="-- Semua Ruangan --">
            <option value="">-- Semua Ruangan --</option>
            @foreach ($rooms as $room)
                <option value="{{ $room->id }}">{{ $room->name }} (Kapasitas: {{ $room->capacity }})</option>
            @endforeach
        </flux:select>
    </flux:field>

    {{-- Padding/Spacer --}}
    <div class="flex items-end">
        <flux:button wire:click="$set('filterExamId', ''); $set('filterRoomId', '')" variant="outline" class="w-full">
            Reset Filter
        </flux:button>
    </div>
</div>

{{-- Metrik Ringkasan (Metrics Card) --}}
<flux:heading size="md" class="mb-4 text-gray-700 dark:text-gray-300">Ringkasan Statistik</flux:heading>
<div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-8">

    {{-- Total Alokasi (Baris Data) --}}
    <div class="p-6 bg-gradient-to-br from-indigo-50 to-indigo-100 dark:from-indigo-900 dark:to-indigo-800 border-l-4 border-indigo-500 rounded-lg shadow-md hover:shadow-xl transition duration-300 ease-in-out">
        <flux:icon name="clipboard-document-list" class="w-6 h-6 text-indigo-700 dark:text-indigo-300 mb-2" />
        <p class="text-sm font-semibold uppercase text-indigo-700 dark:text-indigo-300">Total Alokasi Ditemukan</p>
        <p class="text-3xl font-bold text-indigo-900 dark:text-indigo-100">{{ number_format($metrics['total_allocated']) }}</p>
        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Total baris data alokasi.</p>
    </div>

    {{-- Mahasiswa Unik --}}
    <div class="p-6 bg-gradient-to-br from-emerald-50 to-emerald-100 dark:from-emerald-900 dark:to-emerald-800 border-l-4 border-emerald-500 rounded-lg shadow-md hover:shadow-xl transition duration-300 ease-in-out">
        <flux:icon name="user-group" class="w-6 h-6 text-emerald-700 dark:text-emerald-300 mb-2" />
        <p class="text-sm font-semibold uppercase text-emerald-700 dark:text-emerald-300">Peserta Unik Dialokasikan</p>
        <p class="text-3xl font-bold text-emerald-900 dark:text-emerald-100">{{ number_format($metrics['unique_students']) }}</p>
        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Jumlah NIM unik.</p>
    </div>

    {{-- Ruangan Digunakan --}}
    <div class="p-6 bg-gradient-to-br from-yellow-50 to-yellow-100 dark:from-yellow-900 dark:to-yellow-800 border-l-4 border-yellow-500 rounded-lg shadow-md hover:shadow-xl transition duration-300 ease-in-out">
        <flux:icon name="building-office" class="w-6 h-6 text-yellow-700 dark:text-yellow-300 mb-2" />
        <p class="text-sm font-semibold uppercase text-yellow-700 dark:text-yellow-300">Ruangan Terpakai (Filter)</p>
        <p class="text-3xl font-bold text-yellow-900 dark:text-yellow-100">{{ number_format($metrics['rooms_used']) }}</p>
        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Jumlah ruangan unik yang teralokasi.</p>
    </div>
</div>


{{-- Tabel Data Laporan --}}
<flux:heading size="md" class="mb-4 text-gray-700">Detail Alokasi</flux:heading>
<div class="overflow-x-auto rounded-xl shadow-lg border border-gray-200 bg-white">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
            <tr>
                <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider hidden md:table-cell">NIM</th>
                <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Nama Mahasiswa</th>
                <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Mata Kuliah</th>
                <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Waktu Ujian</th>
                <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Ruangan</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @forelse ($allocations as $allocation)
                <tr class="hover:bg-gray-50 transition duration-200 ease-in-out {{ $loop->even ? 'bg-gray-50' : 'bg-white' }}">
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 hidden md:table-cell">{{ $allocation->nim_nip }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $allocation->user_name }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                        {{ $allocation->subject_name }} ({{ $allocation->subject_code }})
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ \Carbon\Carbon::parse($allocation->start_time)->isoFormat('dddd, D MMMM YYYY H:mm') }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-indigo-700">
                        {{ $allocation->room_name ?? 'BELUM DIALOKASIKAN' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-gray-500 text-lg">
                        <div class="flex flex-col items-center justify-center space-y-2">
                            <flux:icon name="exclamation-triangle" class="w-8 h-8 text-gray-400" />
                            <span>Tidak ada data alokasi yang ditemukan berdasarkan filter yang diterapkan.</span>
                        </div>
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