<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use App\Models\RekamMedis;
use Illuminate\Http\Request;

class RekamMedisController extends Controller
{
    // Form tambah rekam medis untuk pasien spesifik
    public function create(Request $request)
    {
        $pasien = Pasien::findOrFail($request->pasien_id);
        return view('rekam_medis.create', compact('pasien'));
    }

    // Simpan catatan medis
    public function store(Request $request)
    {
        $request->validate([
            'pasien_id' => 'required',
            'tgl_periksa' => 'required|date',
            'keluhan' => 'required',
            'diagnosa' => 'required',
            'tindakan' => 'required',
        ]);

        RekamMedis::create($request->all());

        return redirect()->route('pasien.show', $request->pasien_id)
                         ->with('success', 'Catatan medis berhasil ditambahkan!');
    }
}
