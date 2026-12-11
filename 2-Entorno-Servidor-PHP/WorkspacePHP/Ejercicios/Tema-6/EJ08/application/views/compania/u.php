<div class="container">
    <div class="panel panel-estrecho">
        <h1 class="h3 mb-4">Editar compania</h1>
        <form action="<?= base_url() ?>compania/uPost" method="post">
            <input type="hidden" name="id" value="<?= $compania->id ?>" />
            <div class="mb-3">
                <label class="form-label" for="id-codigo">Codigo</label>
                <input class="form-control" id="id-codigo" type="text" name="codigo" value="<?= $compania->codigo ?>"
                    autofocus="autofocus" required="required" />
            </div>
            <div class="mb-3">
                <label class="form-label" for="id-nombre">Nombre</label>
                <input class="form-control" id="id-nombre" type="text" name="nombre" value="<?= $compania->nombre ?>"
                    required="required" />
            </div>
            <div class="mb-3">
                <label class="form-label" for="id-flota">Flota</label>
                <input class="form-control" id="id-flota" type="number" min="1" name="flota"
                    value="<?= $compania->flota ?>" required="required" />
            </div>
            <div class="acciones-form">
                <button type="submit" class="btn btn-primary">Guardar cambios</button>
                <a class="btn btn-secundario" href="<?= base_url() ?>compania/r">Cancelar</a>
            </div>
        </form>
    </div>
</div>