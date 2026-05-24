<label for="" class="form-label">Nombre</label>
<input type="text" class="form-control" name="nombre" value="{{ old('nombre',$sala->nombre ?? '') }}"><br>
<label for="" class="form-label">Capacidad</label>
<input type="text" class="form-control" name="capacidad" value="{{ old('capacidad',$sala->capacidad ?? '') }}"><br>
