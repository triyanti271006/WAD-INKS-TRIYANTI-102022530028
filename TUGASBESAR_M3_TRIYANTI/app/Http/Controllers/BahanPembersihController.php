<?php

namespace App\Http\Controllers;

use App\Models\BahanPembersih;
use Illuminate\Http\Request;

class BahanPembersihController extends Controller
{
    public function index()
    {
        $bahanPembersih = BahanPembersih::latest()->get();

        return view('bahan-pembersih.index', compact('bahanPembersih'));
    }

    public function create()
    {
        return view('bahan-pembersih.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_bahan' => 'required|string|max:255',
            'merek' => 'required|string|max:255',
            'stok' => 'required|integer|min:0',
            'satuan' => 'required|in:kg,liter,pcs,botol',
        ]);

        BahanPembersih::create($validated);

        return redirect()->route('bahan-pembersih.index')
            ->with('pesan', 'Data bahan pembersih berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $bahanPembersih = BahanPembersih::findOrFail($id);

        return view('bahan-pembersih.edit', compact('bahanPembersih'));
    }

    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'nama_bahan' => 'required|string|max:255',
            'merek' => 'required|string|max:255',
            'stok' => 'required|integer|min:0',
            'satuan' => 'required|in:kg,liter,pcs,botol',
        ]);

        $bahanPembersih = BahanPembersih::findOrFail($id);
        $bahanPembersih->update($validated);

        return redirect()->route('bahan-pembersih.index')
            ->with('pesan', 'Data bahan pembersih berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        $bahanPembersih = BahanPembersih::findOrFail($id);
        $bahanPembersih->delete();

        return redirect()->route('bahan-pembersih.index')
            ->with('pesan', 'Data bahan pembersih berhasil dihapus.');
    }
}