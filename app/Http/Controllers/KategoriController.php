<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index()
    {
        $kategori = Kategori::all();
        return view('tugas.Kategori.index', compact('Kategori'));
    }

    public function create()
    {
        return view('tugas.Kategori.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kategori'       => 'required'
        ]);

        $Kategori                      = new Kategori();
        $Kategori->nama_kategori       = $request->nama_kategori;
        $Kategori->save();

        return redirect()->route('Kategori.index');
    }

    public function show(string $id)
    {
        $Kategori = Kategori::findOrFail($id);
        return view('tugas.Kategori.show', compact('Kategori'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $Kategori = Kategori::findOrFail($id);
        return view('tugas.Kategori.edit', compact('Kategori'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'nama_kategori'       => 'required'
        ]);

        $Kategori                      = Kategori::findOrFail($id);
        $Kategori->nama_kategori       = $request->nama_kategori;
        $Kategori->save();

        return redirect()->route('Kategori.index');
    }

    public function destroy(string $id)
    {
        $Kategori = Kategori::findOrFail($id);
        $Kategori->delete();
        return redirect()->route('Kategori.index'); 
    }
}
