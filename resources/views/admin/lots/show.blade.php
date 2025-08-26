@extends('layouts.admin')
@section('content')


<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Lote {{ $lote->codigo }}</h2>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.reportes.lote', $lote) }}" class="btn btn-outline-light">Ver reporte</a>
        @if($lote->estado !== 'finalizado')        
        <form method="POST" action="{{ route('admin.lotes.finalizar', $lote) }}">@csrf
            <button class="btn btn-success">Finalizar lote</button>
        </form>
        @endif
    </div>
</div>

<div class="row g-3">
    <div class="col-md-4">
        <div class="card p-3 h-100">
            <h5>Resumen</h5>
            <ul class="mb-2 small">
                <li><strong>Captura:</strong> {{ $lote->captura_fecha_hora->format('Y-m-d H:i') }}</li>
                <li><strong>Estanque:</strong> {{ $lote->estanque }}</li>
                <li><strong>Método:</strong> {{ $lote->metodo }}</li>
                <li><strong>Cant. peces:</strong> {{ $lote->cantidad_peces }}</li>
                <li><strong>Peso bruto:</strong> {{ number_format($lote->peso_bruto_kg,2) }} kg</li>
                <li><strong>Peso neto:</strong> {{ number_format($lote->peso_neto_total,2) }} kg</li>
                <li><strong>Rendimiento:</strong> {{ number_format($lote->rendimiento,2) }}%</li>
                <li><strong>Estado:</strong> <span class="badge bg-secondary">{{ $lote->estado }}</span></li>
            </ul>
            
            <h6 class="mt-3">Etapas registradas</h6>
            <ul class="small mb-0">
                @forelse($lote->steps as $s)
                <li>{{ ucfirst($s->tipo) }} — {{ optional($s->completado_en)->format('Y-m-d H:i') }} ({{ $s->responsable }})</li>
                @empty
                <li>Sin etapas</li>
                @endforelse
            </ul>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card p-3 mb-3">
            <h5>Procesamiento</h5>
            <div class="row g-2">
                @foreach(['rayado'=>'Rayado','eviscerado'=>'Eviscerado','lavado'=>'Lavado'] as $key=>$label)
                <div class="col-md-4">
                    <form method="POST" action="{{ route('admin.lotes.'.$key, $lote) }}" class="border rounded p-2">
                        @csrf
                        <div class="mb-2"><strong>{{ $label }}</strong></div>
                        <div class="mb-2">
                            <label class="form-label">Responsable</label>
                            <input name="responsable" class="form-control" placeholder="Nombre">
                        </div>
                        
                        <div class="mb-2">
                            <label class="form-label">Fecha y hora</label>
                            <input type="datetime-local" name="completado_en" class="form-control" required>
                        </div>
                        
                        <div class="mb-2">
                            <label class="form-label">Observaciones</label>
                            <textarea name="observaciones" class="form-control" rows="2"></textarea>
                        </div>
                        
                        <button class="btn btn-sm btn-primary w-100">Guardar</button>
                    </form>
                </div>
                @endforeach
            </div>
        </div>
        
        <div class="card p-3 mb-3">
            
            <h5>Clasificación</h5>
            <form method="POST" action="{{ route('admin.lotes.clasificacion.store', $lote) }}" class="row g-2 align-items-end">
                @csrf
                
                <div class="col-md-3">
                    <label class="form-label">Especie</label>
                    <input name="especie" class="form-control" placeholder="Mojarra" required>
                </div>
                
                <div class="col-md-2">
                    <label class="form-label">Categoría</label>
                    <select name="categoria" class="form-select" required>
                        <option value="3/4">3/4</option>
                        <option value="1/2">1/2</option>
                        <option value="libra">Libra</option>
                        <option value="mojarrin">Mojarrín</option>
                        <option value="llavero">Llavero</option>
                    </select>
                </div>
                
                
                <div class="col-md-2">
                    <label class="form-label">Cantidad</label>
                    <input type="number" name="cantidad" class="form-control" min="1" required>
                </div>
                
                <div class="col-md-2">
                    <label class="form-label">Peso (kg)</label>
                    <input type="number" step="0.001" name="peso_kg" class="form-control" required>
                </div>
                
                <div class="col-md-3">
                    <button class="btn btn-primary w-100">Agregar</button>
                </div>
            </form>
            
            
            <div class="table-responsive mt-3">
                <table class="table table-dark table-sm">
                    <thead>
                        <tr>
                            <th>Especie</th>
                            <th>Categoría</th>
                            <th>Cantidad</th>
                            <th>Peso (kg)</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($lote->classifications as $c)
                        <tr>
                            <td>{{ $c->especie }}</td>
                            <td>{{ $c->categoria }}</td>
                            <td>{{ $c->cantidad }}</td>
                            <td>{{ number_format($c->peso_kg,3) }}</td>
                            <td>
                                <form method="POST" action="{{ route('admin.lotes.clasificacion.destroy', [$lote,$c]) }}">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center">Sin clasificaciones</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>  

        <div class="card p-3">
            
            <h5>Empaque (Cajas)</h5>
            <form method="POST" action="{{ route('admin.lotes.empaque.store', $lote) }}" class="row g-2 align-items-end">
                @csrf
                <div class="col-md-3">
                    <label class="form-label"># Caja</label>
                    <input type="number" name="numero_caja" class="form-control" min="1" required>
                </div>
                
                <div class="col-md-3">
                    <label class="form-label">Peso tara (kg)</label>
                    <input type="number" step="0.001" name="peso_tara_kg" class="form-control" value="0">
                </div>
                
                <div class="col-md-3">
                    <label class="form-label">Peso neto (kg)</label>
                    <input type="number" step="0.001" name="peso_neto_kg" class="form-control" required>
                </div>

                <div class="col-md-3">
                    <button class="btn btn-primary w-100">Agregar caja</button>
                </div>
            </form>
            
            <div class="table-responsive mt-3">
                <table class="table table-dark table-sm">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Tara</th>
                            <th>Neto (kg)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($lote->boxes as $b)
                        <tr>
                            <td>{{ $b->numero_caja }}</td>
                            <td>{{ number_format($b->peso_tara_kg,3) }}</td>
                            <td>{{ number_format($b->peso_neto_kg,3) }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-center">Sin cajas</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection    