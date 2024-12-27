<?php

namespace App\Http\Controllers;

use App\Models\Galeri;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class GaleriController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Galeri::all();

        return view('galeri.index', ['data'=>$data]);
    }

    public function all()
    {
        $data = Galeri::orderBy('id', 'DESC')->get();

        return view('galeri.all', ['data'=>$data]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('galeri.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if ($request->file('gambar')) {

            $file = $request->file('gambar');
            $filename = date('YmdHi') . $file->getClientOriginalName();
            $file->move(public_path('/images/galeri/'), $filename);

            Galeri::create([
                'judul'=>$request->judul,
                'tanggal'=>$request->tanggal,
                'gambar'=>$filename,
                'id_user'=>$request->id_user
            ]);
        }

        Alert::success('Berhasil', 'Berhasil Menambah Galeri');
        return redirect()->route('galeri.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Galeri $galeri)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Galeri $galeri)
    {
        return view('galeri.edit', ['galeri'=>$galeri]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Galeri $galeri)
    {
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = date('YmdHi') . $file->getClientOriginalName();
            $file->move(public_path('/images/galeri/'), $filename);
            $galeri->gambar = $filename;
        }
        
        $galeri->judul = $request->judul;
        $galeri->tanggal = $request->tanggal;
        $galeri->save();

        Alert::success('Berhasil', 'Berhasil Mengubah Galeri!');
        return redirect()->route('galeri.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Galeri $galeri)
    {
        $galeri->delete();

        Alert::success('Berhasil', 'Berhasil Menghapus Galeri');
        return redirect()->route('galeri.index');
    }
}
