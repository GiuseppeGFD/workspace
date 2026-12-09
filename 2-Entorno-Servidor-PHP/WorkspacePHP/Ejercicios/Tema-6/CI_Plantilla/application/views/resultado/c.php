<div class="container">
    <div class="panel panel-estrecho">
        <h1 class="h3 mb-4">Crear resultado</h1>
        <form action="<?= base_url() ?>resultado/cPost" method="post">
            <div class="mb-3">
                <label class="form-label" for="id-jornada">Jornada nº</label>
                <select class="form-select" id="id-jornada" name="jornada" required="required">
                    <option value="">-- elige --</option>
                    <?php foreach ($jornadas as $x): ?>
                        <option value="<?= $x->id ?>"><?= $x->numero ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="row">
                <div class="col-8 mb-3">
                    <label class="form-label" for="id-local">Equipo local</label>
                    <select class="form-select" id="id-local" name="local" required="required">
                        <option value="">-- elige --</option>
                        <?php foreach ($equipos as $x): ?>
                            <option value="<?= $x->id ?>"><?= $x->nombre ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-4 mb-3">
                    <label class="form-label" for="id-gl">Goles</label>
                    <input class="form-control" id="id-gl" type="number" name="gl" min="0" required="required" />
                </div>
            </div>
            <div class="row">
                <div class="col-8 mb-3">
                    <label class="form-label" for="id-visitante">Equipo visitante</label>
                    <select class="form-select" id="id-visitante" name="visitante" required="required">
                        <option value="">-- elige --</option>
                        <?php foreach ($equipos as $x): ?>
                            <option value="<?= $x->id ?>"><?= $x->nombre ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-4 mb-3">
                    <label class="form-label" for="id-gv">Goles</label>
                    <input class="form-control" id="id-gv" type="number" name="gv" min="0" required="required" />
                </div>
            </div>
            <div class="acciones-form">
                <button type="submit" class="btn btn-primary">Guardar</button>
                <a class="btn btn-secundario" href="<?= base_url() ?>resultado/r">Cancelar</a>
            </div>
        </form>
    </div>
</div>
