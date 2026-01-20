<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use Illuminate\Http\Request;

class AgendaController extends Controller
{
    public function index()
{
    $agendas = Agenda::paginate(5);
    $totalAgendas = Agenda::count();
    $todayAgendas = Agenda::where('tanggal', '>=', date('Y-m-d'))->count();
    $monthAgendas = Agenda::where('tanggal', '>=', date('Y-m-01'))->where('tanggal', '<=', date('Y-m-t'))->count();
    return view('agenda.index', compact('agendas', 'totalAgendas', 'todayAgendas', 'monthAgendas'));
}


    public function create()
    {
        return view('agenda.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'lokasi' => 'required',
            'tanggal' => 'required',
            'waktu' => 'required',
            'waktu_selesai' => 'required',
        ]);

        Agenda::create($request->all());

        return redirect()->route('agenda.index')->with('success','Agenda berhasil ditambahkan');
    }

    public function edit(Agenda $agenda)
    {
        return view('agenda.edit', compact('agenda'));
    }

    public function update(Request $request, Agenda $agenda)
    {
        $request->validate([
            'name' => 'required',
            'lokasi' => 'required',
            'tanggal' => 'required',
            'waktu' => 'required',
            'waktu_selesai' => 'required',
        ]);

        $agenda->update($request->all());
        return redirect()->route('agenda.index')->with('success','Agenda berhasil diperbarui');
    }

    public function destroy(Agenda $agenda)
    {
        $agenda->delete();
        return redirect()->route('agenda.index')->with('success','Agenda berhasil dihapus');
    }
}

