@extends('layouts.admin')
@section('content')

<h2>Registrar captura (Nuevo lote)</h2>
<div class="card mt-3">
<div class="card-body">
    <form method="POST" action="{{ route('admin.lotes.store') }}" class="row g-3">
        @csrf
        
        <div class="col-md-4">
            <label class="form-label">Fecha y hora de captura</label>
            <input type="datetime-local" name="captura_fecha_hora" class="form-control" required>
        </div>
        
        <div class="col-md-4">
            <label class="form-label">Estanque</label>
            <input type="text" name="estanque" class="form-control" placeholder="G-01">
        </div>

        <div class="col-md-4">
            <label class="form-label">Método</label>
            <select name="metodo" class="form-select">
                <option value="chinchorro">Chinchorro</option>
                <option value="otro">Otro</option>
            </select>
        </div>
        
        <div class="col-md-4">
            <label class="form-label">Cantidad de peces</label>
            <input type="number" name="cantidad_peces" class="form-control" min="1" required>
        </div>
        
        <div class="col-md-4">
            <label class="form-label">Peso bruto (kg)</label>
            <input type="number" step="0.001" name="peso_bruto_kg" class="form-control" required>
        </div>
        
        
        <div class="col-12">
            <label class="form-label">Notas</label>
            <textarea name="notas" class="form-control" rows="3"></textarea>
        </div>
        
        <div class="col-12 d-flex gap-2">
            <button class="btn btn-primary">Guardar</button>
            <a href="{{ route('admin.lotes.index') }}" class="btn btn-outline-light">Cancelar</a>
        </div>
    </form>
</div>
</div>
@endsection