<?php
namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Classification extends Model{

    use HasFactory;
    
    protected $fillable = ['lot_id','especie','categoria','cantidad','peso_kg'];
    
    protected $casts = ['peso_kg' => 'decimal:3',];
    
}