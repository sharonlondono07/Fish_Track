<?php
namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class ProcessingStep extends Model{

    use HasFactory;

    protected $fillable = ['lot_id','tipo','responsable','completado_en','observaciones'];
    
    protected $casts = ['completado_en' => 'datetime',];

    public function lot(): BelongsTo
    {
        return $this->belongsTo(Lot::class);
    }
}