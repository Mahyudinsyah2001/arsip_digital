<?php

// app/Http/Controllers/SKController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SK;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Response;

class SKController extends Controller
{
    public function index()
    {
        $sks = SK::all();
        return view('sk.index', compact('sks'));
    }

    public function create()
    {
        return view('sk.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'no_sk' => 'required',
            'tanggal' => 'required|date',
            'ket' => 'required',
            'berkas' => 'required|mimes:pdf,doc,docx|max:2048',
        ]);

        $berkasExtension = $request->file('berkas')->getClientOriginalExtension();
        $berkasPath = $request->file('berkas')->storeAs('public/storage', uniqid('file_') . '.' . $berkasExtension);

        SK::create([
            'no_sk' => $request->input('no_sk'),
            'tanggal' => $request->input('tanggal'),
            'ket' => $request->input('ket'),
            'berkas' => $berkasPath,
        ]);

        return redirect()->route('sk.index')->with('success', 'SK berhasil disimpan');
    }

    public function edit($id)
    {
        $sk = SK::findOrFail($id);
        return view('sk.edit', compact('sk'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'no_sk' => 'required',
            'tanggal' => 'required|date',
            'ket' => 'required',
            'berkas' => 'nullable|mimes:pdf,doc,docx|max:2048',
        ]);

        $sk = SK::findOrFail($id);

        if ($request->hasFile('berkas')) {
            // Hapus berkas lama
            File::delete(storage_path('app/' . $sk->berkas));

            // Upload berkas baru
            $berkasExtension = $request->file('berkas')->getClientOriginalExtension();
            $berkasPath = $request->file('berkas')->storeAs('public/storage', uniqid('file_') . '.' . $berkasExtension);
        } else {
            $berkasPath = $sk->berkas;
        }

        $sk->update([
            'no_sk' => $request->input('no_sk'),
            'tanggal' => $request->input('tanggal'),
            'ket' => $request->input('ket'),
            'berkas' => $berkasPath,
        ]);

        return redirect()->route('sk.index')->with('success', 'SK berhasil diperbarui');
    }

    public function destroy($id)
    {
        $sk = SK::findOrFail($id);

        // Hapus berkas terkait
        File::delete(storage_path('app/' . $sk->berkas));

        $sk->delete();

        return redirect()->route('sk.index')->with('success', 'SK berhasil dihapus');
    }
    public function download($id)
    {
        $sk = SK::findOrFail($id);
        $filePath = storage_path('app/' . $sk->berkas);

        return Response::download($filePath, 'sk_berkas.' . pathinfo($filePath, PATHINFO_EXTENSION));
    }
}
