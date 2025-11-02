<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Empleado extends Model
{
    use HasFactory;
	protected $table = 'empleado';

	protected $fillable = [
		'nombres',
		'apepaterno',
		'apmaterno',
		'DNI',
		'CodigoDeBarras',
		'sexo_id',
		'activo',
	];

	// Relación con Sexo
	public function sexo()
	{
		return $this->belongsTo(Sexo::class, 'sexo_id');
	}

	// Relación con asistencias (un empleado tiene muchas marcaciones)
	public function asistencias()
	{
		return $this->hasMany(Asistencia::class, 'empleado_id');
	}
}
