<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Sector extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'sectores';

    protected $fillable = [
        'sector',
        'area',
        'descripcion',
        'distrito_id',
    ];

    public function distrito()
    {
        return $this->belongsTo(Distrito::class);
    }
}
