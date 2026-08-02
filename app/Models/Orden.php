<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Orden extends Model
{
    /**
     * Estados posibles de una orden de trabajo.
     * Definidos aqui una sola vez para reutilizarlos en el formulario,
     * en la validacion y en la vista de edicion.
     */
    public const ESTADOS = ['Pendiente', 'En proceso', 'Listo'];

    /**
     * Nombre real de la tabla.
     * Sin esto Laravel buscaria "ordens" (pluraliza en ingles).
     */
    protected $table = 'ordenes';

    /**
     * Columnas que se pueden rellenar de forma masiva
     * (por ejemplo con los datos que llegan de un formulario).
     */
    protected $fillable = [
        'cliente',
        'telefono_cliente',
        'modelo_moto',
        'descripcion',
        'estado',
        'fecha_ingreso',
    ];

    /**
     * Conversion automatica de tipos al leer de la base de datos.
     */
    protected function casts(): array
    {
        return [
            'fecha_ingreso' => 'date',
        ];
    }
}
