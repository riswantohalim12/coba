<?php

namespace App\Http\Controllers;

use App\Models\Mapel;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class MapelController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         
        $data = Mapel::orderBy('created_at', 'DESC')->get();

        return view('mapel.index', ['data'=>$data]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('mapel.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Mapel::create($request->all());

        Alert::success('Berhasil', 'Berhasil Menambah Mapel');
        return redirect()->route('mapel.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Mapel $mapel)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $mapel = Mapel::find($id);
        return view('mapel.edit', ['mapel'=>$mapel]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $mapel = Mapel::find($id);
        $mapel->update($request->all());

        Alert::success('Berhasil', 'Berhasil Mengubah Mapel');
        return redirect()->route('mapel.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $mapel = Mapel::find($id);
        $mapel->delete();

        Alert::success('Berhasil', 'Berhasil Menghapus Mapel');
        return redirect()->route('mapel.index');
    }
}
