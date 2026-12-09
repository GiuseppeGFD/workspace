<div class="container">
    <div class="panel panel-estrecho">
        <h1 class="h3 mb-4">Editar afición</h1>
        <form action="<?= base_url() ?>aficion/uPost" method="post">
            <input type="hidden" name="id" value="<?= $aficion->id ?>" />
            <div class="mb-3">
                <label class="form-label" for="id-nombre">Nombre</label>
                <input class="form-control" id="id-nombre" type="text" name="nombre" value="<?= $aficion->nombre ?>"
                    autofocus="autofocus" required="required" />
            </div>
            <div class="acciones-form">
                <button type="submit" class="btn btn-primary">Guardar cambios</button>
                <a class="btn btn-secundario" href="<?= base_url() ?>aficion/r">Cancelar</a>
            </div>
        </form>
    </div>
</div>
