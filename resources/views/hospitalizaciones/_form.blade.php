<label for="" class="form-label">Paciente_id</label>
<input type="number" class="form-control" name="paciente_id" value="{{ old('paciente_id',$hospitalizacion->paciente_id ?? '') }}"><br>
<label for="" class="form-label">Fecha de ingreso</label>
<input type="date" class="form-control" name="fecha_ingreso" value="{{ old('fecha_ingreso',$hospitalizacion->fecha_ingreso ?? '') }}"><br>
<label for="" class="form-label">Fecha de alta</label>
<input type="date" class="form-control" name="fecha_alta" value="{{ old('fecha_alta',$hospitalizacion->fecha_alta ?? '') }}"><br>
<label for="" class="form-label">Sala_id</label>
<input type="number" class="form-control" name="sala_id" value="{{ old('sala_id',$hospitalizacion->sala_id ?? '') }}"><br>