<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Asistencia extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'asistencias';

    protected $fillable = [
        'fecha',
        'personal_id',
    ];

    /**
     * @return BelongsTo<Personal,Asistencia>
     */
    public function personal(): BelongsTo
    {
        return $this->belongsTo(Personal::class);
    }
}
