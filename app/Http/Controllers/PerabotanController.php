<?php

namespace App\Http\Controllers;

use App\Models\Perabotan;
use Illuminate\Http\Request;

class PerabotanController extends Controller
{
    public function index()
    {
        $data = Perabotan::all();
        return view('perabotan.index', compact('data'));
    }

    public function create()
    {
        return view('perabotan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_perabotan' => 'required',
            'jenis' => 'required',
            'stok' => 'required|integer',
            'harga' => 'required|numeric'
        ]);

        Perabotan::create($request->all());

        return redirect('/perabotan')->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $data = Perabotan::findOrFail($id);
        return view('perabotan.edit', compact('data'));
    }

    public function show($id)
{
    $data = Perabotan::findOrFail($id);
    return view('perabotan.show', compact('data'));
}

    public function update(Request $request, $id)
    {
        $data = Perabotan::findOrFail($id);

        $data->update($request->all());

        return redirect('/perabotan')->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        $data = Perabotan::findOrFail($id);
        $data->delete();

        return redirect('/perabotan')->with('success', 'Data berhasil dihapus');
    }
}
