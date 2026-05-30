<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Programacion extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'programaciones';

    protected $fillable = [
        'turno',
        'fecha_inicio',
        'fecha_termino',
        'lunes',
        'martes',
        'miercoles',
        'jueves',
        'viernes',
        'sabado',
        'domingo',
        'zona_id',
        'usuario_id',
        'vehiculo_id',
    ];

    public function zona()
    {
        return $this->belongsTo(Zona::class);
    }

    public function vehiculo()
    {
        return $this->belongsTo(Vehiculo::class);
    }
}
