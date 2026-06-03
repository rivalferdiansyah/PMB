<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800 leading-tight">
            {{ __('Dashboard Utama') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            {{-- Baris 1: Welcome Message --}}
            <div class="mb-8 px-4 sm:px-0">
                <div class="flex items-center gap-2 mb-1">
                    <h1 class="font-bold text-2xl text-gray-800 leading-tight">Halo, {{ Auth::user()->name }}! <i class="fas fa-circle-user ml-2 text-[#8D5B3E] text-500"></i></h1>
                </div>
                <p class="text-[#A08E7D] text-sm leading-relaxed">Berikut adalah ringkasan operasional PMB Bidan Iis Hanipah bulan ini.</p>
            </div>

            {{-- Baris 2: Statistik Cards --}}
            {{-- Baris Atas: 2 Kartu Utama (Total Pasien & Pendapatan) --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div class="bg-white p-6 rounded-2xl shadow-sm border-b-4 hover:shadow-md hover:translate-y-[-3px] transition-all" style="border-color: #8D5B3E;">
                    <div class="flex items-center justify-between mb-4">
                        <p class="text-xs font-bold text-black uppercase tracking-widest">Total Pasien</p>
                        <span class="text-xl"><i class="fas fa-users text-[#8D5B3E] text-lg"></i></span>
                    </div>
                    <h2 class="text-3xl font-black text-gray-800">{{ $countPasien }}</h2>
                    <p class="text-[10px] text-gray-400 mt-1">*Bulan {{ date('F') }}</p>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-sm border-b-4 hover:shadow-md hover:translate-y-[-3px] transition-all cursor-pointer" 
                    style="border-color: #8D5B3E;"
                    onclick="openModal()">
                    <div class="flex items-center justify-between mb-4">
                        <p class="text-xs font-bold text-black uppercase tracking-widest">Pendapatan</p>
                        <span class="text-xl"><i class="fas fa-wallet text-[#8D5B3E] text-lg"></i></span>
                    </div>
                    <h2 class="text-2xl font-black text-gray-800">Rp {{ number_format($totalDuit, 0, ',', '.') }}</h2>
                    <p class="text-[10px] text-gray-400 mt-1">*Bulan {{ date('F') }}</p>
                </div>
            </div>

            {{-- Baris Bawah: Breakdown 4 Layanan Utama --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
                {{-- Kartu Berobat --}}
                <div class="bg-white p-6 rounded-2xl shadow-sm border-b-4 hover:shadow-md hover:translate-y-[-3px] transition-all" style="border-color: #8D5B3E;">
                    <div class="flex items-center justify-between mb-4">
                        <p class="text-xs font-bold text-black uppercase tracking-widest">Pasien Berobat</p>
                        <span class="text-xl"><i class="fas fa-hospital-user text-[#8D5B3E] text-lg"></i></span>
                    </div>
                    {{-- Pastikan variabel $countBerobat dikirim dari DashboardController kamu --}}
                    <h2 class="text-3xl font-black text-gray-800">{{ $countBerobat }}</h2>
                    <p class="text-[10px] text-gray-400 mt-1">*Bulan {{ date('F') }}</p>
                </div>

                {{-- Kartu Lahiran --}}
                <div class="bg-white p-6 rounded-2xl shadow-sm border-b-4 hover:shadow-md hover:translate-y-[-3px] transition-all" style="border-color: #8D5B3E;">
                    <div class="flex items-center justify-between mb-4">
                        <p class="text-xs font-bold text-black uppercase tracking-widest">Pasien Lahiran</p>
                        <span class="text-xl"><i class="fas fa-baby text-[#8D5B3E] text-lg"></i></span>
                    </div>
                    <h2 class="text-3xl font-black text-gray-800">{{ $countLahiran }}</h2>
                    <p class="text-[10px] text-gray-400 mt-1">*Bulan {{ date('F') }}</p>
                </div>

                {{-- Kartu Hamil & KB --}}
                <div class="bg-white p-6 rounded-2xl shadow-sm border-b-4 hover:shadow-md hover:translate-y-[-3px] transition-all" style="border-color: #8D5B3E;">
                    <div class="flex items-center justify-between mb-4">
                        <p class="text-xs font-bold text-black uppercase tracking-widest">Hamil & KB</p>
                        <span class="text-xl"><i class="fas fa-female text-[#8D5B3E] text-lg"></i></span>
                    </div>
                    {{-- Pastikan variabel $countHamilKB dikirim dari DashboardController kamu --}}
                    <h2 class="text-3xl font-black text-gray-800">{{ $countHamilKB }}</h2>
                    <p class="text-[10px] text-gray-400 mt-1">*Bulan {{ date('F') }}</p>
                </div>

                {{-- Kartu Imunisasi --}}
                <div class="bg-white p-6 rounded-2xl shadow-sm border-b-4 hover:shadow-md hover:translate-y-[-3px] transition-all" style="border-color: #8D5B3E;">
                    <div class="flex items-center justify-between mb-4">
                        <p class="text-xs font-bold text-black uppercase tracking-widest">Imunisasi</p>
                        <span class="text-xl"><i class="fas fa-syringe text-[#8D5B3E] text-lg"></i></span>
                    </div>
                    <h2 class="text-3xl font-black text-gray-800">{{ $countImunisasi }}</h2>
                    <p class="text-[10px] text-gray-400 mt-1">*Bulan {{ date('F') }}</p>
                </div>
                
            </div>

            {{-- Baris 3: Area Bawah --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="md:col-span-2 bg-white p-6 md:p-8 rounded-2xl shadow-sm border border-gray-100 min-h-[350px]">
                    <h3 class="font-bold text-gray-700 mb-6 flex items-center text-sm md:text-base lg:text-lg">
                        <span class="mr-2"><i class="fas fa-chart-line"></i></span> 
                        <span class="whitespace-nowrap">Tren Kunjungan Pasien</span>
                        <span class="hidden sm:inline ml-1"> (7 Hari Terakhir)</span>
                    </h3>
                    
                    <div class="w-full h-64 md:h-72">
                        <canvas id="patientChart"></canvas>
                    </div>
                </div>

                <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
                <script>
                    const ctx = document.getElementById('patientChart').getContext('2d');
                    new Chart(ctx, {
                        type: 'line', // Jenis grafik garis
                        data: {
                            labels: @json($labelGrafik), // Data label tanggal dari Controller
                            datasets: [{
                                label: 'Jumlah Pasien',
                                data: @json($dataGrafik), // Data jumlah pasien dari Controller
                                borderColor: '#8D5B3E', // Warna garis (indigo-600)
                                backgroundColor: 'rgba(141, 91, 62, 0.2)', // Warna bayangan di bawah garis
                                fill: true,
                                tension: 0.4, // Membuat garis jadi melengkung (smooth)
                                borderWidth: 3,
                                pointRadius: 4,
                                pointBackgroundColor: 'rgba(141, 91, 62, 0.2)'
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: { display: false } // Sembunyikan label legend biar rapi
                            },
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    ticks: { stepSize: 1, color: '#9ca3af' },
                                    grid: { borderDash: [5, 5] }
                                },
                                x: {
                                    ticks: { color: '#9ca3af' }
                                }
                            }
                        }
                    });
                </script>

                <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
                    <h3 class="font-bold text-gray-700 mb-6 uppercase text-xs tracking-widest">Akses Cepat</h3>
                    <div class="space-y-4">

                        <a href="{{ route('pasien.create') }}" class="group flex items-center p-4 rounded-xl transition-all duration-300 hover:shadow-md" style="background-color: #FDF8F3; color: #8D5B3E;">
                            <div class="bg-white p-2 rounded-lg group-hover:shadow-sm transition">
                                <i class="fas fa-user-plus"></i>
                            </div>
                            <span class="ml-4 text-sm font-bold">Input Pasien Baru</span>
                        </a>
                        
                        <a href="{{ route('pasien.index') }}" class="group flex items-center p-4 rounded-xl transition-all duration-300 hover:shadow-md" style="background-color: #FDF8F3; color: #8D5B3E;">
                            <div class="bg-white p-2 rounded-lg group-hover:shadow-sm transition">
                                <i class="fas fa-file-invoice-dollar"></i>
                            </div>
                            <span class="ml-4 text-sm font-bold">Rekapitulasi Data</span>
                        </a>

                        <div class="pt-4 border-t border-gray-100 mt-4">
                            <p class="text-[10px] text-gray-400 text-center italic">Pastikan data yang diinput sudah sesuai dengan catatan fisik buku rekam medis.</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- MODAL POP-UP: Rincian Pendapatan (Versi Tailwind Pure + JS Murni) -->
    <!-- ========================================================================= -->
    <div id="modalRincianPendapatan" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modalRincianLabel" role="dialog" aria-modal="true">
        <!-- Backdrop Semitransparan -->
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75" onclick="closeModal()"></div>

            <!-- Trik browser untuk memusatkan modal secara vertikal -->
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <!-- Konten Utama Modal -->
            <div class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full border-0" style="background-color: #FAF6F0;">
                
                <!-- Header Modal -->
                <div class="flex items-center justify-between p-5 border-b" style="border-color: #E4D0D0;">
                    <h5 class="text-lg font-bold flex items-center text-[#4A3E3D]" id="modalRincianLabel">
                        <i class="fas fa-wallet mr-2 text-[#8D5B3E]"></i> 
                        Rincian Pendapatan - {{ \Carbon\Carbon::now()->translatedFormat('F Y') }}
                    </h5>
                    <button type="button" class="text-gray-400 hover:text-gray-600 text-2xl font-bold leading-none" onclick="closeModal()">&times;</button>
                </div>
                
                <!-- Body Modal -->
                <div class="p-6">
                    <p class="text-xs text-[#A08E7D] mb-4">*Berikut adalah rincian kontribusi pendapatan berdasarkan rekam medis pasien bulan ini.</p>
                    
                    <div class="overflow-x-auto rounded-xl border border-gray-200 shadow-sm bg-white">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="text-xs font-bold uppercase tracking-wider text-white" style="background-color: #8D5B3E;">
                                    <th class="px-4 py-3">Nama Pasien</th>
                                    <th class="px-4 py-3">Kategori Layanan</th>
                                    <th class="px-4 py-3">Tanggal Kunjungan</th>
                                    <th class="px-4 py-3 text-right">Biaya</th>
                                </tr>
                            </thead>
                            <tbody class="text-sm text-gray-700 divide-y divide-gray-100">
                                @forelse($rincianPendapatan as $item)
                                    <tr class="hover:bg-[#FAF6F0] transition-colors">
                                        <td class="px-4 py-3 font-semibold text-[#433422]">{{ $item->nama }}</td>
                                        <td class="px-4 py-3">
                                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-[#FAF6F0] text-[#8D5B3E] border border-[#E4D0D0]">
                                                {{-- Logika mengubah teks kategori menjadi lebih rapi --}}
                                                @if($item->kategori === 'hamil_kb')
                                                    Hamil & KB
                                                @else
                                                    {{ ucfirst($item->kategori) }}
                                                @endif
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-[#433422]">
                                            {{ \Carbon\Carbon::parse($item->created_at)->translatedFormat('d M Y') }}
                                        </td>
                                        <td class="px-4 py-3 text-right font-bold text-[#433422]">
                                            Rp {{ number_format($item->harga, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        {{-- Colspan di sini juga disesuaikan menjadi 4 mengikuti jumlah kolom --}}
                                        <td colspan="4" class="px-4 py-8 text-center text-gray-400 italic">
                                            Belum ada data pendapatan atau transaksi terekam pada bulan ini.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                            <tfoot>
                                <tr class="font-bold bg-gray-50 text-gray-900 border-t-2" style="border-color: #E4D0D0;">
                                    {{-- SEBELUMNYA colspan="4", KITA UBAH JADI colspan="3" BIAR PAS DENGAN JUMLAH KOLOM --}}
                                    <td colspan="3" class="px-4 py-3 text-right text-xs uppercase tracking-wider text-gray-500">Total Pendapatan:</td>
                                    <td class="px-4 py-3 text-right text-base text-[#8D5B3E]">
                                        Rp {{ number_format($totalDuit, 0, ',', '.') }}
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
                
                <!-- Footer Modal -->
                <div class="flex justify-end p-4 border-t bg-gray-50" style="border-color: #E4D0D0;">
                    <button type="button" 
                            class="px-4 py-2 text-sm font-medium text-white rounded-xl shadow-sm hover:opacity-90 transition-opacity"
                            style="background-color: #8D5B3E;" 
                            onclick="closeModal()">
                        Tutup Rincian
                    </button>
                </div>
                
            </div>
        </div>
    </div>

    <!-- SCRIPT PENGGERAK MODAL (MANUAL JAVASCRIPT) -->
    <script>
        function openModal() {
            const modal = document.getElementById('modalRincianPendapatan');
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden'; // Kunci scroll layar utama saat modal buka
        }

        function closeModal() {
            const modal = document.getElementById('modalRincianPendapatan');
            modal.classList.add('hidden');
            document.body.style.overflow = 'auto'; // Kembalikan scroll layar utama
        }

        // Opsional: Menutup modal jika user menekan tombol 'ESC' di keyboard
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeModal();
            }
        });
    </script>
    <!-- ========================================================================= -->
</x-app-layout>