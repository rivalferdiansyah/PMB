<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-center gap-4">
            <h2 class="font-bold text-2xl text-gray-800 leading-tight">Daftar Rekapitulasi Pasien</h2>
            
            <div class="flex flex-col md:flex-row items-center gap-3">
                {{-- Form Gabungan: Lebih Slim (h-8) --}}
                <div class="flex flex-col md:flex-row items-center gap-2">
                    <form action="{{ route('pasien.index') }}" method="GET" class="flex items-center bg-white border border-[#EADBC8] rounded-lg shadow-sm overflow-hidden h-8 p-0">
                        {{-- Input Bulan --}}
                        <input type="month" name="filter_bulan" value="{{ request('filter_bulan') }}" 
                            class="border-none focus:ring-0 text-[11px] text-[#433422] px-2 h-full bg-[#FDF8F3] cursor-pointer" 
                            title="Filter berdasarkan bulan">
                        
                        {{-- Garis Pemisah --}}
                        <div class="h-full border-l border-[#EADBC8]"></div>

                        {{-- Input Search --}}
                        <input type="text" name="search" value="{{ request('search') }}" 
                            placeholder="Cari ..." 
                            class="border-none focus:ring-0 text-[11px] text-[#433422] px-2 h-full w-28 md:w-40 placeholder-[#A08E7D]">

                        {{-- Tombol Submit --}}
                        <button type="submit" class="bg-[#433422] text-white px-2 h-full hover:bg-[#8D5B3E] transition flex items-center justify-center">
                            <i class="fa-solid fa-magnifying-glass text-xs"></i>
                        </button>
                    </form>

                    {{-- Tombol Reset --}}
                    @if(request('search') || request('filter_bulan'))
                        <a href="{{ route('pasien.index') }}" class="text-[11px] text-[#9B3922] hover:text-[#7A2D1B] font-bold px-1 flex items-center h-8">
                            Reset
                        </a>
                    @endif

                    {{-- Tombol Cetak Laporan (Diperkecil h-8) --}}
                    <a href="{{ route('pasien.cetak', ['filter_bulan' => request('filter_bulan'), 'search' => request('search')]) }}"
                    target="_blank"
                    class="bg-[#433422] hover:bg-[#8D5B3E] text-white px-3 rounded-md text-[10px] font-bold uppercase shadow-sm transition flex items-center h-8 whitespace-nowrap">
                        <i class="fa-solid fa-print mr-1.5 text-xs"></i> CETAK LAPORAN
                    </a>
                </div>
                
                {{-- Tombol Tambah Data (Diperkecil h-8) --}}
                <a href="{{ route('pasien.create') }}" class="bg-[#433422] text-white px-3 rounded-md shadow-md hover:bg-[#8D5B3E] flex items-center h-8 font-bold text-[10px] whitespace-nowrap">
                    <i class="fa-solid fa-plus mr-1.5 text-xs"></i> TAMBAH DATA
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50" x-data="{ tab: 'berobat' }">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(request('filter_bulan') || request('search'))
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6 border-l-4 border-[#8D5B3E]">
                    <div class="p-4 flex justify-between items-center">
                        <div>
                            <p class="text-xs font-bold text-[#8D5B3E] uppercase tracking-wider">Total Pendapatan Terfilter</p>
                            <h3 class="text-2xl font-black text-[#433422]">
                                Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                            </h3>
                        </div>
                        <div class="text-right">
                            <p class="text-[10px] text-[#A08E7D]">Periode: {{ request('filter_bulan') ? date('F Y', strtotime(request('filter_bulan'))) : 'Semua Data' }}</p>
                        </div>
                    </div>
                </div>
            @endif
            
            <div class="flex flex-wrap border-b border-[#EADBC8] mb-6">
                <button @click="tab = 'berobat'" :class="tab === 'berobat' ? 'border-[#8D5B3E] text-[#8D5B3E]' : 'border-transparent text-[#A08E7D]' hover:text-[#8D5B3E]'" class="py-4 px-6 border-b-2 font-bold text-sm transition flex items-center gap-2"><i class="fas fa-hospital-user" :class="tab === 'berobat' ? 'text-[#8D5B3E]' : 'text-[#A08E7D]'"></i> 
                    Pasien Berobat
                </button>
                <button @click="tab = 'lahiran'" :class="tab === 'lahiran' ? 'border-[#8D5B3E] text-[#8D5B3E]' : 'border-transparent text-[#A08E7D]' hover:text-[#8D5B3E]'" class="py-4 px-6 border-b-2 font-bold text-sm transition flex items-center gap-2"><i class="fas fa-baby" :class="tab === 'lahiran' ? 'text-[#8D5B3E]' : 'text-[#A08E7D]'"></i> 
                    Pasien Lahiran
                </button>
                <button @click="tab = 'hamil_kb'" :class="tab === 'hamil_kb' ? 'border-[#8D5B3E] text-[#8D5B3E]' : 'border-transparent text-[#A08E7D]' hover:text-[#8D5B3E]'" class="py-4 px-6 border-b-2 font-bold text-sm transition flex items-center gap-2"><i class="fas fa-person-pregnant" :class="tab === 'hamil_kb' ? 'text-[#8D5B3E]' : 'text-[#A08E7D]'"></i> 
                    Hamil & KB
                </button>
                <button @click="tab = 'imunisasi'" :class="tab === 'imunisasi' ? 'border-[#8D5B3E] text-[#8D5B3E]' : 'border-transparent text-[#A08E7D]' hover:text-[#8D5B3E]'" class="py-4 px-6 border-b-2 font-bold text-sm transition flex items-center gap-2"><i class="fas fa-syringe" :class="tab === 'imunisasi' ? 'text-[#8D5B3E]' : 'text-[#A08E7D]'"></i> 
                    Imunisasi
                </button>
            </div>

            <div class="bg-white shadow-sm sm:rounded-2xl border border-gray-100 overflow-hidden">
                
                <!-- 1. TAB BEROBAT -->
                <div x-show="tab === 'berobat'" class="overflow-x-auto bg-white rounded-xl shadow-sm border border-[#EADBC8]">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-[#EADBC8] text-[#433422] text-xs uppercase font-bold">
                            <tr>
                                <th class="py-4 px-6 border">No.</th>
                                <th class="py-4 px-6 border">Nama</th>
                                <th class="py-4 px-6 border">Umur</th>
                                <th class="py-4 px-6 border">Alamat</th>
                                <th class="py-4 px-6 border">Suhu/Tensi</th>
                                <th class="py-4 px-6 border">Obat</th>
                                <th class="py-4 px-6 border">Harga</th>
                                <th class="py-4 px-6 border">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-[#F3EEEA] text-sm">
                            @forelse($pasiens->where('kategori', 'berobat') as $p)
                            <tr class="hover:bg-[#FDF8F3] transition">
                                <td class="py-4 px-6 border text-[#433422]">{{ $loop->iteration }}</td>
                                <td class="py-4 px-6 border font-semibold text-[#433422]">{{ $p->nama }}</td>
                                <td class="py-4 px-6 border text-[#433422]">{{ $p->umur }} tahun</td>
                                <td class="py-4 px-6 border text-[#433422]">{{ $p->alamat }}</td>
                                {{-- TAMPILAN MODERN: SEKAT VERTIKAL (TOLERANSI DATA LAMA & BARU) --}}
                                <td class="py-3 px-4 border text-[#433422] whitespace-nowrap">
                                    @if($p->suhu_tensi && (str_contains($p->suhu_tensi, '|') || str_contains($p->suhu_tensi, ' / ')))
                                        @php
                                            // Deteksi pemisah yang digunakan oleh data
                                            $pemisah = str_contains($p->suhu_tensi, '|') ? '|' : ' / ';
                                            $dataMedis = explode($pemisah, $p->suhu_tensi);
                                            
                                            $suhu = trim($dataMedis[0]);
                                            // Antisipasi jika data lama tidak ada satuan celciusnya
                                            if(!str_contains($suhu, '°C') && is_numeric($suhu)) { $suhu .= ' °C'; }
                                            
                                            $tensi = isset($dataMedis[1]) ? trim($dataMedis[1]) : '-';
                                        @endphp
                                        
                                        <div class="inline-flex items-center gap-3 bg-[#FDF8F3] border border-[#EADBC8] rounded-lg px-2.5 py-1 shadow-sm">
                                            {{-- Bagian Suhu --}}
                                            <div class="flex items-center text-xs font-medium text-[#433422]">
                                                <span class="mr-1"><i class="fa-solid fa-thermometer text-[#8D5B3E]"></i></span> <span>{{ $suhu }}</span>
                                            </div>
                                            
                                            {{-- Garis Sekat Vertikal --}}
                                            <div class="h-4 border-l-2 border-[#DCC7BC]"></div>
                                            
                                            {{-- Bagian Tensi --}}
                                            <div class="flex items-center text-xs font-medium text-[#433422]">
                                                <span class="mr-1"><i class="fa-solid fa-stethoscope text-[#8D5B3E]"></i></span> <span>{{ $tensi }}</span>
                                            </div>
                                        </div>
                                    @else
                                        {{-- Kondisi Aman untuk Data Lama: Desain Kotak Sama, Isi Fleksibel --}}
                                        <div class="inline-flex items-center gap-2 bg-[#FDF8F3] border border-[#EADBC8] rounded-lg px-2.5 py-1 shadow-sm text-xs font-medium text-[#433422]">
                                            <span><i class="fa-solid fa-file-medical text-[#8D5B3E]"></i></span> 
                                            <span>{{ $p->suhu_tensi ?? '-' }}</span>
                                        </div>
                                    @endif
                                </td>
                                <td class="py-4 px-6 border text-[#433422]">{{ $p->obat ?? '-' }}</td>
                                <td class="py-4 px-6 border font-bold text-[#433422]">
                                    Rp{{ number_format($p->harga ?? 0, 0, ',', '.') }}
                                </td>
                                <td class="py-4 px-6 border"> <a href="{{ route('pasien.create', ['from_id' => $p->id, 'kategori' => 'berobat']) }}"><i class="fas fa-plus mr-1"></i></a>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="8" class="p-10 text-center text-[#A08E7D]">Data Berobat Kosong</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- 2. TAB LAHIRAN -->
                <div x-show="tab === 'lahiran'" class="overflow-x-auto bg-white rounded-xl shadow-sm border border-[#EADBC8]">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-[#EADBC8] text-[#433422] text-xs uppercase font-bold">
                            <tr>
                                <th class="py-3 px-4 border">No.</th>
                                <th class="py-3 px-4 border">No. Reg</th>
                                <th class="py-3 px-4 border">Nama Ibu / Suami</th>
                                <th class="py-3 px-4 border">NIK / Umur</th>
                                <th class="py-3 px-4 border">Alamat</th>
                                <th class="py-3 px-4 border">Diagnosa</th>
                                <th class="py-3 px-4 border">Tgl. / Jam Partus</th>
                                <th class="py-3 px-4 border">JK</th>
                                <th class="py-3 px-4 border">BB / PB / LK</th>
                                <th class="py-3 px-4 border">A/S</th>
                                <th class="py-3 px-4 border">Tgl. Keluar</th>
                                <th class="py-3 px-4 border">Harga</th>
                                <th class="py-3 px-4 border">Pembayaran</th>
                                <th class="py-3 px-4 border">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-[#F3EEEA] text-sm">
                            @forelse($pasiens->where('kategori', 'lahiran') as $p)
                            <tr class="hover:bg-[#FDF8F3] transition">
                                <td class="py-4 px-4 border text-[#433422]">{{ $loop->iteration }}</td>
                                <td class="py-4 px-4 text-xs border text-[#433422]">
                                    <span class="font-semibold text-[#433422]">{{ $p->no_reg ?? '-' }}</span><br>
                                    {{ $p->created_at->format('d/m/Y') }}
                                </td>
                                <td class="py-4 px-4">
                                    <div class="font-semibold text-[#433422]">{{ $p->nama }}</div>
                                    <div class="text-[10px] text-[#433422]">Suami: {{ $p->nama_suami ?? '-' }}</div>
                                </td>
                                <td class="py-4 px-4 text-xs border">
                                    <span class="font-semibold text-[#433422]">{{ $p->nik ?? '-' }}</span><br>
                                    <span class="text-[#433422]">{{ $p->umur }} tahun</span>
                                </td>
                                <td class="py-4 px-4 border text-[#433422]">{{ $p->alamat }}</td>
                                <td class="py-4 px-4 uppercase text-xs border text-[#433422]">{{ $p->diagnosa ?? '-' }}</td>
                                <td class="py-4 px-4 text-xs text-[#433422] font-medium border">
                                    {{ $p->tgl_partus ? \Carbon\Carbon::parse($p->tgl_partus)->format('d/m/Y') : '-' }}
                                    <br>
                                    {{ $p->jam_partus ?? '-' }}
                                </td>
                                <td class="py-4 px-4 border text-[#433422]">{{ $p->jk }}</td>
                                <td class="py-4 px-4 text-xs border text-[#433422]">{{ $p->bb_pb_lk ?? '-' }}</td>
                                <td class="py-4 px-4 border text-[#433422]">
                                    <span class="py-4 px-4 border text-[#433422]">{{ $p->as_score ?? '-' }}</span>
                                </td>
                                <td class="py-4 px-4 text-xs border text-[#433422]">{{ $p->tgl_keluar ? \Carbon\Carbon::parse($p->tgl_keluar)->format('d/m/Y') : '-' }}</td>
                                <td class="py-4 px-4 font-bold text-[#433422] border">
                                    Rp{{ number_format($p->harga ?? 0, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-4 border font-semibold text-[#433422]">
                                    {{ $p->pembayaran ?? '-' }} 
                                </td>
                                <td class="px-4 py-4 text-sm text-[#433422] border"> <a href="{{ route('pasien.create', ['from_id' => $p->id, 'kategori' => 'lahiran']) }}"><i class="fas fa-plus mr-1"></i></a>
                            </tr>
                            @empty
                            <tr><td colspan="14" class="p-10 text-center text-[#A08E7D] border">Data Lahiran Kosong</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- 3. TAB HAMIL & KB -->
                <div x-show="tab === 'hamil_kb'" class="overflow-x-auto bg-white rounded-xl shadow-sm border border-[#EADBC8]">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-[#EADBC8] text-[#433422] text-xs uppercase font-bold">
                            <tr>
                                <th class="py-4 px-6 border">No.</th>
                                <th class="py-4 px-6 border">Istri - Suami</th>
                                <th class="py-4 px-6 border">Umur / Alamat</th>
                                <th class="py-4 px-6 border">Tujuan Kunjungan</th>
                                <th class="py-4 px-6 border">Tgl. Kunjungan Ulang / Vitamin</th>
                                <th class="py-4 px-6 border">Harga</th>
                                <th class="py-4 px-6 border">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-[#F3EEEA] text-sm">
                            @forelse($pasiens->where('kategori', 'hamil_kb') as $p)
                            <tr class="hover:bg-[#FDF8F3] transition">
                                <td class="py-4 px-6 border text-[#433422]">{{ $loop->iteration }}</td>
                                <td class="py-4 px-6 border font-semibold text-[#433422]">{{ $p->nama }} <span class="font-bold text-[#433422]">-</span> <span class="font-bold text-[#433422]">{{ $p->nama_suami ?? '-' }}</span></td>
                                <td class="py-4 px-6 border text-[#433422]">{{ $p->umur }} tahun / {{ $p->alamat }}</td>
                                <td class="py-4 px-6 border text-[#433422]">
                                    @if($p->sub_kategori === 'hamil')
                                        <span class="text-[10px] text-[#433422] font-medium block">Diagnosa:</span>
                                        <span class="font-semibold text-[#433422]">
                                            {{ $p->diagnosa ?? 'Diagnosa Belum Diisi' }}
                                        </span>
                                    @elseif($p->sub_kategori === 'kb')
                                        <span class="text-[10px] text-[#8D5B3E] font-medium block">Jenis KB:</span>
                                        <span class="font-semibold text-[#8D5B3E]">
                                            {{ $p->obat ?? 'Jenis KB Belum Diisi' }}
                                        </span>
                                    @else
                                        <span class="font-semibold text-[#433422]">-</span>
                                    @endif
                                </td>
                                <td class="py-4 px-6 border text-[#433422] font-semibold">
                                    @if($p->sub_kategori === 'hamil')
                                        {{-- Ibu Hamil: Tampilkan kolom obat (tempat menyimpan vitamin) --}}
                                        <span class="text-[#433422] text-sm">
                                            {{ $p->obat ?? '-' }}
                                        </span>
                                    @elseif($p->sub_kategori === 'kb')
                                        {{-- Peserta KB: Tampilkan Tgl Kembali --}}
                                        @php $val = trim($p->tgl_kunjungan_ulang); @endphp
                                        <span class="text-[#8D5B3E] text-sm">
                                            {{ (!empty($val) && strtotime($val)) ? \Carbon\Carbon::parse($val)->format('d/m/Y') : '-' }}
                                        </span>
                                    @else
                                        <span class="text-[433422]">-</span>
                                    @endif
                                </td>
                                <td class="py-4 px-6 font-bold text-[#433422] border">
                                    Rp{{ number_format($p->harga ?? 0, 0, ',', '.') }}
                                </td>
                                <td class="py-4 px-6 text-sm text-[#433422] border"> 
                                    <a href="{{ route('pasien.create', ['from_id' => $p->id, 'kategori' => 'hamil_kb']) }}"><i class="fas fa-plus mr-1"></i></a>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="7" class="p-10 text-center text-[#A08E7D]">Data Hamil & KB Kosong</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- 4. TAB IMUNISASI -->
                <div x-show="tab === 'imunisasi'" class="overflow-x-auto bg-white rounded-xl shadow-sm border border-[#EADBC8]">
                    <table class="w-full text-sm text-left">
                        <thead>
                            <tr class="bg-[#EADBC8] text-[#433422] text-xs uppercase font-bold">
                                <th class="py-3 px-4 border">No.</th>
                                <th class="py-3 px-4 border">Tanggal</th>
                                <th class="py-3 px-4 border">Nama Bayi</th>
                                <th class="py-3 px-4 border">Tgl. Lahir / NIK</th>
                                <th class="py-3 px-4 border">Orang Tua (Ayah/Ibu)</th>
                                <th class="py-3 px-4 border">Alamat</th>
                                <th class="py-3 px-4 border">BB / TB</th>
                                <th class="py-3 px-4 border">Jenis Imunisasi</th>
                                <th class="py-3 px-4 border">Umur Bayi</th>
                                <th class="py-3 px-4 border">Harga</th>
                                <th class="py-3 px-4 border">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-[#F3EEEA] text-sm">
                            @forelse($pasiens->where('kategori', 'imunisasi') as $p)
                            <tr class="hover:bg-[#FDF8F3] transition">
                                <td class="py-4 px-4 border text-[#433422]">{{ $loop->iteration }}</td>
                                <td class="py-4 px-4 border text-[#433422]">
                                    {{ $p->created_at->format('d/m/Y') }}
                                </td>
                                <td class="py-4 px-6 border font-semibold text-[#433422]">
                                    {{ $p->nama }}
                                </td>
                                <td class="py-4 px-6 border text-xs">
                                    <span class="font-semibold text-[#433422]">{{ $p->tgl_lahir ? \Carbon\Carbon::parse($p->tgl_lahir)->format('d/m/Y') : '-' }}</span><br>
                                    <span class="text-[#433422]">NIK: {{ $p->nik ?? '-' }}</span>
                                </td>
                                <td class="py-4 px-6 border text-xs text-[#433422]">
                                    Ayah: {{ $p->nama_ayah ?? '-' }} <br>
                                    Ibu: {{ $p->nama_suami ?? '-' }}
                                </td>
                                <td class="py-4 px-6 border text-[#433422]">{{ $p->alamat }}</td>
                                <td class="py-4 px-6 border text-[#433422]">
                                    {{ $p->bb ?? '-' }}kg / {{ $p->tb ?? '-' }}cm
                                </td>
                                <td class="py-4 px-6 border">
                                    <span class="text-[#433422] px-2 py-1 font-semibold">
                                        {{ $p->jenis_imunisasi ?? '-' }}
                                    </span>
                                </td>
                                <td class="py-4 px-6 border text-[#433422]">
                                    {{ $p->umur ?? '-' }} bulan
                                </td>
                                <td class="py-4 px-6 border font-bold text-[#433422]">
                                    Rp{{ number_format($p->harga ?? 0, 0, ',', '.') }}
                                </td>
                                <td class="py-4 px-6 text-sm text-[#433422] border"> <a href="{{ route('pasien.create', ['from_id' => $p->id, 'kategori' => 'imunisasi']) }}"><i class="fas fa-plus mr-1"></i></a>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="11" class="p-10 text-center text-[#A08E7D]">Data Imunisasi Kosong</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>