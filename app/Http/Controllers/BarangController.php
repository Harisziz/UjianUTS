<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        // SEARCH LIVE
        $search = $request->get('search');

        $data = Barang::when($search, function ($query) use ($search) {
                $query->where('kode', 'like', "%{$search}%")
                      ->orWhere('nama_barang', 'like', "%{$search}%")
                      ->orWhere('harga', 'like', "%{$search}%");
            })
            ->orderBy('nama_barang', 'ASC')
            ->paginate(5) // PAGINATION
            ->withQueryString(); // supaya pagination tetap bawa keyword search

        return view('barang.index', compact('data', 'search'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode' => 'required',
            'nama_barang' => 'required',
            'harga' => 'required|numeric',
        ]);

        Barang::create($request->all());

        return redirect()->route('barang.index')->with('success', 'Barang berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'kode' => 'required',
            'nama_barang' => 'required',
            'harga' => 'required|numeric',
        ]);

        Barang::find($id)->update($request->all());

        return redirect()->route('barang.index')->with('success', 'Barang berhasil diperbarui!');
    }

    public function destroy($id)
    {
        Barang::find($id)->delete();

        return redirect()->route('barang.index')->with('success', 'Barang berhasil dihapus!');
    }
}
