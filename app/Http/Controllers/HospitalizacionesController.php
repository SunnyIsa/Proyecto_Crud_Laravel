<?php

namespace App\Http\Controllers;

use App\Models\Hospitalizaciones;
use Illuminate\Http\Request;
use App\Models\Pacientes;
use App\Models\Salas;

class HospitalizacionesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $hospitalizaciones = Hospitalizaciones::with(['paciente','sala'])
        ->latest()
        ->paginate(10);
        return view('hospitalizaciones.index',compact('hospitalizaciones'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $pacientes = Pacientes::all();
        $salas = Salas::all();

        return view('hospitalizaciones.create', compact('pacientes', 'salas'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'paciente_id' => 'required|exists:pacientes,id',
            'fecha_ingreso'=>'required|date',
            'fecha_alta' => 'nullable|date',
            'sala_id' => 'required|exists:salas,id',
        ]);
        Hospitalizaciones::create($request->all());
        return redirect()->route('hospitalizaciones.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Hospitalizaciones $hospitalizaciones)
    {
        return view('hospitalizaciones.show',compact('hospitalizaciones'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Hospitalizaciones $hospitalizacion)
    {
        $pacientes = Pacientes::all();
        $salas = Salas::all();

        return view('hospitalizaciones.edit', compact('hospitalizacion', 'pacientes', 'salas'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Hospitalizaciones $hospitalizacion)
    {
        $request->validate([
            'paciente_id' => 'required|exists:pacientes,id',
            'fecha_ingreso'=>'required|date',
            'fecha_alta' => 'nullable|date',
            'sala_id' => 'required|exists:salas,id',
        ]);
        $hospitalizacion->update($request->all());
        return redirect()->route('hospitalizaciones.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Hospitalizaciones $hospitalizacion)
    {
        $hospitalizacion->delete();
        return redirect()->route('hospitalizaciones.index')->with('success','hospitalizacion dormido.');
    }
}
