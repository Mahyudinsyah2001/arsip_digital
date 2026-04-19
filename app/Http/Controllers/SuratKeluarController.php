<?php

// app/Http/Controllers/SuratKeluarController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SuratKeluar;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Response;

class SuratKeluarController extends Controller
{
    public function index()
    {
        $suratKeluars = SuratKeluar::all();
        return view('surat_keluar.index', compact('suratKeluars'));
    }

    public function create()
    {
        return view('surat_keluar.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'penerima' => 'required',
            'tanggal' => 'required|date',
            'telp' => 'required',
            'tujuan' => 'required',
            'berkas' => 'required|mimes:pdf,doc,docx|max:2048',
            'ttd' => 'required|mimes:png,jpg,jpeg|max:2048',
        ]);

        $berkasExtension = $request->file('berkas')->getClientOriginalExtension();
        $ttdExtension = $request->file('ttd')->getClientOriginalExtension();

        $berkasPath = $request->file('berkas')->storeAs('public/storage', uniqid('berkas_') . '.' . $berkasExtension);
        $ttdPath = $request->file('ttd')->storeAs('public/storage', uniqid('ttd_') . '.' . $ttdExtension);

        SuratKeluar::create([
            'penerima' => $request->input('penerima'),
            'tanggal' => $request->input('tanggal'),
            'telp' => $request->input('telp'),
            'tujuan' => $request->input('tujuan'),
            'berkas' => $berkasPath,
            'ttd' => $ttdPath,
        ]);

        return redirect()->route('surat-keluar.index')->with('success', 'Surat Keluar berhasil disimpan');
    }

    public function edit($id)
    {
        $suratKeluar = SuratKeluar::findOrFail($id);
        return view('surat_keluar.edit', compact('suratKeluar'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'penerima' => 'required',
            'tanggal' => 'required|date',
            'telp' => 'required',
            'tujuan' => 'required',
            'berkas' => 'nullable|mimes:pdf,doc,docx|max:2048',
            'ttd' => 'nullable|mimes:png,jpg,jpeg|max:2048',
        ]);

        $suratKeluar = SuratKeluar::findOrFail($id);

        if ($request->hasFile('berkas')) {
            // Hapus berkas lama
            File::delete(storage_path('app/' . $suratKeluar->berkas));

            // Upload berkas baru
            $berkasExtension = $request->file('berkas')->getClientOriginalExtension();
            $berkasPath = $request->file('berkas')->storeAs('public/storage', uniqid('berkas_') . '.' . $berkasExtension);
        } else {
            $berkasPath = $suratKeluar->berkas;
        }

        if ($request->hasFile('ttd')) {
            // Hapus tanda tangan lama
            File::delete(storage_path('app/' . $suratKeluar->ttd));

            // Upload tanda tangan baru
            $ttdExtension = $request->file('ttd')->getClientOriginalExtension();
            $ttdPath = $request->file('ttd')->storeAs('public/storage', uniqid('ttd_') . '.' . $ttdExtension);
        } else {
            $ttdPath = $suratKeluar->ttd;
        }

        $suratKeluar->update([
            'penerima' => $request->input('penerima'),
            'tanggal' => $request->input('tanggal'),
            'telp' => $request->input('telp'),
            'tujuan' => $request->input('tujuan'),
            'berkas' => $berkasPath,
            'ttd' => $ttdPath,
        ]);

        return redirect()->route('surat-keluar.index')->with('success', 'Surat Keluar berhasil diperbarui');
    }

    public function destroy($id)
    {
        $suratKeluar = SuratKeluar::findOrFail($id);

        // Hapus berkas terkait
        File::delete(storage_path('app/' . $suratKeluar->berkas));

        // Hapus tanda tangan terkait
        File::delete(storage_path('app/' . $suratKeluar->ttd));

        $suratKeluar->delete();

        return redirect()->route('surat-keluar.index')->with('success', 'Surat Keluar berhasil dihapus');
    }

    public function downloadberkas($id)
    {
        $suratKeluar = SuratKeluar::findOrFail($id);
        $berkasPath = storage_path('app/' . $suratKeluar->berkas);

        return Response::download($berkasPath, 'surat_keluar_berkas.' . pathinfo($berkasPath, PATHINFO_EXTENSION));
    }
    public function downloadttd($id)
    {
        $suratKeluar = SuratKeluar::findOrFail($id);
        $berkasPath = storage_path('app/' . $suratKeluar->ttd);

        return Response::download($berkasPath, 'surat_keluar_berkas.' . pathinfo($berkasPath, PATHINFO_EXTENSION));
    }

    public function show($id)
    {
        $suratKeluar = SuratKeluar::findOrFail($id);
        return view('surat_keluar.show', compact('suratKeluar'));
    }
}
