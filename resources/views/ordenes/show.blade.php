@extends('layouts.app')

@section('titulo', 'Orden #' . $orden->id)

@section('contenido')

    <div class="cabecera-detalle">
        <h1>Orden #{{ $orden->id }}</h1>
        <span @class([
            'badge',
            'badge-pendiente' => $orden->estado === 'Pendiente',
            'badge-proceso'   => $orden->estado === 'En proceso',
            'badge-listo'     => $orden->estado === 'Listo',
        ])>{{ $orden->estado }}</span>
    </div>

    <div class="tarjeta tarjeta-pad">

        <dl class="detalle">
            <dt>Cliente</dt>
            <dd>{{ $orden->cliente }}</dd>

            <dt>Teléfono</dt>
            <dd>
                @if ($orden->telefono_cliente)
                    {{ $orden->telefono_cliente }}
                @else
                    <span class="sin-dato">No registrado</span>
                @endif
            </dd>

            <dt>Modelo de la moto</dt>
            <dd>{{ $orden->modelo_moto }}</dd>

            <dt>Fecha de ingreso</dt>
            <dd>{{ $orden->fecha_ingreso->format('d/m/Y') }}</dd>

            <dt>Trabajo a realizar</dt>
            <dd class="descripcion">{{ $orden->descripcion }}</dd>
        </dl>

        <p class="meta">
            Registrada el {{ $orden->created_at->format('d/m/Y H:i') }}
            @if ($orden->updated_at->ne($orden->created_at))
                · última modificación {{ $orden->updated_at->format('d/m/Y H:i') }}
            @endif
        </p>

        <div class="acciones">
            <a href="{{ route('ordenes.edit', $orden) }}" class="btn">Editar</a>
            <a href="{{ route('ordenes.index') }}" class="btn btn-sec">Volver al listado</a>

            {{-- Eliminar NO puede ser un enlace: un <a> hace GET, y GET nunca
                 debe modificar datos. Va en un formulario con metodo DELETE. --}}
            <form action="{{ route('ordenes.destroy', $orden) }}" method="POST"
                  onsubmit="return confirm('¿Eliminar la orden #{{ $orden->id }}? Esta acción no se puede deshacer.')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-peligro">Eliminar</button>
            </form>
        </div>

    </div>

@endsection
