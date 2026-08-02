<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo', 'Taller de Motos')</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: system-ui, -apple-system, "Segoe UI", sans-serif;
            background: #f4f5f7;
            color: #1f2430;
            line-height: 1.5;
        }
        header {
            background: #1f2430;
            color: #fff;
            padding: 1rem 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            flex-wrap: wrap;
        }
        header .logo {
            color: #fff;
            text-decoration: none;
            font-size: 1.15rem;
            font-weight: 700;
        }
        main {
            max-width: 1000px;
            margin: 0 auto;
            padding: 2rem 1.5rem;
        }
        h1 { margin: 0 0 1.5rem; font-size: 1.6rem; }

        .btn {
            display: inline-block;
            padding: .5rem .9rem;
            border-radius: 6px;
            border: 0;
            background: #d64000;
            color: #fff;
            text-decoration: none;
            font-size: .9rem;
            font-weight: 600;
            cursor: pointer;
        }
        .btn:hover { background: #b83700; }
        .btn-sec { background: #5b6577; }
        .btn-sec:hover { background: #47505f; }
        .btn-peligro { background: #b3261e; }
        .btn-peligro:hover { background: #8f1e18; }
        .acciones form { margin: 0; }

        .tarjeta {
            background: #fff;
            border: 1px solid #e2e5ea;
            border-radius: 10px;
            overflow: hidden;
        }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: .8rem 1rem; text-align: left; border-bottom: 1px solid #eceef2; }
        th {
            background: #fafbfc;
            font-size: .75rem;
            text-transform: uppercase;
            letter-spacing: .04em;
            color: #6b7484;
        }
        tbody tr:last-child td { border-bottom: 0; }
        tbody tr:hover { background: #fafbfc; }

        .badge {
            display: inline-block;
            padding: .2rem .6rem;
            border-radius: 999px;
            font-size: .75rem;
            font-weight: 600;
        }
        .badge-pendiente { background: #fdecc8; color: #8a5a00; }
        .badge-proceso   { background: #cfe3ff; color: #14468c; }
        .badge-listo     { background: #cdf0d8; color: #1a6b39; }

        .vacio {
            padding: 3rem 1rem;
            text-align: center;
            color: #6b7484;
        }

        .tarjeta-pad { padding: 1.5rem; }

        .aviso {
            background: #cdf0d8;
            color: #1a6b39;
            border: 1px solid #a8dfbd;
            padding: .8rem 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            font-weight: 600;
        }

        .campo { margin-bottom: 1.1rem; }
        .campo label {
            display: block;
            margin-bottom: .35rem;
            font-size: .85rem;
            font-weight: 600;
            color: #414a5b;
        }
        .campo input,
        .campo select,
        .campo textarea {
            width: 100%;
            padding: .55rem .7rem;
            border: 1px solid #ccd2db;
            border-radius: 6px;
            font: inherit;
            background: #fff;
            color: inherit;
        }
        .campo input:focus,
        .campo select:focus,
        .campo textarea:focus {
            outline: 2px solid #d64000;
            outline-offset: -1px;
            border-color: #d64000;
        }
        .campo textarea { resize: vertical; }

        .error {
            display: block;
            margin-top: .3rem;
            color: #b3261e;
            font-size: .8rem;
        }

        .fila {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }
        @media (max-width: 560px) {
            .fila { grid-template-columns: 1fr; }
        }

        .acciones {
            display: flex;
            gap: .6rem;
            margin-top: 1.5rem;
            flex-wrap: wrap;
        }

        .cabecera-detalle {
            display: flex;
            align-items: center;
            gap: .8rem;
            margin-bottom: 1.5rem;
        }
        .cabecera-detalle h1 { margin: 0; }

        .detalle { margin: 0; }
        .detalle dt {
            font-size: .75rem;
            text-transform: uppercase;
            letter-spacing: .04em;
            color: #6b7484;
            font-weight: 600;
        }
        .detalle dd {
            margin: .2rem 0 1.1rem;
            font-size: 1rem;
        }
        .detalle dd.descripcion { white-space: pre-line; }
        .sin-dato { color: #99a1b0; font-style: italic; }

        .meta {
            margin: 0;
            padding-top: 1rem;
            border-top: 1px solid #eceef2;
            font-size: .8rem;
            color: #6b7484;
        }
    </style>
</head>
<body>
    <header>
        <a href="{{ route('ordenes.index') }}" class="logo">Taller de Motos</a>
        <a href="{{ route('ordenes.create') }}" class="btn">+ Nueva orden</a>
    </header>

    <main>
        {{-- Mensaje flash: aparece una sola vez tras guardar/editar/borrar. --}}
        @if (session('exito'))
            <div class="aviso">{{ session('exito') }}</div>
        @endif

        @yield('contenido')
    </main>
</body>
</html>
