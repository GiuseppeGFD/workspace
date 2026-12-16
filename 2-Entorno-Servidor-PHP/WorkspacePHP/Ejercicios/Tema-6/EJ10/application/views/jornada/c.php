<div class="container">
    <div class="panel panel-estrecho">
        <h1 class="h3 mb-4">Crear jornada</h1>
        <form action="<?= base_url() ?>jornada/cPost" method="post">
            <div class="mb-3">
                <label class="form-label" for="id-numero">Número</label>
                <input class="form-control" id="id-numero" type="text" name="numero" required="required" />
            </div>
            <div class="mb-3">
                <label class="form-label" for="id-ini">Fecha de inicio</label>
                <input class="form-control" id="id-ini" type="date" name="ini" required="required" />
            </div>
            <div class="mb-3">
                <label class="form-label" for="id-fin">Fecha de finalización</label>
                <input class="form-control" id="id-fin" type="date" name="fin" required="required" />
            </div>
            <div class="acciones-form">
                <button type="submit" class="btn btn-primary">Guardar</button>
                <a class="btn btn-secundario" href="<?= base_url() ?>jornada/r">Cancelar</a>
            </div>
        </form>
    </div>
</div>