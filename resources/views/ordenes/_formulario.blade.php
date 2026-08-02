{{--
    Campos del formulario de ordenes.
    Se usa desde create.blade.php (sin $orden) y desde edit.blade.php (con $orden).
    Por eso todos los valores usan: old('campo', valor_actual_o_vacio)
--}}

<div class="campo">
    <label for="cliente">Nombre del cliente *</label>
    <input type="text" id="cliente" name="cliente"
           value="{{ old('cliente', $orden->cliente ?? '') }}">
    @error('cliente') <span class="error">{{ $message }}</span> @enderror
</div>

<div class="campo">
    <label for="telefono_cliente">Teléfono (opcional)</label>
    <input type="text" id="telefono_cliente" name="telefono_cliente"
           value="{{ old('telefono_cliente', $orden->telefono_cliente ?? '') }}">
    @error('telefono_cliente') <span class="error">{{ $message }}</span> @enderror
</div>

<div class="campo">
    <label for="modelo_moto">Modelo de la moto *</label>
    <input type="text" id="modelo_moto" name="modelo_moto"
           value="{{ old('modelo_moto', $orden->modelo_moto ?? '') }}"
           placeholder="Ej: Honda CB190R">
    @error('modelo_moto') <span class="error">{{ $message }}</span> @enderror
</div>

<div class="campo">
    <label for="descripcion">Problema o trabajo a realizar *</label>
    <textarea id="descripcion" name="descripcion" rows="4">{{ old('descripcion', $orden->descripcion ?? '') }}</textarea>
    @error('descripcion') <span class="error">{{ $message }}</span> @enderror
</div>

<div class="fila">
    <div class="campo">
        <label for="estado">Estado *</label>
        <select id="estado" name="estado">
            @foreach (App\Models\Orden::ESTADOS as $opcion)
                <option value="{{ $opcion }}"
                    @selected(old('estado', $orden->estado ?? '') === $opcion)>
                    {{ $opcion }}
                </option>
            @endforeach
        </select>
        @error('estado') <span class="error">{{ $message }}</span> @enderror
    </div>

    <div class="campo">
        <label for="fecha_ingreso">Fecha de ingreso *</label>
        <input type="date" id="fecha_ingreso" name="fecha_ingreso"
               value="{{ old('fecha_ingreso', isset($orden) ? $orden->fecha_ingreso->format('Y-m-d') : date('Y-m-d')) }}">
        @error('fecha_ingreso') <span class="error">{{ $message }}</span> @enderror
    </div>
</div>
