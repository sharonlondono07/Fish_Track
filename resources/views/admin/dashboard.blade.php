@extends('layouts.master')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1">Panel de Administrador</h2>
        <p class="text-muted mb-0">Gestión integral del sistema de pesca</p>
    </div>
    <div class="text-end">
        <small class="text-muted">Administrador</small>
        <div class="fw-bold text-primary">{{ auth()->user()->name }}</div>
    </div>
</div>

<!-- Stats Cards -->
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card h-100 border-0 shadow-sm">
            <div class="card-body text-center p-4">
                <div class="mb-3">
                    <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                        <span class="fs-3">🎣</span>
                    </div>
                </div>
                <div class="text-muted fw-semibold mb-1">Total Lotes</div>
                <div class="h2 fw-bold text-primary mb-0">{{ $resumen['lotes'] }}</div>
                <small class="text-muted">Registrados en el sistema</small>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card h-100 border-0 shadow-sm">
            <div class="card-body text-center p-4">
                <div class="mb-3">
                    <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                        <span class="fs-3">👥</span>
                    </div>
                </div>
                <div class="text-muted fw-semibold mb-1">Aprendices Registrados</div>
                <div class="h2 fw-bold text-success mb-0">{{ $resumen['usuarios_activos'] ?? 0 }}</div>
                <small class="text-muted">Usuarios activos</small>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card h-100 border-0 shadow-sm">
            <div class="card-body text-center p-4">
                <div class="mb-3">
                    <div class="bg-warning bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                        <span class="fs-3">⚖️</span>
                    </div>
                </div>
                <div class="text-muted fw-semibold mb-1">Peso Bruto Total</div>
                <div class="h2 fw-bold text-warning mb-0">{{ number_format($resumen['peso_bruto'],1) }}</div>
                <small class="text-muted">Kilogramos</small>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card h-100 border-0 shadow-sm">
            <div class="card-body text-center p-4">
                <div class="mb-3">
                    <div class="bg-info bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                        <span class="fs-3">📊</span>
                    </div>
                </div>
                <div class="text-muted fw-semibold mb-1">Rendimiento</div>
                <div class="h2 fw-bold text-info mb-0">{{ $resumen['prom_rendimiento'] }}%</div>
                <small class="text-muted">Promedio general</small>
            </div>
        </div>
    </div>
</div>

<!-- Admin Functions Grid -->
<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-transparent border-bottom border-secondary">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-1">⚙️ Configuración del Sistema</h5>
                        <small class="text-muted">Parámetros y configuraciones</small>
                    </div>
                    <a href="{{ route('admin.system.index') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-cog me-1"></i>Configurar
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.system.index') }}" class="btn btn-outline-primary">
                        <i class="fas fa-fish me-2"></i>Gestionar Especies
                    </a>
                    <a href="{{ route('admin.system.index') }}" class="btn btn-outline-success">
                        <i class="fas fa-ruler me-2"></i>Categorías de Talla/Peso
                    </a>
                    <a href="{{ route('admin.system.index') }}" class="btn btn-outline-warning">
                        <i class="fas fa-file-alt me-2"></i>Formatos de Reporte
                    </a>
                    <a href="#" class="btn btn-outline-info">
                        <i class="fas fa-database me-2"></i>Parámetros del Sistema
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-transparent border-bottom border-secondary">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-1">📊 Reportes y Exportación</h5>
                        <small class="text-muted">Genera reportes globales</small>
                    </div>
                    <a href="{{ route('admin.reports.index') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-chart-bar me-1"></i>Reportes
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.reports.index') }}" class="btn btn-outline-primary">
                        <i class="fas fa-file-excel me-2"></i>Reportes Excel
                    </a>
                    <a href="{{ route('admin.reports.index') }}" class="btn btn-outline-success">
                        <i class="fas fa-file-pdf me-2"></i>Reportes PDF
                    </a>
                    <a href="{{ route('admin.reports.traceability') }}" class="btn btn-outline-warning">
                        <i class="fas fa-search me-2"></i>Supervisar Trazabilidad
                    </a>
                    <a href="#" class="btn btn-outline-info">
                        <i class="fas fa-history me-2"></i>Historial de Lotes
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Lots -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-transparent border-bottom border-secondary">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-1">📋 Lotes Recientes</h5>
                <small class="text-muted">Últimos lotes registrados en el sistema</small>
            </div>
            <a href="{{ route('admin.lotes.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Nuevo Lote
            </a>
        </div>
    </div>
    
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th class="px-4 py-3">Código</th>
                        <th class="px-4 py-3">Fecha Captura</th>
                        <th class="px-4 py-3">Estanque</th>
                        <th class="px-4 py-3">Peso Bruto</th>
                        <th class="px-4 py-3">Estado</th>
                        <th class="px-4 py-3 text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($lotesRecientes as $lote)
                    <tr class="align-middle">
                        <td class="px-4 py-3">
                            <div class="fw-bold text-primary">{{ $lote->codigo }}</div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="fw-semibold">{{ $lote->captura_fecha_hora->format('d/m/Y') }}</div>
                            <small class="text-muted">{{ $lote->captura_fecha_hora->format('H:i') }}</small>
                        </td>
                        <td class="px-4 py-3">
                            <span class="badge bg-secondary bg-opacity-25 text-secondary">{{ $lote->estanque ?? 'N/A' }}</span>
                        </td>
                        <td class="px-4 py-3">
                            <div class="fw-semibold">{{ number_format($lote->peso_bruto_kg,1) }} kg</div>
                        </td>
                        <td class="px-4 py-3">
                            @php
                                $estadoColors = [
                                    'capturado' => 'primary',
                                    'procesando' => 'warning',
                                    'completado' => 'success',
                                    'cancelado' => 'danger'
                                ];
                                $color = $estadoColors[strtolower($lote->estado)] ?? 'secondary';
                            @endphp
                            <span class="badge bg-{{ $color }} bg-opacity-25 text-{{ $color }} border border-{{ $color }}">
                                {{ ucfirst($lote->estado) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <a href="{{ route('admin.lotes.show', $lote) }}" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-eye me-1"></i>Ver
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <div class="text-muted">
                                <div class="fs-1 mb-3">📋</div>
                                <h5>No hay lotes registrados</h5>
                                <p class="mb-3">Comienza creando tu primer lote de pesca</p>
                                <a href="{{ route('admin.lotes.create') }}" class="btn btn-primary">
                                    <i class="fas fa-plus me-2"></i>Crear Primer Lote
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- System Summary -->
<div class="row g-4 mt-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-transparent border-bottom border-secondary">
                <h6 class="mb-0">📈 Resumen del Sistema</h6>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-6">
                        <div class="text-center p-3 bg-light rounded">
                            <div class="h4 fw-bold text-primary mb-1">{{ $resumen['lotes'] }}</div>
                            <small class="text-muted">Lotes Totales</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="text-center p-3 bg-light rounded">
                            <div class="h4 fw-bold text-success mb-1">{{ $resumen['prom_rendimiento'] }}%</div>
                            <small class="text-muted">Rendimiento</small>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-primary" style="width: {{ min($resumen['prom_rendimiento'], 100) }}%"></div>
                        </div>
                        <small class="text-muted">Progreso general del sistema</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-transparent border-bottom border-secondary">
                <h6 class="mb-0">🔍 Supervisión y Trazabilidad</h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.reports.traceability') }}" class="btn btn-outline-primary">
                        <i class="fas fa-search me-2"></i>Supervisar Trazabilidad
                    </a>
                    <a href="{{ route('admin.reports.index') }}" class="btn btn-outline-success">
                        <i class="fas fa-chart-line me-2"></i>Generar Reportes
                    </a>
                    <a href="{{ route('admin.lotes.index') }}" class="btn btn-outline-warning">
                        <i class="fas fa-list me-2"></i>Ver Todos los Lotes
                    </a>
                    <a href="{{ route('admin.system.index') }}" class="btn btn-outline-info">
                        <i class="fas fa-cog me-2"></i>Configurar Sistema
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection