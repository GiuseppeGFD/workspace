<div class="container">
    <div class="panel panel-estrecho">
        <h1 class="h3 mb-4">Crear alumno</h1>
        <form action="<?= base_url() ?>alumno/cPost" method="post">
            <div class="mb-3">
                <label class="form-label" for="id-nombre">Nombre</label>
                <input class="form-control" id="id-nombre" type="text" name="nombre" autofocus="autofocus"
                    required="required" />
            </div>
            <div class="acciones-form">
                <button type="submit" class="btn btn-primary">Guardar</button>
                <a class="btn btn-secundario" href="<?= base_url() ?>alumno/r">Cancelar</a>
            </div>
        </form>
    </div>
</div>