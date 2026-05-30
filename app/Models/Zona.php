<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Zona extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'zonas';

    protected $fillable = [
        'zona',
        'descripcion',
        'sector_id',
    ];

    public function sector()
    {
        return $this->belongsTo(Sector::class);
    }
}
