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
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">
                <div class="bg-white p-6 rounded-2xl shadow-sm border-b-4 hover:shadow-md hover:translate-y-[-3px] transition-all" style="border-color: #8D5B3E;">
                    <div class="flex items-center justify-between mb-4">
                        <p class="text-xs font-bold text-black uppercase tracking-widest">Total Pasien</p>
                        <span class="text-xl"><i class="fas fa-users text-[#8D5B3E] text-lg"></i></span>
                    </div>
                    <h2 class="text-3xl font-black text-gray-800">{{ $countPasien }}</h2>
                    <p class="text-[10px] text-gray-400 mt-1">*Bulan {{ date('F') }}</p>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-sm border-b-4 hover:shadow-md hover:translate-y-[-3px] transition-all" style="border-color: #8D5B3E;">
                    <div class="flex items-center justify-between mb-4">
                        <p class="text-xs font-bold text-black uppercase tracking-widest">Pendapatan</p>
                        <span class="text-xl"><i class="fas fa-wallet text-[#8D5B3E] text-lg"></i></span>
                    </div>
                    <h2 class="text-2xl font-black text-gray-800">Rp {{ number_format($totalDuit, 0, ',', '.') }}</h2>
                    <p class="text-[10px] text-gray-400 mt-1">*Bulan {{ date('F') }}</p>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-sm border-b-4 hover:shadow-md hover:translate-y-[-3px] transition-all" style="border-color: #8D5B3E;">
                    <div class="flex items-center justify-between mb-4">
                        <p class="text-xs font-bold text-black uppercase tracking-widest">Lahiran</p>
                        <span class="text-xl"><i class="fas fa-baby text-[#8D5B3E] text-lg"></i></span>
                    </div>
                    <h2 class="text-3xl font-black text-gray-800">{{ $countLahiran }}</h2>
                    <p class="text-[10px] text-gray-400 mt-1">*Bulan {{ date('F') }}</p>
                </div>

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
</x-app-layout>