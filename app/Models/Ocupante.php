<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Ocupante extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'ocupantes';

    protected $fillable = [
        'programacion_id',
        'personal_id',
    ];

    public function programacion()
    {
        return $this->belongsTo(Programacion::class);
    }

    public function personal()
    {
        return $this->belongsTo(Personal::class);
    }
}
