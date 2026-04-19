<?php
// app/Http/Controllers/SuratMasukController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SuratMasuk;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Response;

class SuratMasukController extends Controller
{
    public function index()
    {
        $suratMasuks = SuratMasuk::all();
        return view('surat_masuk.index', compact('suratMasuks'));
    }

    public function create()
    {
        return view('surat_masuk.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'no_surat' => 'required',
            'masuk' => 'required|date',
            'perihal' => 'required',
            'penerima' => 'required',
            'pengirim' => 'required',
            'berkas' => 'required|mimes:pdf,doc,docx|max:2048',
            'ttd' => 'required|mimes:png,jpg,jpeg|max:2048',
        ]);

        $berkasExtension = $request->file('berkas')->getClientOriginalExtension();
        $ttdExtension = $request->file('ttd')->getClientOriginalExtension();

        $berkasPath = $request->file('berkas')->storeAs('public/storage', uniqid('berkas_') . '.' . $berkasExtension);
        $ttdPath = $request->file('ttd')->storeAs('public/storage', uniqid('ttd_') . '.' . $ttdExtension);

        SuratMasuk::create([
            'no_surat' => $request->input('no_surat'),
            'masuk' => $request->input('masuk'),
            'perihal' => $request->input('perihal'),
            'penerima' => $request->input('penerima'),
            'pengirim' => $request->input('pengirim'),
            'berkas' => $berkasPath,
            'ttd' => $ttdPath,
        ]);

        return redirect()->route('surat-masuk.index')->with('success', 'Surat Masuk berhasil disimpan');
    }

    public function edit($id)
    {
        $suratMasuk = SuratMasuk::findOrFail($id);
        return view('surat_masuk.edit', compact('suratMasuk'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'no_surat' => 'required',
            'masuk' => 'required|date',
            'perihal' => 'required',
            'penerima' => 'required',
            'pengirim' => 'required',
            'berkas' => 'nullable|mimes:pdf,doc,docx|max:2048',
            'ttd' => 'nullable|mimes:png,jpg,jpeg|max:2048',
        ]);

        $suratMasuk = SuratMasuk::findOrFail($id);

        if ($request->hasFile('berkas')) {
            // Hapus berkas lama
            File::delete(storage_path('app/' . $suratMasuk->berkas));

            // Upload berkas baru
            $berkasExtension = $request->file('berkas')->getClientOriginalExtension();
            $berkasPath = $request->file('berkas')->storeAs('public/storage', uniqid('berkas_') . '.' . $berkasExtension);
        } else {
            $berkasPath = $suratMasuk->berkas;
        }

        if ($request->hasFile('ttd')) {
            // Hapus tanda tangan lama
            File::delete(storage_path('app/' . $suratMasuk->ttd));

            // Upload tanda tangan baru
            $ttdExtension = $request->file('ttd')->getClientOriginalExtension();
            $ttdPath = $request->file('ttd')->storeAs('public/storage', uniqid('ttd_') . '.' . $ttdExtension);
        } else {
            $ttdPath = $suratMasuk->ttd;
        }

        $suratMasuk->update([
            'no_surat' => $request->input('no_surat'),
            'masuk' => $request->input('masuk'),
            'perihal' => $request->input('perihal'),
            'penerima' => $request->input('penerima'),
            'pengirim' => $request->input('pengirim'),
            'berkas' => $berkasPath,
            'ttd' => $ttdPath,
        ]);

        return redirect()->route('surat-masuk.index')->with('success', 'Surat Masuk berhasil diperbarui');
    }

    public function destroy($id)
    {
        $suratMasuk = SuratMasuk::findOrFail($id);

        // Hapus berkas dan tanda tangan
        File::delete([
            storage_path('app/' . $suratMasuk->berkas),
            storage_path('app/' . $suratMasuk->ttd),
        ]);

        $suratMasuk->delete();

        return redirect()->route('surat-masuk.index')->with('success', 'Surat Masuk berhasil dihapus');
    }

    public function downloadberkas($id)
    {
        $suratMasuk = SuratMasuk::findOrFail($id);
        $berkasPath = storage_path('app/' . $suratMasuk->berkas);

        return response()->download($berkasPath, 'surat_masuk_berkas.' . pathinfo($berkasPath, PATHINFO_EXTENSION));
    }
    public function downloadttd($id)
    {
        $suratMasuk = SuratMasuk::findOrFail($id);
        $berkasPath = storage_path('app/' . $suratMasuk->ttd);

        return response()->download($berkasPath, 'surat_masuk_berkas.' . pathinfo($berkasPath, PATHINFO_EXTENSION));
    }

    public function show($id)
    {
        $suratMasuk = SuratMasuk::findOrFail($id);
        return view('surat_masuk.show', compact('suratMasuk'));
    }
}
