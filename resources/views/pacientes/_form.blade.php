<label for="" class="form-label">Nombre</label>
<input type="text" class="form-control" name="nombre" value="{{ old('nombre',$paciente->nombre ?? '') }}"><br>
<label for="" class="form-label">Apellido</label>
<input type="text" class="form-control" name="apellido" value="{{ old('apellido',$paciente->apellido ?? '') }}"><br>
<label for="" class="form-label">Diagnostico</label>
<input type="text" class="form-control" name="diagnostico" value="{{ old('diagnostico',$paciente->diagnostico ?? '') }}"><br>
