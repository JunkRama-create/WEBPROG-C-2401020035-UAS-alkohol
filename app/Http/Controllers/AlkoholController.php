<?php

namespace App\Http\Controllers;

use App\Models\Alkohol;
use Illuminate\Http\Request;

class AlkoholController extends Controller
{
    public function index()
    {
        $alkohols = Alkohol::all();
        return view('alkohol.index', compact('alkohols'));
    }

    public function create()
    {
        return view('alkohol.create');
    }

    public function store(Request $request)
    {
        Alkohol::create([
            'nama_minuman' => $request->nama_minuman,
            'kadar' => $request->kadar,
            'stok' => $request->stok
        ]);

        return redirect()->route('alkohol.index')->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $alkohol = Alkohol::findOrFail($id);
        return view('alkohol.edit', compact('alkohol'));
    }

    public function update(Request $request, $id)
    {
        $alkohol = Alkohol::findOrFail($id);
        $alkohol->update($request->all());

        return redirect()->route('alkohol.index')->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        Alkohol::findOrFail($id)->delete();
        return redirect()->route('alkohol.index')->with('success', 'Data berhasil dihapus');
    }
}
