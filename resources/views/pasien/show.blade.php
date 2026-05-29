<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Detail Pasien: {{ $pasien->nama }}
            </h2>
            <a href="{{ route('pasien.index') }}" class="text-gray-500 hover:underline">Kembali</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-6 bg-white shadow sm:rounded-lg">
                <h3 class="text-lg font-bold mb-4 border-b pb-2">Biodata Pasien</h3>
                <div class="grid grid-cols-2 gap-4">
                    <div><p class="text-gray-600">NIK: <span class="text-black font-semibold">{{ $pasien->nik }}</span></p></div>
                    <div><p class="text-gray-600">Tgl Lahir: <span class="text-black">{{ $pasien->tgl_lahir }}</span></p></div>
                    <div class="col-span-2"><p class="text-gray-600">Alamat: <span class="text-black">{{ $pasien->alamat }}</span></p></div>
                </div>
            </div>

            <div class="p-6 bg-white shadow sm:rounded-lg">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-bold">Riwayat Pemeriksaan</h3>
                    <a href="{{ route('rekam-medis.create', ['pasien_id' => $pasien->id]) }}" class="bg-indigo-600 text-white px-4 py-2 rounded-md text-sm">
                        + Tambah Catatan Medis
                    </a>
                </div>

                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50">
                            <th class="p-3 border">Tanggal</th>
                            <th class="p-3 border">Keluhan</th>
                            <th class="p-3 border">Diagnosa</th>
                            <th class="p-3 border">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pasien->rekamMedis as $rm)
                        <tr>
                            <td class="p-3 border">{{ $rm->tgl_periksa }}</td>
                            <td class="p-3 border">{{ $rm->keluhan }}</td>
                            <td class="p-3 border">{{ $rm->diagnosa }}</td>
                            <td class="p-3 border">{{ $rm->tindakan }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="p-3 border text-center text-gray-500">Belum ada riwayat pemeriksaan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>