<?php

namespace App\Http\Controllers;

use App\Models\mapel;
use App\Models\Guru;
use Illuminate\Http\Request;

class MapelController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Mapel::with('gurus')->get();
        $gurus = Guru::all();
        return view('pages.mapel.mapel', compact('data', 'gurus'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $gurus = Guru::all();
        return view('pages.mapel.mapel_tambah', compact('gurus'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = Mapel::create([
            'nama_mapel' => $request->nama_mapel
        ]);
        $data->gurus()->sync($request->gurus);
        return redirect()->route('mapel.index')
            ->with('success', 'Data berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(mapel $mapel)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(mapel $mapel)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $data = Mapel::find($id);
        $data->update([
            'nama_mapel' => $request->nama_mapel
        ]);
        $data->gurus()->sync($request->gurus);
        return redirect()->route('mapel.index')
            ->with('success', 'Data berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $data = Mapel::find($id);
        $data->gurus()->detach();
        $data->delete();
        return redirect()->route('mapel.index')
            ->with('success', 'Data berhasil dihapus');
    }
}
