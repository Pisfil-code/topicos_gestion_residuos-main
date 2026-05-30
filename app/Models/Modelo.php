<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Modelo extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'modelos';

    protected $fillable = [
        'nombre',
        'codigo',
        'marca_id',
        'descripcion',
    ];

    public function marca()
    {
        return $this->belongsTo(Marca::class);
    }
}
