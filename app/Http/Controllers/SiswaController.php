<?php

namespace App\Http\Controllers;

use App\Models\siswa;
use Illuminate\Http\Request;
use App\Models\Jurusan;
use App\Models\Kelas;

class SiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = siswa::all();
        $jurusans = Jurusan::all();
        $kelas = Kelas::all();
        return view('pages.siswa.siswa', compact('data', 'jurusans', 'kelas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $jurusans = Jurusan::all();
        $kelas = Kelas::all();

        return view('pages.siswa.siswa_tambah', compact('jurusans', 'kelas'));

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $jurusans = Jurusan::all();
        $kelas = Kelas::all();
        $data = siswa::create($request->all());
        return redirect()->route('siswa.index')->with('success', 'Data berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(siswa $siswa)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(siswa $siswa)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $data = siswa::find($id);
        $data->update($request->all());
        return redirect()->route('siswa.index')->with('success', 'Data berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $data = siswa::find($id);
        $data->delete();
        return redirect()->route('siswa.index')
            ->with('success', 'Data berhasil dihapus');
    }
}
