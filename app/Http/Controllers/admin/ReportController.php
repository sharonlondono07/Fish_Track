<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lot;
use App\Models\User;
use App\Models\Classification;
use App\Models\ProcessingStep;
use App\Models\Box;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index()
    {
        // Estadísticas generales
        $stats = [
            'total_lotes' => Lot::count(),
            'lotes_mes' => Lot::whereMonth('created_at', now()->month)->count(),
            'peso_total_bruto' => Lot::sum('peso_bruto_kg'),
            'peso_total_neto' => Box::sum('peso_neto_kg'),
            'usuarios_activos' => User::where('role', 'aprendiz')->where('is_active', true)->count(),
        ];

        // Reporte por especie
        $reportePorEspecie = Classification::select('especie', 
            DB::raw('SUM(cantidad) as total_cantidad'),
            DB::raw('SUM(peso_kg) as total_peso'),
            DB::raw('COUNT(*) as total_clasificaciones'))
            ->groupBy('especie')
            ->get();

        // Registros por fecha de post-cosecha (últimos 30 días)
        $registrosPostCosecha = Lot::select(
            DB::raw('DATE(captura_fecha_hora) as fecha'),
            DB::raw('COUNT(*) as total_lotes'),
            DB::raw('SUM(cantidad_peces) as total_peces'),
            DB::raw('SUM(peso_bruto_kg) as peso_bruto_total')
        )
        ->where('captura_fecha_hora', '>=', now()->subDays(30))
        ->groupBy(DB::raw('DATE(captura_fecha_hora)'))
        ->orderBy('fecha', 'desc')
        ->get();

        // Pesos netos totales por lote
        $pesosNetosPorLote = Lot::with(['boxes'])
            ->select('lots.*', DB::raw('(SELECT SUM(peso_neto_kg) FROM boxes WHERE lot_id = lots.id) as peso_neto_total'))
            ->whereHas('boxes')
            ->orderBy('captura_fecha_hora', 'desc')
            ->limit(10)
            ->get();

        // Cantidad de peces por unidad de geomembrana (estanque)
        $pecesPorGeomembrana = Lot::select('estanque',
            DB::raw('COUNT(*) as total_lotes'),
            DB::raw('SUM(cantidad_peces) as total_peces'),
            DB::raw('AVG(cantidad_peces) as promedio_peces_por_lote'),
            DB::raw('SUM(peso_bruto_kg) as peso_total'))
            ->whereNotNull('estanque')
            ->groupBy('estanque')
            ->orderBy('total_peces', 'desc')
            ->get();

        // Observaciones registradas por aprendices
        $observacionesAprendices = ProcessingStep::with(['lot'])
            ->whereNotNull('observaciones')
            ->where('observaciones', '!=', '')
            ->orderBy('completado_en', 'desc')
            ->limit(20)
            ->get();

        return view('admin.reports.index', compact(
            'stats',
            'reportePorEspecie',
            'registrosPostCosecha',
            'pesosNetosPorLote',
            'pecesPorGeomembrana',
            'observacionesAprendices'
        ));
    }

    public function generateReport(Request $request)
    {
        $request->validate([
            'tipo' => 'required|in:especies,post_cosecha,pesos_netos,geomembrana,observaciones',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after:fecha_inicio',
            'formato' => 'required|in:excel,pdf',
        ]);

        $fechaInicio = Carbon::parse($request->fecha_inicio);
        $fechaFin = Carbon::parse($request->fecha_fin);

        $data = [];
        
        switch ($request->tipo) {
            case 'especies':
                $data = Classification::select('especie', 
                    DB::raw('SUM(cantidad) as total_cantidad'),
                    DB::raw('SUM(peso_kg) as total_peso'))
                    ->whereBetween('created_at', [$fechaInicio, $fechaFin])
                    ->groupBy('especie')
                    ->get();
                break;
                
            case 'post_cosecha':
                $data = Lot::select(
                    DB::raw('DATE(captura_fecha_hora) as fecha'),
                    DB::raw('COUNT(*) as total_lotes'),
                    DB::raw('SUM(cantidad_peces) as total_peces'),
                    DB::raw('SUM(peso_bruto_kg) as peso_bruto_total')
                )
                ->whereBetween('captura_fecha_hora', [$fechaInicio, $fechaFin])
                ->groupBy(DB::raw('DATE(captura_fecha_hora)'))
                ->orderBy('fecha', 'desc')
                ->get();
                break;
                
            case 'pesos_netos':
                $data = Lot::with(['boxes'])
                    ->select('lots.*', DB::raw('(SELECT SUM(peso_neto_kg) FROM boxes WHERE lot_id = lots.id) as peso_neto_total'))
                    ->whereBetween('captura_fecha_hora', [$fechaInicio, $fechaFin])
                    ->whereHas('boxes')
                    ->orderBy('captura_fecha_hora', 'desc')
                    ->get();
                break;
                
            case 'geomembrana':
                $data = Lot::select('estanque',
                    DB::raw('COUNT(*) as total_lotes'),
                    DB::raw('SUM(cantidad_peces) as total_peces'),
                    DB::raw('AVG(cantidad_peces) as promedio_peces_por_lote'),
                    DB::raw('SUM(peso_bruto_kg) as peso_total'))
                    ->whereBetween('captura_fecha_hora', [$fechaInicio, $fechaFin])
                    ->whereNotNull('estanque')
                    ->groupBy('estanque')
                    ->orderBy('total_peces', 'desc')
                    ->get();
                break;
                
            case 'observaciones':
                $data = ProcessingStep::with(['lot'])
                    ->whereBetween('completado_en', [$fechaInicio, $fechaFin])
                    ->whereNotNull('observaciones')
                    ->where('observaciones', '!=', '')
                    ->orderBy('completado_en', 'desc')
                    ->get();
                break;
        }

        return response()->json([
            'message' => 'Reporte generado exitosamente',
            'tipo' => $request->tipo,
            'formato' => $request->formato,
            'data' => $data,
            'fecha_inicio' => $fechaInicio->format('Y-m-d'),
            'fecha_fin' => $fechaFin->format('Y-m-d'),
        ]);
    }

    public function traceability()
    {
        $lotes = Lot::with(['steps', 'classifications', 'boxes'])
            ->latest()
            ->paginate(20);

        return view('admin.reports.traceability', compact('lotes'));
    }

    // Nuevos métodos para reportes específicos
    public function reporteEspecies()
    {
        $especies = Classification::select('especie', 
            DB::raw('SUM(cantidad) as total_cantidad'),
            DB::raw('SUM(peso_kg) as total_peso'),
            DB::raw('COUNT(*) as total_clasificaciones'),
            DB::raw('AVG(peso_kg) as peso_promedio'))
            ->groupBy('especie')
            ->orderBy('total_peso', 'desc')
            ->get();

        return view('admin.reports.especies', compact('especies'));
    }

    public function reportePostCosecha()
    {
        $registros = Lot::select(
            DB::raw('DATE(captura_fecha_hora) as fecha'),
            DB::raw('COUNT(*) as total_lotes'),
            DB::raw('SUM(cantidad_peces) as total_peces'),
            DB::raw('SUM(peso_bruto_kg) as peso_bruto_total'),
            DB::raw('AVG(cantidad_peces) as promedio_peces_por_lote'))
        ->where('captura_fecha_hora', '>=', now()->subDays(90))
        ->groupBy(DB::raw('DATE(captura_fecha_hora)'))
        ->orderBy('fecha', 'desc')
        ->get();

        return view('admin.reports.post_cosecha', compact('registros'));
    }

    public function reportePesosNetos()
    {
        $pesosNetos = Lot::with(['boxes'])
            ->select('lots.*', DB::raw('(SELECT SUM(peso_neto_kg) FROM boxes WHERE lot_id = lots.id) as peso_neto_total'))
            ->whereHas('boxes')
            ->orderBy('captura_fecha_hora', 'desc')
            ->paginate(15);

        return view('admin.reports.pesos_netos', compact('pesosNetos'));
    }

    public function reporteGeomembrana()
    {
        $geomembranas = Lot::select('estanque',
            DB::raw('COUNT(*) as total_lotes'),
            DB::raw('SUM(cantidad_peces) as total_peces'),
            DB::raw('AVG(cantidad_peces) as promedio_peces_por_lote'),
            DB::raw('SUM(peso_bruto_kg) as peso_total'),
            DB::raw('AVG(peso_bruto_kg) as peso_promedio_por_lote'))
            ->whereNotNull('estanque')
            ->groupBy('estanque')
            ->orderBy('total_peces', 'desc')
            ->get();

        return view('admin.reports.geomembrana', compact('geomembranas'));
    }

    public function reporteObservaciones()
    {
        $observaciones = ProcessingStep::with(['lot'])
            ->whereNotNull('observaciones')
            ->where('observaciones', '!=', '')
            ->orderBy('completado_en', 'desc')
            ->paginate(20);

        return view('admin.reports.observaciones', compact('observaciones'));
    }
}
