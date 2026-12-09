<div class="container">
    <div class="panel panel-estrecho">
        <h1 class="h3 mb-4">Editar equipo</h1>
        <form action="<?= base_url() ?>equipo/uPost" method="post">
            <input type="hidden" name="id" value="<?= $equipo->id ?>" />
            <div class="mb-3">
                <label class="form-label" for="id-nombre">Nombre</label>
                <input class="form-control" id="id-nombre" type="text" name="nombre" value="<?= $equipo->nombre ?>"
                    autofocus="autofocus" required="required" />
            </div>
            <div class="acciones-form">
                <button type="submit" class="btn btn-primary">Guardar cambios</button>
                <a class="btn btn-secundario" href="<?= base_url() ?>equipo/r">Cancelar</a>
            </div>
        </form>
    </div>
</div>
