<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Distrito extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'distritos';

    protected $fillable = [
        'distrito',
        'provincia_id',
    ];

    public function provincia()
    {
        return $this->belongsTo(Provincia::class);
    }
}
