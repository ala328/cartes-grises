<?php

namespace App\Http\Controllers;

use App\Models\Owner;
use Illuminate\Http\Request;

class OwnerController extends Controller
{
    
    public function index()
    {
        return Owner::all();
    }

 
    public function store(Request $r)
    {
        return Owner::create($r->all());
    }

 
    public function show($id)
    {
        return Owner::findOrFail($id);
    }

    
    public function update(Request $r, $id)
    {
        $o = Owner::findOrFail($id);
        $o->update($r->all());
        return $o;
    }

   
    public function destroy($id)
    {
        Owner::destroy($id);
        return response()->json(['deleted' => true]);
    }
}
