<?php

namespace App\Http\Controllers;

use App\Models\Pengumuman;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class PengumumanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Pengumuman::all();

        return view('pengumuman.index', ['data'=>$data]);
    }

    public function all()
    {
        $data = Pengumuman::orderBy('id', 'DESC')->get();

        return view('pengumuman.all', ['data'=>$data]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pengumuman.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Pengumuman::create($request->all());

        Alert::success('Berhasil', 'Berhasil Menambah Pengumuman');
        return redirect()->route('pengumuman.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Pengumuman $pengumuman)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pengumuman $pengumuman)
    {
        return view('pengumuman.edit', ['pengumuman'=>$pengumuman]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pengumuman $pengumuman)
    {
        $pengumuman->update($request->all());

        Alert::success('Berhasil', 'Berhasil Mengubah Pengumuman');
        return redirect()->route('pengumuman.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pengumuman $pengumuman)
    {
        $pengumuman->delete();

        Alert::success('Berhasil', 'Berhasil Menghapus Pengumuman');
        return redirect()->route('pengumuman.index');
    }
}
