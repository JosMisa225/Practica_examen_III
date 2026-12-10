<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Estudiante;
use Illuminate\Validation\Rule; 

class EstudianteController extends Controller
{
    public function index() {
        $estudiantes = Estudiante::orderBy('id') ->get();
        return response() ->json($estudiantes, 200);
    }

    public function show(int $id) {
        $estudiante = Estudiante::findOrFail($id);
        return response()->json($estudiante, 200);
    }

    public function store(Request $request) {
        $datos = $request->validate([
            'cuenta' => ['required', 'regex:/^[0-9]{11}$/', 'unique:estudiantes,cuenta'],
            'nombre' => ['required', 'string', 'max:100'],
            'carrera' => ['required', 'string', 'max:100'],
        ]);

        $estudiante = new Estudiante();
        $estudiante->cuenta = $datos['cuenta']; 
        $estudiante->nombre= $datos['nombre'];
        $estudiante->carrera= $datos['carrera'];
        $estudiante->save();

        return response() ->json($estudiante, 201);
    }

    public function update(Request $request, int $id){
        $estudiante = Estudiante::findOrFail($id); 
        $datos = $request->validate([
            'cuenta' => ['required', 'regex:/^[0-9]{11}$/', Rule::unique('estudiantes', 'cuenta')->ignore($estudiante)], 
            'nombre' => ['required', 'string', 'max:100'],
            'carrera' => ['required', 'string', 'max:100'],

        ]);

        $estudiante->carrera = $datos['carrera']; 
        $estudiante->nombre = $datos['nombre']; 
        $estudiante->carrera = $datos['carrera']; 
        $estudiante->save(); 

        return response()->json($estudiante, 200);
    }

    public function destroy(int $id){
        $estudiante = Estudiante::findOrFail($id);
        $estudiante->delete();

        return response()->noContent();
    }
}
