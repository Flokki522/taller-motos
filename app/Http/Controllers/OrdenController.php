<?php

namespace App\Http\Controllers;

use App\Models\Orden;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrdenController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Trae todas las ordenes, las mas recientes primero.
        $ordenes = Orden::latest()->get();

        // Entrega la vista resources/views/ordenes/index.blade.php
        // pasandole la variable $ordenes.
        return view('ordenes.index', compact('ordenes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Solo muestra el formulario vacio. No toca la base de datos.
        return view('ordenes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1. Validar. Si algo falla, Laravel devuelve al formulario
        //    con los errores y no ejecuta nada de lo que viene abajo.
        $datos = $this->validar($request);

        // 2. Guardar. $datos solo contiene los campos validados.
        Orden::create($datos);

        // 3. Redirigir al listado con un mensaje de exito.
        return redirect()
            ->route('ordenes.index')
            ->with('exito', 'Orden creada correctamente.');
    }

    /**
     * Reglas de validacion, compartidas por store() y update().
     */
    private function validar(Request $request): array
    {
        return $request->validate([
            'cliente'          => 'required|string|max:255',
            'telefono_cliente' => 'nullable|string|max:20',
            'modelo_moto'      => 'required|string|max:255',
            'descripcion'      => 'required|string',
            'estado'           => ['required', Rule::in(Orden::ESTADOS)],
            'fecha_ingreso'    => 'required|date',
        ], $this->mensajes(), $this->atributos());
    }

    /**
     * Mensajes de validacion en espanol, compartidos por store() y update().
     */
    private function mensajes(): array
    {
        return [
            'required' => 'El campo :attribute es obligatorio.',
            'max'      => 'El campo :attribute no puede superar los :max caracteres.',
            'date'     => 'El campo :attribute debe ser una fecha valida.',
            'in'       => 'El valor seleccionado en :attribute no es valido.',
        ];
    }

    /**
     * Nombres legibles de los campos, para que los mensajes de error
     * digan "modelo de la moto" y no "modelo_moto".
     */
    private function atributos(): array
    {
        return [
            'cliente'          => 'nombre del cliente',
            'telefono_cliente' => 'teléfono',
            'modelo_moto'      => 'modelo de la moto',
            'descripcion'      => 'descripción',
            'estado'           => 'estado',
            'fecha_ingreso'    => 'fecha de ingreso',
        ];
    }

    /**
     * Display the specified resource.
     */
    public function show(Orden $orden)
    {
        // $orden ya viene cargada desde la base de datos gracias al
        // Route Model Binding: Laravel uso el {orden} de la URL para buscarla.
        return view('ordenes.show', compact('orden'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Orden $orden)
    {
        // Mismo formulario que create, pero precargado con los datos actuales.
        return view('ordenes.edit', compact('orden'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Orden $orden)
    {
        // Mismas reglas que al crear.
        $datos = $this->validar($request);

        // update() hace el UPDATE y ademas refresca updated_at.
        $orden->update($datos);

        return redirect()
            ->route('ordenes.show', $orden)
            ->with('exito', 'Orden actualizada correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Orden $orden)
    {
        $orden->delete();

        // Volvemos al listado: la orden ya no existe, no hay detalle que mostrar.
        return redirect()
            ->route('ordenes.index')
            ->with('exito', "Orden #{$orden->id} eliminada.");
    }
}
