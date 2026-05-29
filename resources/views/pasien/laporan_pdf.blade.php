<!DOCTYPE html>
<html>
<head>
    <title>Laporan Data Pasien</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }
        .header { margin-bottom: 30px; }
    </style>
</head>
<body>
    <div class="text-center header">
        <h2 style="margin-bottom: 5px;">LAPORAN DATA PASIEN</h2>
        <h3 style="margin-top: 0;">PMB Bidan Iis Hanipah</h3>
        {{-- Menampilkan periode di PDF --}}
        <p>Periode: {{ request('filter_bulan') ? \Carbon\Carbon::parse(request('filter_bulan'))->translatedFormat('F Y') : 'Semua Periode' }}</p>
    </div>

    <table>
    <thead>
        <tr style="background-color: #f2f2f2;">
            <th width="30">No</th>
            <th width="80">Tanggal</th>
            <th>Nama Pasien</th>
            <th>NIK</th>
            <th>Jenis Pasien</th> {{-- Tambah Kolom Baru --}}
            <th>Harga (Rp)</th>
        </tr>
    </thead>
        <tbody>
            @foreach($pasiens as $pasien)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td>{{ $pasien->created_at->format('d/m/Y') }}</td>
                <td>{{ $pasien->nama }}</td>
                <td>{{ $pasien->nik }}</td>
                {{-- Menampilkan kategori dengan huruf awal kapital --}}
                <td>
                    @if($pasien->kategori == 'hamil_kb')
                        Hamil & KB
                    @else
                        {{ ucfirst($pasien->kategori) }}
                    @endif
                </td>
                <td class="text-right">{{ number_format($pasien->harga, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="font-bold" style="background-color: #f9f9f9;">
                {{-- Colspan naik jadi 5 karena ada kolom baru --}}
                <td colspan="5" class="text-right">TOTAL PENDAPATAN</td>
                <td class="text-right">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>

    <div style="margin-top: 30px; float: right; text-align: center;">
        <p>Arjasari, {{ date('d F Y') }}</p>
        <br><br><br>
        <p><strong>( Bidan Iis Hanipah )</strong></p>
    </div>
</body>
</html>