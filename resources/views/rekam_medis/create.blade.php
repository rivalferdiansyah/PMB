<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tambah Rekam Medis: {{ $pasien->nama }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow sm:rounded-lg">
                <form action="{{ route('rekam-medis.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="pasien_id" value="{{ $pasien->id }}">

                    <div class="grid grid-cols-1 gap-6">
                        <div>
                            <x-input-label for="tgl_periksa" value="Tanggal Periksa" />
                            <x-text-input id="tgl_periksa" name="tgl_periksa" type="date" class="block mt-1 w-full" required />
                        </div>
                        <div>
                            <x-input-label for="keluhan" value="Keluhan" />
                            <textarea name="keluhan" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm" rows="3" required></textarea>
                        </div>
                        <div>
                            <x-input-label for="diagnosa" value="Diagnosa" />
                            <textarea name="diagnosa" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm" rows="3" required></textarea>
                        </div>
                        <div>
                            <x-input-label for="tindakan" value="Tindakan / Terapi" />
                            <textarea name="tindakan" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm" rows="3" required></textarea>
                        </div>
                    </div>

                    <div class="flex justify-end mt-6">
                        <x-primary-button>Simpan Catatan Medis</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>