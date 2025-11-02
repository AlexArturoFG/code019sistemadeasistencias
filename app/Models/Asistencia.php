<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Asistencia extends Model
{
    protected $table = 'asistencia';

    protected $fillable = [
        'empleado_id',
        'asistencia_tipo_id',
        'marcado_en',
        'codigo_barras',
        'observacion',
    ];

    protected $casts = [
        'marcado_en' => 'datetime',
    ];

    public function empleado(): BelongsTo
    {
        return $this->belongsTo(Empleado::class, 'empleado_id');
    }

    public function tipo(): BelongsTo
    {
        return $this->belongsTo(AsistenciaTipo::class, 'asistencia_tipo_id');
    }

    // Fecha formateada para mostrar en el panel admin (dd/mm/yyyy HH:ii:ss)
    public function getMarcadoEnDisplayAttribute(): ?string
    {
        return $this->marcado_en ? $this->marcado_en->format('d/m/Y H:i:s') : null;
    }

    // Ordenar por más recientes primero
    public function scopeRecent($query)
    {
        return $query->orderByDesc('marcado_en');
    }

    // Consulta típica para el panel admin: incluye relaciones y orden
    public function scopeForAdmin($query)
    {
        return $query->with(['empleado', 'tipo'])->recent();
    }
}
