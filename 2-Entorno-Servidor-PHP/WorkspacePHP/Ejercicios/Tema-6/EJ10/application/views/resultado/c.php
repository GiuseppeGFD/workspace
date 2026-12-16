<div class="container">
    <div class="panel panel-estrecho">
        <h1 class="h3 mb-4">Crear resultado</h1>
        <form action="<?= base_url() ?>resultado/cPost" method="post">
            <div class="mb-3">
                <label class="form-label" for="id-gl">Goles</label>
                <input class="form-control" id="id-gl" type="text" name="gl" required="required" />
            </div>
            <div class="mb-3">
                <label class="form-label" for="id-gv">Goles</label>
                <input class="form-control" id="id-gv" type="text" name="gv" required="required" />
            </div>
            <div class="mb-3">
                <label class="form-label" for="id-jornada">Jornada num.</label>
                <select class="form-select" id="id-jornada" name="jornada">
                    <?php foreach ($opc_jornada as $o): ?>
                        <option value="<?= $o->id ?>"><?= $o->numero ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label" for="id-local">Equipo local</label>
                <select class="form-select" id="id-local" name="local">
                    <?php foreach ($opc_local as $o): ?>
                        <option value="<?= $o->id ?>"><?= $o->nombre ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label" for="id-visitante">Equipo visitante</label>
                <select class="form-select" id="id-visitante" name="visitante">
                    <?php foreach ($opc_visitante as $o): ?>
                        <option value="<?= $o->id ?>"><?= $o->nombre ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="acciones-form">
                <button type="submit" class="btn btn-primary">Guardar</button>
                <a class="btn btn-secundario" href="<?= base_url() ?>resultado/r">Cancelar</a>
            </div>
        </form>
    </div>
</div>