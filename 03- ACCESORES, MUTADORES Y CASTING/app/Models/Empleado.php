<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Empleado extends Model
{
    use HasFactory;

    protected $table = 'empleados';

    protected $fillable = [
        'nombre',
        'apellido',
        'email',
        'password',
        'salario',
        'fecha_contratacion',
        'habilidades',
        'activo',
        'biografia'
    ];

    protected $casts = [
        'habilidades' => 'array',
        'activo' => 'boolean',
        'fecha_contratacion' => 'date',
    ];

    // Mutadores y Accesores
    public function getNombreCompletoAttribute()
    {
        return "{$this->nombre} {$this->apellido}";
    }

    public function setNombreAttribute($value)
    {
        $this->attributes['nombre'] = ucfirst(strtolower($value));
    }

    public function setApellidoAttribute($value)
    {
        $this->attributes['apellido'] = ucfirst(strtolower($value));
    }

    public function setEmailAttribute($value)
    {
        $this->attributes['email'] = strtolower($value);
    }

    // Método para aumentar salario
    public function aumentarSalario($porcentaje)
    {
        $this->salario = $this->salario * (1 + ($porcentaje / 100));
        $this->save();
    }
}