@extends('layouts.admin')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Lotes</h2>
    <a href="{{ route('admin.lotes.create') }}" class="btn btn-primary">Registrar captura</a>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-dark table-hover mb-0">
            <thead>
                <tr>
                    <th>Código</th>
                    <th>Fecha</th>
                    <th>Cant. peces</th>
                    <th>Peso bruto</th>
                    <th>Rendimiento</th>
                    <th>Estado</th>
                    <th></th>
                </tr>
            </thead>
            
            <tbody>
                    @foreach($lotes as $l)
                    <tr>
                        <td>{{ $l->codigo }}</td>
                        <td>{{ $l->captura_fecha_hora->format('Y-m-d H:i') }}</td>
                        <td>{{ $l->cantidad_peces }}</td>
                        <td>{{ number_format($l->peso_bruto_kg,2) }} kg</td>
                        <td>{{ number_format($l->rendimiento,2) }}%</td>
                        <td><span class="badge bg-secondary">{{ $l->estado }}</span></td>
                        <td>
                            <a href="{{ route('admin.lotes.show',$l) }}" class="btn btn-sm btn-outline-light">Gestionar</a>
                        </td>
                    </tr>
                        @endforeach
            </tbody>
        </table>
    </div>
    <div class="card-footer">{{ $lotes->links() }}</div>
</div>
@endsection