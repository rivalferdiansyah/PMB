<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah Pasien Baru / Kunjungan Baru') }}
        </h2>
        @if ($errors->any())
            <div class="bg-[#FDF2F0] border-l-4 border-[#A45C40] text-[#764132] p-4 mb-6 rounded-r shadow-sm" role="alert">
                <div class="flex items-center mb-2">
                    {{-- Ikon Peringatan (Opsional tapi bagus) --}}
                    <svg class="w-5 h-5 mr-2 text-[#A45C40]" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                    </svg>
                    <p class="font-bold text-sm uppercase tracking-wide">Pemberitahuan Validasi</p>
                </div>
                <p class="text-sm">Terdapat kendala pada data yang dimasukkan. Mohon periksa kembali rincian berikut:</p>
                <ul class="mt-2 list-disc list-inside text-xs md:text-sm font-medium opacity-90">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </x-slot>

    <div class="py-12" 
         x-data="{ 
            kategori: '{{ old('kategori', $kategoriDipilih ?? '') }}', 
            subKategori: '{{ old('sub_kategori', $pasienLama->sub_kategori ?? 'hamil') }}',
            tglLahir: '{{ old('tgl_lahir', $pasienLama->tgl_lahir ?? '') }}',
            umur: '{{ old('umur', $pasienLama->umur ?? '') }}',
            
            updateUmur() {
                if (!this.tglLahir) return;
                let lahir = new Date(this.tglLahir);
                let hariIni = new Date();
                let tahun = hariIni.getFullYear() - lahir.getFullYear();
                let bulan = hariIni.getMonth() - lahir.getMonth();
                let tanggal = hariIni.getDate() - lahir.getDate();
                if (tanggal < 0) bulan--;
                let totalBulan = (tahun * 12) + bulan;
                this.umur = totalBulan < 0 ? 0 : totalBulan;
            }
         }" 
         x-init="updateUmur()">

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 border border-[#F1E4D9]">
                
                <form action="{{ route('pasien.store') }}" method="POST">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6 border-b border-[#FDF1E7] pb-6">
                        <div>
                            <label class="block text-[#5C3D2E] text-sm font-bold mb-2">Kategori Layanan</label>
                            <select x-model="kategori" name="kategori" class="shadow border border-[#DCC7BC] rounded w-full py-2 px-3 text-[#433422] focus:ring-[#8D5B3E] focus:border-[#8D5B3E] bg-[#FDFBF9]" required>
                                <option value="">-- Pilih Kategori --</option>
                                <option value="berobat">Pasien Berobat</option>
                                <option value="lahiran">Pasien Lahiran</option>
                                <option value="hamil_kb">Hamil & KB</option>
                                <option value="imunisasi">Imunisasi</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[#5C3D2E] text-sm font-bold mb-2">
                                NIK Pasien 
                                <span x-show="kategori === 'lahiran'" class="text-[#9B3922]" x-cloak>*</span >
                                <span x-show="kategori === 'lahiran'" class="text-[#9B3922] text-xs font-normal" x-cloak>(Wajib untuk Lahiran)</span>
                            </label>
                            <input type="text" name="nik" value="{{ old('nik', $pasienLama->nik ?? '') }}" 
                                   class="shadow border border-[#DCC7BC] rounded w-full py-2 px-3 text-[#433422] focus:ring-[#8D5B3E] focus:border-[#8D5B3E]"
                                   :required="kategori === 'lahiran'"
                                   :placeholder="kategori === 'lahiran' ? 'Masukkan 16 digit NIK' : 'Boleh dikosongkan (Opsional)'">
                        </div>
                    </div>

                    <div x-show="kategori" x-cloak x-transition>
                        
                        <div class="mb-4">
                            <label class="block text-[#5C3D2E] text-sm font-bold mb-2">Nama Lengkap Pasien</label>
                            <input type="text" name="nama" value="{{ old('nama', $pasienLama->nama ?? '') }}" class="shadow border border-[#DCC7BC] rounded w-full py-2 px-3 text-[#433422] focus:ring-[#8D5B3E] focus:border-[#8D5B3E]" :required="kategori !== ''">
                        </div>

                        <div x-show="kategori === 'berobat'" class="p-4 bg-[#FDF8F5] rounded-lg mb-6 border border-[#F1E4D9]" x-cloak>
                            <h3 class="text-[#8D5B3E] font-bold mb-3 text-sm uppercase">Detail Berobat</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-bold mb-2 text-[#5C3D2E]">Suhu / Tekanan Darah</label>
                                    <input type="text" name="suhu_tensi" value="{{ old('suhu_tensi') }}" class="w-full border-[#DCC7BC] rounded shadow-sm focus:ring-[#8D5B3E] focus:border-[#8D5B3E]">
                                </div>
                                <div>
                                    <label class="block text-sm font-bold mb-2 text-[#5C3D2E]">Obat</label>
                                    <input type="text" name="obat" value="{{ old('obat') }}" class="w-full border-[#DCC7BC] rounded shadow-sm focus:ring-[#8D5B3E] focus:border-[#8D5B3E]">
                                </div>
                            </div>
                        </div>

                        <div x-show="kategori === 'lahiran'" class="p-4 bg-[#FDF8F5] rounded-lg mb-6 border border-[#F1E4D9]" x-cloak>
                            <h3 class="text-[#8D5B3E] font-bold mb-3 text-sm uppercase">Detail Persalinan</h3>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <label class="block text-sm font-bold mb-2 text-[#5C3D2E]">No. Registrasi</label>
                                    <input type="text" name="no_reg" value="{{ old('no_reg') }}" class="w-full border-[#DCC7BC] rounded shadow-sm focus:ring-[#8D5B3E]">
                                </div>
                                <div>
                                    <label class="block text-sm font-bold mb-2 text-[#5C3D2E]">Nama Suami</label>
                                    <input type="text" name="nama_suami" 
                                        :disabled="kategori !== 'lahiran'" 
                                        value="{{ old('nama_suami', $pasienLama->nama_suami ?? '') }}" 
                                        class="w-full border-[#DCC7BC] rounded shadow-sm disabled:bg-gray-100 focus:ring-[#8D5B3E]">
                                </div>
                                <div>
                                    <label class="block text-sm font-bold mb-2 text-[#5C3D2E]">Tgl Partus</label>
                                    <input type="date" name="tgl_partus" value="{{ old('tgl_partus') }}" class="w-full border-[#DCC7BC] rounded shadow-sm focus:ring-[#8D5B3E]">
                                </div>
                                <div>
                                    <label class="block text-sm font-bold mb-2 text-[#5C3D2E]">Jam</label>
                                    <input type="time" name="jam_partus" value="{{ old('jam_partus') }}" class="w-full border-[#DCC7BC] rounded shadow-sm focus:ring-[#8D5B3E]">
                                </div>
                                <div>
                                    <label class="block text-sm font-bold mb-2 text-[#5C3D2E]">JK Bayi</label>
                                    <select name="jk" class="w-full border-[#DCC7BC] rounded shadow-sm focus:ring-[#8D5B3E]">
                                        <option value="L" {{ old('jk') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                        <option value="P" {{ old('jk') == 'P' ? 'selected' : '' }}>Perempuan</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-bold mb-2 text-[#5C3D2E]">BB/PB/LK</label>
                                    <input type="text" name="bb_pb_lk" placeholder="3000/50/33" class="w-full border-[#DCC7BC] rounded shadow-sm focus:ring-[#8D5B3E]">
                                </div>
                                <div>
                                    <label class="block text-sm font-bold mb-2 text-[#5C3D2E]">A/S Score</label>
                                    <input type="text" name="as_score" class="w-full border-[#DCC7BC] rounded shadow-sm focus:ring-[#8D5B3E]">
                                </div>
                                <div>
                                    <label class="block text-sm font-bold mb-2 text-[#5C3D2E]">Tgl Keluar</label>
                                    <input type="date" name="tgl_keluar" class="w-full border-[#DCC7BC] rounded shadow-sm focus:ring-[#8D5B3E]">
                                </div>
                                <div>
                                    <label class="block text-sm font-bold mb-2 text-[#5C3D2E]">Diagnosa Lahiran</label>
                                    <input type="text" name="diagnosa_khusus_lahiran" class="w-full border-[#DCC7BC] rounded shadow-sm focus:ring-[#8D5B3E]" placeholder="">
                                </div>
                            </div>
                        </div>

                        <div x-show="kategori === 'hamil_kb'" class="p-4 bg-[#FDF8F5] rounded-lg mb-6 border border-[#F1E4D9]" x-cloak>
                            <h3 class="text-[#8D5B3E] font-bold mb-3 text-sm uppercase">Detail Hamil & KB</h3>
                            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                                <div>
                                    <label class="block text-sm font-bold mb-2 text-[#5C3D2E]">Jenis Layanan</label>
                                    <select x-model="subKategori" name="sub_kategori" class="w-full border-[#DCC7BC] rounded shadow-sm focus:ring-[#8D5B3E]">
                                        <option value="hamil">Ibu Hamil</option>
                                        <option value="kb">Peserta KB</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-bold mb-2 text-[#5C3D2E]">Nama Suami</label>
                                    <input type="text" name="nama_suami" 
                                        :disabled="kategori !== 'hamil_kb'" 
                                        value="{{ old('nama_suami', $pasienLama->nama_suami ?? '') }}" 
                                        class="w-full border-[#DCC7BC] rounded shadow-sm disabled:bg-gray-100 focus:ring-[#8D5B3E]">
                                </div>
                                <div>
                                    <label class="block text-sm font-bold mb-2 text-[#5C3D2E]" x-text="subKategori === 'hamil' ? 'Diagnosa' : 'Jenis KB'"></label>
                                    <input type="text" {{-- Jika hamil namanya 'diagnosa', jika kb namanya 'obat' --}}
                                        :name="subKategori === 'hamil' ? 'diagnosa' : 'obat'" 
                                        class="w-full border-[#DCC7BC] rounded shadow-sm focus:border-[#8D5B3E] focus:ring-[#8D5B3E]" 
                                        placeholder="Isi detail sesuai layanan...">
                                </div>
                                <div>
                                    <label class="block text-sm font-bold mb-2 text-[#5C3D2E]" 
                                        x-text="subKategori === 'hamil' ? 'Tgl. Kunjungan Ulang' : 'Vitamin'">
                                    </label>
                                    <input 
                                        :type="subKategori === 'hamil' ? 'date' : 'text'" 
                                        name="tgl_kunjungan_ulang" 
                                        :placeholder="subKategori === 'kb' ? 'Isi nama Vitamin...' : ''"
                                        class="w-full border-[#DCC7BC] rounded shadow-sm focus:border-[#8D5B3E] focus:ring-[#8D5B3E]"
                                    >
                                </div>
                            </div>
                        </div>

                        <div x-show="kategori === 'imunisasi'" class="p-4 bg-[#FDF8F5] rounded-lg mb-6 border border-[#F1E4D9]" x-cloak>
                            <h3 class="text-[#8D5B3E] font-bold mb-3 text-sm uppercase">Detail Imunisasi</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-bold mb-2 text-[#5C3D2E]">Tanggal Lahir Bayi</label>
                                    <input type="date" name="tgl_lahir" x-model="tglLahir" @change="updateUmur()" class="w-full border-[#DCC7BC] rounded shadow-sm focus:ring-[#8D5B3E]">
                                </div>
                                <div>
                                    <label class="block text-sm font-bold mb-2 text-[#5C3D2E]">Nama Ayah</label>
                                    <input type="text" name="nama_ayah" value="{{ old('nama_ayah', $pasienLama->nama_ayah ?? '') }}" class="w-full border-[#DCC7BC] rounded shadow-sm focus:ring-[#8D5B3E]">
                                </div>
                                <div>
                                    <label class="block text-sm font-bold mb-2 text-[#5C3D2E]">Nama Ibu</label>
                                    <input type="text" name="nama_suami" 
                                        :disabled="kategori !== 'imunisasi'" 
                                        value="{{ old('nama_suami', $pasienLama->nama_suami ?? '') }}" 
                                        class="w-full border-[#DCC7BC] rounded shadow-sm disabled:bg-gray-100 focus:ring-[#8D5B3E]">
                                </div>
                                <div class="grid grid-cols-2 gap-2">
                                    <div>
                                        <label class="block text-sm font-bold mb-2 text-[#5C3D2E]">BB (kg)</label>
                                        {{-- Ubah name dari 'bb_bayi' jadi 'bb' --}}
                                        <input type="text" name="bb" placeholder="kg" class="w-full border-[#DCC7BC] rounded shadow-sm focus:ring-[#8D5B3E]">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-bold mb-2 text-[#5C3D2E]">TB (cm)</label>
                                        {{-- Ubah name dari 'tb_bayi' jadi 'tb' --}}
                                        <input type="text" name="tb" placeholder="cm" class="w-full border-[#DCC7BC] rounded shadow-sm focus:ring-[#8D5B3E]">
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-sm font-bold mb-2 text-[#5C3D2E]">Jenis Imunisasi</label>
                                    <input type="text" name="jenis_imunisasi" value="{{ old('jenis_imunisasi') }}" class="w-full border-[#DCC7BC] rounded shadow-sm focus:ring-[#8D5B3E]">
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6 border-t border-[#FDF1E7] pt-6">
                            <div>
                                <label class="block text-[#5C3D2E] text-sm font-bold mb-2">Umur</label>
                                <input type="number" name="umur" x-model="umur" :readonly="kategori === 'imunisasi'"
                                    class="w-full border-[#DCC7BC] rounded shadow-sm bg-[#FDFBF9] focus:ring-[#8D5B3E]">
                            </div>
                            <div>
                                <label class="block text-[#5C3D2E] text-sm font-bold mb-2">Alamat</label>
                                <input type="text" name="alamat" value="{{ old('alamat', $pasienLama->alamat ?? '') }}" class="shadow border border-[#DCC7BC] rounded w-full py-2 px-3 text-[#433422] focus:ring-[#8D5B3E]">
                            </div>
                            
                            <div x-show="kategori === 'lahiran'" x-cloak>
                                <label class="block text-[#8D5B3E] text-sm font-bold mb-2">Pembayaran</label>
                                <input type="text" name="pembayaran" value="{{ old('pembayaran') }}" 
                                       class="shadow border-2 border-[#F1E4D9] rounded w-full py-2 px-3 text-[#8D5B3E] font-bold focus:border-[#8D5B3E] focus:ring-[#8D5B3E]" 
                                       placeholder="BPJS / Umum">
                            </div>

                            <div :class="kategori === 'lahiran' ? '' : 'md:col-span-2'">
                                <label class="block text-[#8D5B3E] text-sm font-bold mb-2">Total Harga (Rp)</label>
                                <input type="number" name="harga" value="{{ old('harga') }}" 
                                    class="shadow border-2 border-[#F1E4D9] rounded w-full py-2 px-3 text-[#8D5B3E] font-bold focus:border-[#8D5B3E] focus:ring-[#8D5B3E]" 
                                    required placeholder="0">
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-4 border-t border-[#FDF1E7] pt-6">
                            <a href="{{ route('pasien.index') }}" class="text-[#8D5B3E] hover:text-[#5C3D2E] font-bold">Batal</a>
                            <button type="submit" class="bg-[#8D5B3E] hover:bg-[#5C3D2E] text-white font-bold py-2 px-8 rounded-lg shadow-md transition transform hover:scale-105">
                                Simpan Data
                            </button>
                        </div>
                    </div>

                    <div x-show="!kategori" class="text-center py-20 border-2 border-dashed border-[#F1E4D9] rounded-lg" x-cloak>
                        <p class="mt-4 text-[#8D5B3E] font-medium opacity-60">Silakan pilih Kategori Layanan di atas.</p>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <style> [x-cloak] { display: none !important; } </style>
</x-app-layout>