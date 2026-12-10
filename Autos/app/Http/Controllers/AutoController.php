<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Auto; 
use Illuminate\Validation\Rule; 


class AutoController extends Controller
{
    public function index() {
        $autos = Auto::orderBy('id') -> get(); 
        return response() ->json($autos, 200);
    }

    public function show(int $id) {
        $auto = Auto::findOrFail($id);
        return response() ->json($auto, 200);
    }

    public function store(Request $request) {
        $datos = $request->validate([
            'placa' => ['required', 'regex:/^[0-9]{6}$/', 'unique:autos,placa'], 
            'marca' => ['required', 'string', 'max:100'], 
            'fecha' => ['required', 'date', 'before_or_equal:today'],
        ]);

        $auto = new Auto(); 
        $auto->placa = $datos['placa']; 
        $auto->marca = $datos['marca']; 
        $auto->fecha = $datos['fecha']; 
        $auto->save(); 

        return response() ->json($auto, 201);
    }

    public function update(Request $request, int $id){
        $auto = Auto::findOrFail($id); 
        $datos = $request->validate([
            'placa' => ['required', 'regex:/^[0-9]{6}$/', Rule::unique('autos', 'placa') -> ignore($auto)], 
            'marca' => ['required', 'string', 'max:100'],
            'fecha' => ['required', 'date', 'before_or_equal:today'],
        ]);

        $auto->placa = $datos['placa']; 
        $auto->marca = $datos['marca'];
        $auto->fecha = $datos['fecha']; 
        $auto->save(); 

        return response()->json($auto, 200);

    }

    public function destroy(int $id) {
        $auto = Auto::findOrFail($id);
        $auto->delete(); 

        return response()->noContent();
    }
}
