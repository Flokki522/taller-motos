@extends('layouts.app')

@section('titulo', 'Editar orden #' . $orden->id)

@section('contenido')

    <h1>Editar orden #{{ $orden->id }}</h1>

    <div class="tarjeta tarjeta-pad">

        <form action="{{ route('ordenes.update', $orden) }}" method="POST">
            @csrf
            {{-- El navegador solo sabe enviar GET y POST desde un <form>.
                 @method('PUT') agrega un campo oculto _method=PUT para que
                 Laravel entienda que esta peticion es en realidad un PUT. --}}
            @method('PUT')

            @include('ordenes._formulario')

            <div class="acciones">
                <button type="submit" class="btn">Guardar cambios</button>
                <a href="{{ route('ordenes.show', $orden) }}" class="btn btn-sec">Cancelar</a>
            </div>

        </form>

    </div>

@endsection
