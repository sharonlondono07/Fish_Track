<?php

namespace App\Http\Controllers;

use App\Models\ProcessingStep;
use Illuminate\Http\Request;
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Lot;


class ProcessingStepController extends Controller
{
    protected function storeStep(Request $request, Lot $lot, string $tipo)
    {        
        $data = $request->validate(['responsable' => ['nullable','string','max:100'],
         'completado_en' => ['required','date'],'observaciones' => ['nullable','string']
        ]);

        
        $data['tipo'] = $tipo;
        $data['lot_id'] = $lot->id;
        
        ProcessingStep::create($data);
        if ($lot->estado === 'captura') {
            $lot->update(['estado' => 'procesando']);
        }
        
        return back()->with('ok', ucfirst($tipo).' registrado.');
    }


    public function rayado(Request $request, Lot $lot)
    {
         return $this->storeStep($request, $lot, 'rayado'); 
    } 

        public function eviscerado(Request $request, Lot $lot)
        {
             return $this->storeStep($request, $lot, 'eviscerado'); 
        } 
                  
        public function lavado(Request $request, Lot $lot)  
        { 
            return $this->storeStep($request, $lot, 'lavado');
        }
        
}
