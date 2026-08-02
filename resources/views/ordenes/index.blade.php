@extends('layouts.app')

@section('titulo', 'Ordenes de trabajo')

@section('contenido')

    <h1>Órdenes de trabajo</h1>

    <div class="tarjeta">
        @if ($ordenes->isEmpty())

            <p class="vacio">
                Todavía no hay órdenes registradas.<br>
                Usa el botón <strong>+ Nueva orden</strong> para crear la primera.
            </p>

        @else

            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Cliente</th>
                        <th>Moto</th>
                        <th>Ingreso</th>
                        <th>Estado</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($ordenes as $orden)
                        <tr>
                            <td>{{ $orden->id }}</td>
                            <td>{{ $orden->cliente }}</td>
                            <td>{{ $orden->modelo_moto }}</td>
                            <td>{{ $orden->fecha_ingreso->format('d/m/Y') }}</td>
                            <td>
                                <span @class([
                                    'badge',
                                    'badge-pendiente' => $orden->estado === 'Pendiente',
                                    'badge-proceso'   => $orden->estado === 'En proceso',
                                    'badge-listo'     => $orden->estado === 'Listo',
                                ])>{{ $orden->estado }}</span>
                            </td>
                            <td>
                                <a href="{{ route('ordenes.show', $orden) }}" class="btn btn-sec">Ver</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

        @endif
    </div>

@endsection
