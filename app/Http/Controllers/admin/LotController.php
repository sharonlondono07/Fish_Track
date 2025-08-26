<?php
namespace App\Http\Controllers\Admin;


use App\Http\Controllers\Controller;
use App\Models\Lot;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;


class LotController extends Controller{
    
    public function dashboard()
    {
        $lotesRecientes = Lot::latest()->take(5)->get();
        $resumen = [
            'lotes' => Lot::count(),
            'prom_rendimiento' => round(Lot::get()->avg(fn($l)=>$l->rendimiento) ?? 0, 2),
            'peso_bruto' => Lot::sum('peso_bruto_kg'),
            'peso_neto' => Lot::all()->sum->peso_neto_total,
            'usuarios_activos' => User::where('role', 'aprendiz')->where('is_active', true)->count(),
        ];
        
        return view('admin.dashboard', compact('lotesRecientes','resumen'));
    }
    
    public function index()
    {
        $lotes = Lot::latest()->paginate(12);
        return view('admin.lots.index', compact('lotes'));
    }
    
    public function create()
    {
        return view('admin.lots.create');
    }
    
    public function store(Request $request)
    {
        $data = $request->validate([
            'captura_fecha_hora' => ['required','date'],
             'estanque' => ['nullable','string','max:100'],
             'metodo' => ['required','string','max:50'],
             'cantidad_peces' => ['required','integer','min:1'],
             'peso_bruto_kg' => ['required','numeric','min:0.001'],
             'notas' => ['nullable','string']
        ]);
            
            $data['codigo'] = 'LOT-' . now()->format('ymd') . '-' . Str::upper(Str::random(4));
            $lot = Lot::create($data);
            return redirect()->route('admin.lotes.show', $lot)->with('ok','Lote creado.');
    }
    
    public function show(Lot $lote)
    {
        $lote->load(['steps','classifications','boxes']);
        return view('admin.lots.show', compact('lote'));
    }
}