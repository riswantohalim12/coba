<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\NilaiMapel;
use App\Models\Siswa;
use DB;
use Gate;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class NilaiMapelController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        
        $data = NilaiMapel::orderBy('created_at', 'DESC');

        if(Gate::check('guru')) {
            $data = $data->where('id_guru', auth()->user()->guru->id);
        }elseif(Gate::check('siswa')) {
            $data = $data->where('id_siswa', auth()->user()->siswa->id);
        }

        $data = $data->get();

        return view('nilai-mapel.index', ['data'=>$data]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kelas = Kelas::all();
        $mapel = Mapel::all();

        return view('nilai-mapel.create', ['kelas'=>$kelas, 'mapel'=>$mapel]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            DB::beginTransaction();

            NilaiMapel::create($request->all());

            DB::commit();
            Alert::success('Berhasil', 'Berhasil Menambah Nilai Mapel');
            return redirect()->route('nilai-mapel.index');
        } catch (\Exception $e) {
            DB::rollBack();
            Alert::error('Gagal', 'Gagal Menambah Nilai Mapel : '. $e->getMessage());
            return redirect()->route('nilai-mapel.index');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(NilaiMapel $nilaiMapel)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $nilaiMapel = NilaiMapel::find($id);
        
        $kelas = Kelas::all();
        $mapel = Mapel::all();
        $siswa = Siswa::where('id_kelas', $nilaiMapel->siswa->id_kelas)->get();

        return view('nilai-mapel.edit', ['data'=>$nilaiMapel, 'kelas'=>$kelas, 'mapel'=>$mapel, 'siswa'=>$siswa]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $nilaiMapel = NilaiMapel::find($id);
        $nilaiMapel->update($request->all());

        Alert::success('Berhasil', 'Berhasil Mengubah Nilai Mapel');
        return redirect()->route('nilai-mapel.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $nilaiMapel = NilaiMapel::find($id);
        $nilaiMapel->delete();

        Alert::success('Berhasil', 'Berhasil Menghapus Nilai Mapel');
        return redirect()->route('nilai-mapel.index');
    }
}
