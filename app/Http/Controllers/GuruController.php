<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class GuruController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Guru::all();

        return view('guru.index', ['data'=>$data]);
    }

    public function all()
    {
        $data = Guru::orderBy('id', 'DESC')->get();

        return view('guru.all', ['data'=>$data]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('guru.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if ($request->file('foto')) {

            $file = $request->file('foto');
            $filename = date('YmdHi') . $file->getClientOriginalName();
            $file->move(public_path('/images/guru/'), $filename);

            Guru::create([
                'nama'=>$request->nama,
                'nip'=>$request->nip,
                'foto'=>$filename,
                'tempat_lahir'=>$request->tempat_lahir,
                'tanggal_lahir'=>$request->tanggal_lahir,
                'mata_pelajaran'=>$request->mata_pelajaran,
                'jenis_kelamin'=>$request->jenis_kelamin
            ]);
        }

        Alert::success('Berhasil', 'Berhasil Menambah Guru');
        return redirect()->route('guru.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Guru $guru)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Guru $guru)
    {
        return view('guru.edit', ['guru'=>$guru]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Guru $guru)
    {
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = date('YmdHi') . $file->getClientOriginalName();
            $file->move(public_path('/images/guru/'), $filename);
            $guru->foto= $filename;
        }
        
        $guru->nama = $request->nama;
        $guru->nip = $request->nip;
        $guru->tanggal_lahir = $request->tanggal_lahir;
        $guru->tempat_lahir = $request->tempat_lahir;
        $guru->mata_pelajaran = $request->mata_pelajaran;
        $guru->jenis_kelamin = $request->jenis_kelamin;
        $guru->save();

        Alert::success('Berhasil', 'Berhasil Mengubah Guru!');
        return redirect()->route('guru.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Guru $guru)
    {
        $guru->delete();

        Alert::success('Berhasil', 'Berhasil Menghapus Guru');
        return redirect()->route('guru.index');
    }
}
