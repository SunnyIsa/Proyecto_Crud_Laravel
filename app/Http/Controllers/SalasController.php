<?php

namespace App\Http\Controllers;

use App\Models\Salas;
use Illuminate\Http\Request;

class SalasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $salas=Salas::latest()->paginate(10);
        return view('salas.index',compact('salas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('salas.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre'=>'required|string',
            'capacidad'=>'required|integer',
        ]);
        Salas::create($request->all());
        return redirect()->route('salas.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Salas $salas)
    {
        return view('salas.show',compact('salas'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Salas $sala)
    {
        return view('salas.edit',compact('sala'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Salas $sala)
    {
        $request->validate([
            'nombre'=>'required|string',
            'capacidad'=>'required|integer',
        ]);
        $sala->update($request->all());
        return redirect()->route('salas.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Salas $sala)
    {
        $sala->delete();
        return redirect()->route('salas.index')->with('success','sala dormido.');
    }
}
