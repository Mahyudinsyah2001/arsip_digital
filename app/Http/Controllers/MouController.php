<?php

// app/Http/Controllers/MOUController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MOU;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Storage;

class MOUController extends Controller
{
    public function index()
    {
        $mous = MOU::all();
        return view('mou.index', compact('mous'));
    }

    public function create()
    {
        return view('mou.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'ket' => 'required',
            'berkas' => 'required|mimes:pdf,doc,docx|max:2048',
        ]);

        $berkasExtension = $request->file('berkas')->getClientOriginalExtension();
        $berkasPath = $request->file('berkas')->storeAs('public/storage', uniqid('file_') . '.' . $berkasExtension);

        MOU::create([
            'tanggal' => $request->input('tanggal'),
            'ket' => $request->input('ket'),
            'berkas' => $berkasPath,
        ]);

        return redirect()->route('mou.index')->with('success', 'MOU berhasil disimpan');
    }

    public function edit($id)
    {
        $mou = MOU::findOrFail($id);
        return view('mou.edit', compact('mou'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'ket' => 'required',
            'berkas' => 'nullable|mimes:pdf,doc,docx|max:2048',
        ]);

        $mou = MOU::findOrFail($id);

        if ($request->hasFile('berkas')) {
            // Hapus berkas lama
            File::delete(storage_path('app/' . $mou->berkas));

            // Upload berkas baru
            $berkasExtension = $request->file('berkas')->getClientOriginalExtension();
            $berkasPath = $request->file('berkas')->storeAs('public/storage', uniqid('file_') . '.' . $berkasExtension);
        } else {
            $berkasPath = $mou->berkas;
        }

        $mou->update([
            'tanggal' => $request->input('tanggal'),
            'ket' => $request->input('ket'),
            'berkas' => $berkasPath,
        ]);

        return redirect()->route('mou.index')->with('success', 'MOU berhasil diperbarui');
    }

    public function destroy($id)
    {
        $mou = MOU::findOrFail($id);

        // Hapus berkas terkait
        File::delete(storage_path('app/' . $mou->berkas));

        $mou->delete();

        return redirect()->route('mou.index')->with('success', 'MOU berhasil dihapus');
    }
    public function download($id)
    {
        $mou = MOU::findOrFail($id);
        $filePath = storage_path('app/' . $mou->berkas);

        return Response::download($filePath, 'mou_berkas.' . pathinfo($filePath, PATHINFO_EXTENSION));
    }
}
