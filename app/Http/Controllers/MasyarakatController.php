<?php

namespace App\Http\Controllers;

use App\Models\Masyarakat;
use Illuminate\Http\Request;

class MasyarakatController extends Controller
{
    public function index()
    {
        $masyarakats = Masyarakat::all();
        return view('masyarakat.index', compact('masyarakats'));
    }

    // Tambahkan method ini untuk menampilkan form tambah data
    public function create()
    {
        return view('masyarakat.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomor_kk'      => 'nullable|numeric',
            'nomor_ktp'     => 'required|numeric|unique:masyarakats,nomor_ktp',
            'nama'          => 'required|string|max:255',
            'alamat'        => 'required|string',
            'jenis_kelamin' => 'required|in:Laki-Laki,Perempuan',
        ]);

        Masyarakat::create($validated);

        return redirect()->route('masyarakat.index')
                         ->with('success', 'Data warga ' . $request->nama . ' berhasil disimpan!');
    }

    public function show(Masyarakat $masyarakat ): Masyarakat
    {
        $masyarakat = Masyarakat::with('keluhans')->where('id', $masyarakat->id)->first();
        return $masyarakat;
    }

    public function destroy(string $id)
    {
        return 'Halo, ini adalah pesan dari Method DESTROY untuk ID: ' . $id;
    }
    public function edit(String $id)
{
    $masyarakat = Masyarakat::findOrFail($id); 

return view('masyarakat.edit', compact('masyarakat'));

    return view('masyarakat.edit', compact('masyarakat'));
}
   public function update(Request $request, Masyarakat $masyarakat)
{
    // Pastikan ada variabel $validated di depan
    $validated = $request->validate([
        'nomor_kk'      => 'nullable|numeric',
        'nomor_ktp'     => 'required|numeric|unique:masyarakats,nomor_ktp,' . $masyarakat->id,
        'nama'          => 'required|string|max:255',
        'alamat'        => 'required|string',
        'jenis_kelamin' => 'required|in:Laki-Laki,Perempuan',
    ]);

    // Sekarang variabel $validated sudah ada isinya dan bisa digunakan
    $masyarakat->update($validated);

    return redirect()->route('masyarakat.index')
                     ->with('success', 'Data warga ' . $masyarakat->nama . ' berhasil diperbarui!');
}

    }



