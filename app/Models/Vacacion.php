<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Vacacion extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'vacaciones';

    protected $fillable = [
        'fecha_inicio',
        'fecha_fin',
        'personal_id',
    ];

    public function personal()
    {
        return $this->belongsTo(Personal::class);
    }
}
