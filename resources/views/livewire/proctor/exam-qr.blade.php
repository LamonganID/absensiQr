    <div>
        <div class="max-w-4xl mx-auto p-6 bg-white rounded-xl shadow-lg border border-gray-100">
            
            {{-- Header --}}
            <div class="mb-8 text-center border-b pb-4">
                <h2 class="text-3xl font-bold text-gray-800">Panel QR Code Ujian</h2>
                <p class="text-gray-500 mt-1">Pilih ruangan untuk memunculkan QR Code Absensi</p>
            </div>

            {{-- Grid Layout --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-start">
                
                {{-- Kolom Kiri: Kontrol --}}
                <div class="bg-gray-50 p-6 rounded-lg">
                    <label class="block mb-2 font-bold text-gray-700">Lokasi Ruangan:</label>
                    
                    {{-- Dropdown Pilihan Ruangan --}}
                    <select wire:model="roomId" wire:change="generateQr" 
                            class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 mb-4 bg-white">
                        <option value="">-- Pilih Ruangan --</option>
                        @foreach($this->rooms as $room)
                            <option value="{{ $room->id }}">{{ $room->name }} (Kapasitas: {{ $room->capacity }})</option>
                        @endforeach
                    </select>

                    {{-- Tombol Refresh Manual --}}
                    <button wire:click="generateQr"
                            wire:loading.attr="disabled"
                            class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg transition shadow flex justify-center items-center gap-2">
                        
                        {{-- Icon Loading saat proses generate --}}
                        <span wire:loading wire:target="generateQr">
                            <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </span>
                        
                    <span wire:loading.remove wire:target="generateQr">
                        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M3 4a1 1 0 011-1h1a1 1 0 010 2H4a1 1 0 01-1-1zM3 10a1 1 0 011-1h1a1 1 0 010 2H4a1 1 0 01-1-1zM9 4a1 1 0 011-1h1a1 1 0 010 2h-1a1 1 0 01-1-1zM9 10a1 1 0 011-1h1a1 1 0 010 2h-1a1 1 0 01-1-1zM14 4a1 1 0 011-1h1a1 1 0 010 2h-1a1 1 0 01-1-1zM14 10a1 1 0 011-1h1a1 1 0 010 2h-1a1 1 0 01-1-1zM3 16a1 1 0 011-1h1a1 1 0 010 2H4a1 1 0 01-1-1zM9 16a1 1 0 011-1h1a1 1 0 010 2h-1a1 1 0 01-1-1zM14 16a1 1 0 011-1h1a1 1 0 010 2h-1a1 1 0 01-1-1zM3 6a1 1 0 011-1h1a1 1 0 010 2H4a1 1 0 01-1-1zM9 6a1 1 0 011-1h1a1 1 0 010 2h-1a1 1 0 01-1-1zM14 6a1 1 0 011-1h1a1 1 0 010 2h-1a1 1 0 01-1-1zM3 12a1 1 0 011-1h1a1 1 0 010 2H4a1 1 0 01-1-1zM9 12a1 1 0 011-1h1a1 1 0 010 2h-1a1 1 0 01-1-1zM14 12a1 1 0 011-1h1a1 1 0 010 2h-1a1 1 0 01-1-1zM3 18a1 1 0 011-1h1a1 1 0 010 2H4a1 1 0 01-1-1zM9 18a1 1 0 011-1h1a1 1 0 010 2h-1a1 1 0 01-1-1zM14 18a1 1 0 011-1h1a1 1 0 010 2h-1a1 1 0 01-1-1z" clip-rule="evenodd" />
                        </svg>
                        Refresh QR Code
                    </span>
                        <span wire:loading wire:target="generateQr">Sedang Membuat...</span>
                    </button>

                    <div class="mt-4 text-xs text-gray-500 bg-yellow-50 p-3 rounded border border-yellow-200">
                        <strong>Info Pengawas:</strong><br>
                        QR Code mengandung token unik yang berubah setiap kali tombol Refresh ditekan.
                        Refresh QR jika Anda mencurigai mahasiswa membagikan foto QR ke teman di luar ruangan.
                    </div>
                </div>

                    {{-- Kolom Kanan: Tampilan QR --}}
                <div class="flex flex-col items-center justify-center min-h-[300px] border-2 border-dashed border-gray-300 rounded-lg p-4 bg-white">
                    
                    @if($qrImageBase64)
                        <div class="text-center animate-fade-in-up">
                            <h3 class="text-xl font-bold text-blue-800 mb-2">
                                {{ $selectedRoomName }}
                            </h3>
                            
                            {{-- MENAMPILKAN GAMBAR QR BASE64 --}}
                            <div class="p-4 bg-white border shadow-sm inline-block rounded-lg">
                                <img src="{{ $qrImageBase64 }}" alt="QR Code Absensi" class="w-64 h-64 object-contain">
                            </div>

                            <div class="mt-4">
                                <p class="text-xs text-gray-400 font-mono bg-gray-100 px-2 py-1 rounded inline-block">
                                    Token: {{ $qrToken }}
                                </p>
                            </div>
                            
                            <p class="text-sm text-green-600 font-semibold mt-2">
                                ✅ Siap Scan
                            </p>
                        </div>
                    @else
                        {{-- State Kosong --}}
                        <div class="text-center text-gray-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mx-auto mb-4 opacity-50" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4h-4v-4H8m16 0V8a2 2 0 00-2-2h-3.19l-.948-1.896A2 2 0 0016.064 2H7.936a2 2 0 00-1.792 1.104L5.19 6H2a2 2 0 00-2 2v12a2 2 0 002 2h16a2 2 0 002-2z" />
                            </svg>
                            <p>Pilih ruangan di sebelah kiri<br>untuk menampilkan QR Code.</p>
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
