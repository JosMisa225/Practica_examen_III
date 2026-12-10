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
}
