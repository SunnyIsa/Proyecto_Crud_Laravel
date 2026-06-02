<label class="form-label">Paciente</label>
<select class="form-control" name="paciente_id" required>
    <option value="">Seleccione un paciente</option>
    @foreach($pacientes as $paciente)
        <option value="{{ $paciente->id }}"
            {{ old('paciente_id', $hospitalizacion->paciente_id ?? '') == $paciente->id ? 'selected' : '' }}>
            {{ $paciente->nombre }} {{ $paciente->apellido }}
        </option>
    @endforeach
</select>
<br>

<label class="form-label">Fecha de ingreso</label>
<input type="date" class="form-control" name="fecha_ingreso"
       value="{{ old('fecha_ingreso', $hospitalizacion->fecha_ingreso ?? '') }}">
<br>

<label class="form-label">Fecha de alta</label>
<input type="date" class="form-control" name="fecha_alta"
       value="{{ old('fecha_alta', $hospitalizacion->fecha_alta ?? '') }}">
<br>

<label class="form-label">Sala</label>
<select class="form-control" name="sala_id" required>
    <option value="">Seleccione una sala</option>
    @foreach($salas as $sala)
        <option value="{{ $sala->id }}"
            {{ old('sala_id', $hospitalizacion->sala_id ?? '') == $sala->id ? 'selected' : '' }}>
            {{ $sala->nombre }}
        </option>
    @endforeach
</select>
<br>