<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SystemController extends Controller
{
    public function index()
    {
        // Configuraciones del sistema
        $config = [
            'especies' => config('fish.species', []),
            'categorias_talla' => config('fish.size_categories', []),
            'categorias_peso' => config('fish.weight_categories', []),
            'formatos_reporte' => config('fish.report_formats', []),
        ];

        return view('admin.system.index', compact('config'));
    }

    public function updateSpecies(Request $request)
    {
        $request->validate([
            'especies' => 'required|array',
            'especies.*' => 'required|string|max:100',
        ]);

        // Aquí guardarías en la base de datos o archivo de configuración
        $species = array_filter($request->especies);
        
        // Por ahora, guardamos en session para demostración
        session(['fish_species' => $species]);

        return back()->with('ok', 'Especies actualizadas exitosamente.');
    }

    public function updateCategories(Request $request)
    {
        $request->validate([
            'categorias_talla' => 'required|array',
            'categorias_talla.*.nombre' => 'required|string|max:50',
            'categorias_talla.*.min' => 'required|numeric|min:0',
            'categorias_talla.*.max' => 'required|numeric|min:0',
            'categorias_peso' => 'required|array',
            'categorias_peso.*.nombre' => 'required|string|max:50',
            'categorias_peso.*.min' => 'required|numeric|min:0',
            'categorias_peso.*.max' => 'required|numeric|min:0',
        ]);

        // Guardar categorías
        session([
            'fish_size_categories' => $request->categorias_talla,
            'fish_weight_categories' => $request->categorias_peso,
        ]);

        return back()->with('ok', 'Categorías actualizadas exitosamente.');
    }

    public function updateReportFormats(Request $request)
    {
        $request->validate([
            'formatos' => 'required|array',
            'formatos.*.nombre' => 'required|string|max:100',
            'formatos.*.descripcion' => 'nullable|string|max:255',
            'formatos.*.activo' => 'boolean',
        ]);

        session(['fish_report_formats' => $request->formatos]);

        return back()->with('ok', 'Formatos de reporte actualizados exitosamente.');
    }
}
