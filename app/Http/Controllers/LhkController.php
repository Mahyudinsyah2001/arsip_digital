<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LHK;
use Illuminate\Support\Facades\Storage;

class LHKController extends Controller
{
    public function index()
    {
        $lhks = LHK::all();
        return view('lhk.index', compact('lhks'));
    }

    public function create()
    {
        return view('lhk.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'tahun' => 'required|numeric',
            'bidang' => 'required',
            'status' => 'required',
            'berkas' => 'required|mimes:pdf,doc,docx|max:2048',
        ]);

        $berkasExtension = $request->file('berkas')->getClientOriginalExtension();
        $berkasPath = $request->file('berkas')->storeAs('public/storage', uniqid('file_') . '.' . $berkasExtension);

        LHK::create([
            'nama' => $request->input('nama'),
            'tahun' => $request->input('tahun'),
            'bidang' => $request->input('bidang'),
            'status' => $request->input('status'),
            'berkas' => $berkasPath,
        ]);

        return redirect()->route('lhk.index')->with('success', 'LHK berhasil disimpan');
    }

    public function edit($id)
    {
        $lhk = LHK::find($id);
        return view('lhk.edit', compact('lhk'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required',
            'tahun' => 'required|numeric',
            'bidang' => 'required',
            'status' => 'required',
            'berkas' => 'nullable|mimes:pdf,doc,docx|max:2048',
        ]);

        $lhk = LHK::find($id);

        if ($request->hasFile('berkas')) {
            Storage::delete($lhk->berkas);

            $berkasExtension = $request->file('berkas')->getClientOriginalExtension();
            $berkasPath = $request->file('berkas')->storeAs('public/storage', uniqid('file_') . '.' . $berkasExtension);
            $lhk->berkas = $berkasPath;
        }

        $lhk->update([
            'nama' => $request->input('nama'),
            'tahun' => $request->input('tahun'),
            'bidang' => $request->input('bidang'),
            'status' => $request->input('status'),
        ]);

        return redirect()->route('lhk.index')->with('success', 'LHK berhasil diperbarui');
    }

    public function destroy($id)
    {
        $lhk = LHK::find($id);
        Storage::delete($lhk->berkas);
        $lhk->delete();
        return redirect()->route('lhk.index')->with('success', 'LHK berhasil dihapus');
    }

    public function download($id)
    {
        $lhk = LHK::find($id);
        $fileUrl = storage_path('app/' . $lhk->berkas);
        return response()->download($fileUrl, $lhk->nama . '.' . pathinfo($fileUrl, PATHINFO_EXTENSION));
    }

    public function show($id)
    {
        $lhk = LHK::find($id);
        return view('lhk.show', compact('lhk'));
    }
}
