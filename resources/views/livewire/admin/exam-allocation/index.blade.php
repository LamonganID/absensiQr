<div class="max-w-7xl mx-auto p-6 lg:p-10 bg-gray-50 min-h-screen">

<div class="bg-white rounded-3xl shadow-xl overflow-hidden border border-gray-200">

    {{-- Header Halaman --}}
    <div class="p-8 bg-gradient-to-r from-teal-600 to-cyan-700">
        <h2 class="text-4xl font-black text-white flex items-center">
            <svg class="h-10 w-10 text-white mr-4 shadow-lg p-1 bg-white/20 rounded-full" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 10h16M4 14h16M4 18h16" />
            </svg>
            Manajemen Peserta Ujian
        </h2>
        <p class="text-base text-teal-100 mt-2">Daftar lengkap alokasi peserta ujian. Gunakan fitur pencarian untuk menemukan alokasi spesifik.</p>
    </div>

    <div class="p-8">
        {{-- Pesan Status (Sukses/Gagal) --}}
        @if (session()->has('success'))
            <div class="p-4 mb-4 rounded-xl bg-green-50 border border-green-400 text-green-800 shadow-md">
                <p class="font-bold">Aksi Berhasil!</p>
                <p class="text-sm">{{ session('success') }}</p>
            </div>
        @endif
        @if (session()->has('error'))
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
                {{-- Ganti 'admin.exam-allocations.create' dengan nama route Anda --}}
                <a href="{{ route('admin.exam-allocations.create') }}"
                   class="inline-flex items-center px-4 py-2 bg-teal-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-teal-700 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow-md">
                    <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    Alokasi Peserta Baru (Massal)
                </a>
            </div>
        </div>

        {{-- Tabel Data --}}
        <div class="overflow-x-auto rounded-xl shadow-lg border border-gray-100">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">NIM</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Nama Mahasiswa</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Semester</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Mata Kuliah</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Waktu Ujian</th>
                        <th scope="col" class="px-6 py-3 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse ($allocations as $allocation)
                        <tr class="hover:bg-gray-50 transition duration-150">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $allocation->nim_nip }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $allocation->user_name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $allocation->semester }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $allocation->subject_name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ \Carbon\Carbon::parse($allocation->start_time)->isoFormat('DD MMMM YYYY, HH:mm') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                                {{-- Tombol Hapus: Menggunakan wire:confirm untuk konfirmasi sederhana Livewire 3 --}}
                                <button
                                    wire:click="deleteAllocation({{ $allocation->allocation_id }})"
                                    wire:confirm="Apakah Anda yakin ingin menghapus alokasi untuk NIM {{ $allocation->nim_nip }} dari ujian ini?"
                                    class="text-red-600 hover:text-red-900 transition duration-150 p-2 rounded-md hover:bg-red-100">
                                    Hapus
                                </button>
                                {{-- Anda bisa menambahkan tombol Edit di sini --}}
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

        <div class="mt-4">
            {{ $allocations->links() }}
        </div>
    </div>
</div>


</div>