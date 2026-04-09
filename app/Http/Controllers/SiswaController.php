<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\User;
use DB;
use Hash;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class SiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Siswa::orderBy('created_at', 'DESC')->get();

        return view('siswa.index', ['data'=>$data]);
    }

    public function siswaKelas(string $id)
    {
        $data = Siswa::where('id_kelas', $id)->orderBy('created_at', 'DESC')->get();

        return response()->json($data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kelas = Kelas::all();
        return view('siswa.create', ['kelas'=>$kelas]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            DB::beginTransaction();

            $request->validate([
                'nama' => 'required',
                'email' => 'required',
                'password' => 'required|confirmed|min:8',
            ]);

            $user = User::create([
                'name'=>$request->nama,
                'email'=>$request->email,
                'password'=>Hash::make($request->password),
                'role'=>'siswa'
            ]);
            

            Siswa::create([
                'id_user' => $user->id,
                'id_kelas' => $request->id_kelas,
                'nama'=>$request->nama,
                'nis'=>$request->nis,
            ]);
    
            DB::commit();
            Alert::success('Berhasil', 'Berhasil Menambah Siswa');
            return redirect()->route('siswa.index');

        }catch(\Exception $e) {
            DB::rollBack();
            Alert::error('Gagal', 'Gagal Menambah Siswa : '. $e->getMessage());
            return redirect()->route('siswa.index');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Siswa $siswa)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $siswa = Siswa::find($id);
        $kelas = Kelas::all();
        return view('siswa.edit', ['siswa'=>$siswa, 'kelas'=>$kelas]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try {

            $siswa = Siswa::find($id);

            DB::beginTransaction();


            $siswa->update($request->all());
    
            DB::commit();
            Alert::success('Berhasil', 'Berhasil Mengubah Siswa');
            return redirect()->route('siswa.index');

        }catch(\Exception $e) {
            DB::rollBack();
            Alert::error('Gagal', 'Gagal Mengubah Siswa : '. $e->getMessage());
            return redirect()->route('siswa.index');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $siswa = Siswa::find($id);
        $user = User::find($siswa->id_user);

        $siswa->delete();
        $user->delete();

        Alert::success('Berhasil', 'Berhasil Menghapus Siswa');
        return redirect()->route('siswa.index');
    }
}
