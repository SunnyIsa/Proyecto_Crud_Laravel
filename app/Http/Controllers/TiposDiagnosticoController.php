<?php

namespace App\Http\Controllers;

use App\Models\TiposDiagnostico;
use Illuminate\Http\Request;

class TiposDiagnosticoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tiposdiagnostico=TiposDiagnostico::latest()->paginate(10);
        return view('tiposdiagnostico.index',compact('tiposdiagnostico'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('tiposdiagnostico.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre'=>'required|string',
        ]);
        TiposDiagnostico::create($request->all());
        return redirect()->route('tiposdiagnostico.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(TiposDiagnostico $tiposdiagnostico)
    {
        return view('tiposdiagnostico.show',compact('tiposdiagnostico'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(TiposDiagnostico $tipodiagnostico)
    {
        return view('tiposdiagnostico.edit',compact('tipodiagnostico'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, TiposDiagnostico $tipodiagnostico)
    {
        $request->validate([
            'nombre'=>'required|string',
        ]);
        $tipodiagnostico->update($request->all());
        return redirect()->route('tiposdiagnostico.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(TiposDiagnostico $tipodiagnostico)
    {
        $tipodiagnostico->delete();
        return redirect()->route('tiposdiagnostico.index')->with('success','tiposdiagnostico dormido.');
    }
}
