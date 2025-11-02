<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AsistenciaTipo extends Model
{
    protected $table = 'asistencia_tipo';

    protected $fillable = [
        'nombre',
        'activo',
    ];

    public function asistencias(): HasMany
    {
        return $this->hasMany(Asistencia::class, 'asistencia_tipo_id');
    }
}
