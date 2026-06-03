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
            'suhu_input'            => 'nullable|string', // Ditambahkan ke validasi karena dari HTML
            'tensi_input'           => 'nullable|string', // Ditambahkan ke validasi karena dari HTML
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

        // ==================================================================================
        // --- PROSES PENGGABUNGAN PERBAIKAN: PAKAI TANDA PIPA (|) AGAR AMAN JIKA TENSI PAKAI (/) ---
        // ==================================================================================
        $suhu = $request->filled('suhu_input') ? $request->suhu_input . ' °C' : '-';
        $tensi = $request->filled('tensi_input') ? $request->tensi_input . ' mmHg' : '-';

        // Sekarang digabung pakai tanda | (Contoh hasil: "36.5 °C | 120/80 mmHg")
        $data['suhu_tensi'] = $suhu . ' | ' . $tensi;
        // ==================================================================================

        // --- Logika Penyelamat Kolom Keterangan (Tetap Dipertahankan untuk Data Medis) ---
        if ($request->kategori !== 'hamil_kb') {
            if ($request->kategori === 'berobat') {
                $data['sub_kategori'] = $request->obat ?: null; 
            } elseif ($request->kategori === 'imunisasi') {
                $data['sub_kategori'] = $request->jenis_imunisasi ?: null;
            } else {
                $data['sub_kategori'] = null;
            }
        }
        // ----------------------------------------------------------------------------------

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

    public function dashboard()
    {
        $bulanIni = date('m');
        $tahunIni = date('Y');

        // 1. Ambil data pasien bulan ini untuk dihitung statistiknya
        $pasienBulanIni = Pasien::whereMonth('created_at', $bulanIni)
                                ->whereYear('created_at', $tahunIni)
                                ->get();

        // 2. Hitung statistik komprehensif untuk ringkasan 6 card dashboard
        $countPasien    = $pasienBulanIni->count();
        $totalDuit      = $pasienBulanIni->sum('harga');
        $countLahiran   = $pasienBulanIni->where('kategori', 'lahiran')->count();
        $countImunisasi = $pasienBulanIni->where('kategori', 'imunisasi')->count();
        
        // --- TAMBAHAN BARU: Menghitung statistik kategori Hamil_KB dan Berobat ---
        $countHamilKB   = $pasienBulanIni->where('kategori', 'hamil_kb')->count();
        $countBerobat   = $pasienBulanIni->where('kategori', 'berobat')->count();
        // ------------------------------------------------------------------------

        // 3. QUERY UTAMA: Ambil rincian pasien yang berkontribusi pada pendapatan bulan ini
        $rincianPendapatan = Pasien::whereMonth('created_at', $bulanIni)
                                   ->whereYear('created_at', $tahunIni)
                                   ->where('harga', '>', 0) // Hanya mengambil yang ada biayanya
                                   ->orderBy('created_at', 'desc')
                                   ->get();

        // 4. Data untuk keperluan Grafik Kunjungan (7 Hari Terakhir)
        $labelGrafik = [];
        $dataGrafik  = [];
        for ($i = 6; $i >= 0; $i--) {
            $tanggal = date('Y-m-d', strtotime("-$i days"));
            $labelGrafik[] = date('d M', strtotime($tanggal));
            $dataGrafik[]  = Pasien::whereDate('created_at', $tanggal)->count();
        }

        // 5. Lempar semua variabel (Termasuk variabel hitungan baru) ke view dashboard
        return view('dashboard', compact(
            'countPasien',
            'totalDuit',
            'countLahiran',
            'countImunisasi',
            'countHamilKB',  // <--- Dikirim ke view
            'countBerobat',  // <--- Dikirim ke view
            'rincianPendapatan',
            'labelGrafik',
            'dataGrafik'
        ));
    }
}