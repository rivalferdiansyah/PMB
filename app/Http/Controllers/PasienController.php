<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class PasienController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $filterBulan = $request->input('filter_bulan');

        $query = Pasien::query();

        if ($filterBulan) {
            $tahunInput = date('Y', strtotime($filterBulan));
            $bulanInput = date('m', strtotime($filterBulan));

            $query->whereYear('created_at', $tahunInput)
                ->whereMonth('created_at', $bulanInput);
        }

        $query->when($search, function ($q) use ($search) {
            $q->where(function ($subQuery) use ($search) {
                $subQuery->where('nama', 'like', "%{$search}%")
                        ->orWhere('nik', 'like', "%{$search}%")
                        ->orWhere('nama_suami', 'like', "%{$search}%");
            });
        });

        $pasiens = $query->orderBy('id', 'asc')->get();

        $totalPendapatan = $pasiens->sum('harga');

        return view('pasien.index', compact('pasiens', 'totalPendapatan'));
    }

    public function create(Request $request)
    {
        $pasienLama = null;
        $kategoriDipilih = $request->query('kategori', '');

        if ($request->has('from_id')) {
            $pasienLama = Pasien::find($request->from_id);
        }

        return view('pasien.create', compact('pasienLama', 'kategoriDipilih'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kategori'              => 'required|in:berobat,lahiran,hamil_kb,imunisasi',
            'sub_kategori'          => 'nullable|string',
            'nama'                  => 'required|string|max:255',
            'nama_suami'            => 'nullable|string|max:255',
            'umur'                  => 'required|numeric',
            'tgl_lahir'             => 'nullable|date',
            'alamat'                => 'nullable|string',
            'diagnosa'              => 'nullable|string',
            'obat'                  => 'nullable|string',
            'suhu_tensi'            => 'nullable|string',
            'harga'                 => 'nullable|numeric',
            'pembayaran'            => 'nullable|string',
            'nik'                   => 'nullable|string|max:20',
            'no_reg'                => 'nullable|string',
            'tgl_partus'            => 'nullable|date',
            'jam_partus'            => 'nullable',
            'jk'                    => 'nullable|in:L,P',
            'bb_pb_lk'              => 'nullable|string',
            'as_score'              => 'nullable|string',
            'tgl_keluar'            => 'nullable|date',
            'nama_ayah'             => 'nullable|string',
            'bb'                    => 'nullable|string',
            'tb'                    => 'nullable|string',
            'jenis_imunisasi'       => 'nullable|string',
            'tgl_kunjungan_ulang'   => 'nullable|string',
        ]);
        
        $data = $validated;

        if ($request->kategori === 'lahiran' && $request->filled('diagnosa_khusus_lahiran')) {
            $data['diagnosa'] = $request->diagnosa_khusus_lahiran;
        }

        if ($request->kategori !== 'lahiran') {
            $data['pembayaran'] = null;
        }

        $data['nik'] = $request->nik ?: null;

        Pasien::create($data);

        return redirect()->route('pasien.index')->with('success', 'Data Berhasil Disimpan!');
    }

    public function update(Request $request, Pasien $pasien)
    {
        $request->validate([
            'kategori' => 'required|in:berobat,lahiran,hamil_kb,imunisasi',
            'nama'     => 'required|string|max:255',
            'umur'     => 'required|numeric',
        ]);

        $pasien->update($request->all());
        return redirect()->route('pasien.index')->with('success', 'Data Pasien Berhasil Diperbarui!');
    }

    public function show(Pasien $pasien) { return view('pasien.show', compact('pasien')); }
    public function edit(Pasien $pasien) { return view('pasien.edit', compact('pasien')); }
    public function destroy(Pasien $pasien)
    {
        $pasien->delete();
        return redirect()->route('pasien.index')->with('success', 'Data Pasien Berhasil Dihapus!');
    }

    public function cetak_pdf(Request $request)
    {
        $query = Pasien::query();

        if ($request->filled('filter_bulan')) {
            $filterBulan = $request->input('filter_bulan');
            $tahun = date('Y', strtotime($filterBulan));
            $bulan = date('m', strtotime($filterBulan));

            $query->whereYear('created_at', $tahun)
                ->whereMonth('created_at', $bulan);
        }

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                ->orWhere('nik', 'like', "%{$search}%");
            });
        }

        $pasiens = $query->orderBy('id', 'asc')->get();
        
        $totalPendapatan = $pasiens->sum('harga');

        $pdf = Pdf::loadView('pasien.laporan_pdf', compact('pasiens', 'totalPendapatan'));
        
        return $pdf->setPaper('a4', 'landscape')->download('laporan-pmb-bidan-iis.pdf');
    }
}