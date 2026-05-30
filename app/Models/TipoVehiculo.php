<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TipoVehiculo extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'tipos_vehiculo';

    protected $fillable = [
        'tipo_vehiculo',
        'abreviatura',
        'descripcion',
    ];
}
