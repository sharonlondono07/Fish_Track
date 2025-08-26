<?php
namespace App\Http\Controllers\Admin;


use App\Http\Controllers\Controller;
use App\Models\Classification;
use App\Models\Lot;
use Illuminate\Http\Request;


class ClassificationController extends Controller
{
    public function store(Request $request, Lot $lot)
    {
        
        $data = $request->validate([
            'especie' => ['required','string','max:80'],
            'categoria' => ['required','in:3/4,1/2,libra,mojarrin,llavero'],
            'cantidad' => ['required','integer','min:1'],
            'peso_kg' => ['required','numeric','min:0.001']
        ]);
        
        
        $data['lot_id'] = $lot->id;
        Classification::create($data);
        
        return back()->with('ok','Clasificación agregada.');
    }
    
    
    public function destroy(Lot $lot, Classification $classification)
    {
        
        $classification->delete();
        
        return back()->with('ok','Clasificación eliminada.');
    }
}