<div class="container">
    <div class="panel panel-estrecho">
        <h1 class="h3 mb-4">Editar jornada</h1>
        <form action="<?= base_url() ?>jornada/uPost" method="post">
            <input type="hidden" name="id" value="<?= $jornada->id ?>" />
            <div class="mb-3">
                <label class="form-label" for="id-numero">Número de jornada</label>
                <input class="form-control" id="id-numero" type="number" name="numero" min="1"
                    value="<?= $jornada->numero ?>" autofocus="autofocus" required="required" />
            </div>
            <div class="row">
                <div class="col-6 mb-3">
                    <label class="form-label" for="id-ini">Inicio</label>
                    <input class="form-control" id="id-ini" type="date" name="ini" value="<?= $jornada->ini ?>"
                        required="required" />
                </div>
                <div class="col-6 mb-3">
                    <label class="form-label" for="id-fin">Fin</label>
                    <input class="form-control" id="id-fin" type="date" name="fin" value="<?= $jornada->fin ?>"
                        required="required" />
                </div>
            </div>
            <div class="acciones-form">
                <button type="submit" class="btn btn-primary">Guardar cambios</button>
                <a class="btn btn-secundario" href="<?= base_url() ?>jornada/r">Cancelar</a>
            </div>
        </form>
    </div>
</div>
