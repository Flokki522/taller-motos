@extends('layouts.app')

@section('titulo', 'Nueva orden')

@section('contenido')

    <h1>Nueva orden de trabajo</h1>

    <div class="tarjeta tarjeta-pad">

        <form action="{{ route('ordenes.store') }}" method="POST">
            @csrf

            @include('ordenes._formulario')

            <div class="acciones">
                <button type="submit" class="btn">Guardar orden</button>
                <a href="{{ route('ordenes.index') }}" class="btn btn-sec">Cancelar</a>
            </div>

        </form>

    </div>

@endsection
