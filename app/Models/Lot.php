<?php
namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;


class Lot extends Model
{
    use HasFactory;

    protected $fillable =
    [
        'codigo','captura_fecha_hora','estanque','metodo','cantidad_peces','peso_bruto_kg','notas','estado'
    ];

    protected $casts = 
    [
        'captura_fecha_hora' => 'datetime',
        'peso_bruto_kg' => 'decimal:3',
    ];


    public function steps(): HasMany { return $this->hasMany(ProcessingStep::class); }
    public function classifications(): HasMany { return $this->hasMany(Classification::class); }
    public function boxes(): HasMany { return $this->hasMany(Box::class); }

    
    public function getPesoNetoTotalAttribute(): float
    {
        return (float) $this->boxes()->sum('peso_neto_kg');
    }
    
    public function getRendimientoAttribute(): float
    {
        if ($this->peso_bruto_kg <= 0) return 0.0;
        return round(($this->peso_neto_total / (float)$this->peso_bruto_kg) * 100, 2);
    }
}