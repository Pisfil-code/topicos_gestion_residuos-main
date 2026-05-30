<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Contrato extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'contratos';

    protected $fillable = [
        'turno_mañana',
        'turno_tarde',
        'turno_noche',
        'vacaciones',
        'salario',
        'fecha_inicio',
        'fecha_fin',
        'tipo_empleado',
        'personal_id',
        'tipo_contrato_id',
        'funcion_id',
    ];

    public function personal()
    {
        return $this->belongsTo(Personal::class);
    }

    public function tipoContrato()
    {
        return $this->belongsTo(TipoContrato::class);
    }

    public function funcion()
    {
        return $this->belongsTo(Funcion::class);
    }
}
