<?php

namespace App\Http\Controllers;

use App\Models\Pacientes;
use Illuminate\Http\Request;

class PacientesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pacientes=Pacientes::latest()->paginate(10);
        return view('pacientes.index',compact('pacientes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pacientes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre'=>'required|string',
            'apellido'=>'required|string',
            'diagnostico'=>'required|string',
        ]);
        Pacientes::create($request->all());
        return redirect()->route('pacientes.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Pacientes $paciente)
    {
        return view('pacientes.show',compact('pacientes'));

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pacientes $paciente)
    {
        return view('pacientes.edit',compact('paciente'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pacientes $paciente)
    {
        $request->validate([
            'nombre'=>'required|string',
            'apellido'=>'required|string',
            'diagnostico'=>'required|string',
        ]);
        $paciente->update($request->all());
        return redirect()->route('pacientes.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pacientes $paciente)
    {
        $paciente->delete();
        return redirect()->route('pacientes.index')->with('success','paciente dormido.');
    }
}
