<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class AgendaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Agenda::all();

        return view('agenda.index', ['data'=>$data]);
    }

    public function all()
    {
        $data = Agenda::orderBy('id', 'DESC')->get();

        return view('agenda.all', ['data'=>$data]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('agenda.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Agenda::create($request->all());

        Alert::success('Berhasil', 'Berhasil Menambah Agenda');
        return redirect()->route('agenda.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Agenda $agenda)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Agenda $agenda)
    {
        return view('agenda.edit', ['agenda'=>$agenda]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Agenda $agenda)
    {
        $agenda->update($request->all());

        Alert::success('Berhasil', 'Berhasil Mengubah Agenda');
        return redirect()->route('agenda.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Agenda $agenda)
    {
        $agenda->delete();

        Alert::success('Berhasil', 'Berhasil Menghapus Agenda');
        return redirect()->route('agenda.index');
    }
}
