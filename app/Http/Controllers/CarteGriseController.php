<?php

namespace App\Http\Controllers;

use App\Models\CarteGrise;
use Illuminate\Http\Request;

class CarteGriseController extends Controller
{
   
    public function index()
    {
        return CarteGrise::with(['owner','vehicle'])->get();
    }

   
    public function store(Request $r)
    {
        return CarteGrise::create($r->all());
    }


    public function update(Request $r, $id)
    {
        $c = CarteGrise::findOrFail($id);
        $c->update($r->all());
        return $c;
    }

  
    public function destroy($id)
    {
        CarteGrise::destroy($id);
        return response()->json(['deleted' => true]);
    }
}
