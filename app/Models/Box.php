<?php
namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Box extends Model{
    
    
    use HasFactory;
    
    
    protected $fillable = ['lot_id','numero_caja','peso_tara_kg','peso_neto_kg'];
    protected $casts = ['peso_tara_kg' => 'decimal:3','peso_neto_kg' => 'decimal:3',];
}
