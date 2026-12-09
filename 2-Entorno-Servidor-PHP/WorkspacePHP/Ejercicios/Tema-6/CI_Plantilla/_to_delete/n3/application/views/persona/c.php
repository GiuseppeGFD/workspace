<div class="container">
    <div class="panel panel-estrecho">
        <h1 class="h3 mb-4">Crear persona</h1>
        <form action="<?= base_url() ?>persona/cPost" method="post">
            <div class="mb-3">
                <label class="form-label" for="id-nombre">Nombre</label>
                <input class="form-control" id="id-nombre" type="text" name="nombre" autofocus="autofocus"
                    required="required" />
            </div>
            <div class="row">
                <div class="col-4 mb-3">
                    <label class="form-label" for="id-edad">Edad</label>
                    <input class="form-control" id="id-edad" type="number" name="edad" min="0" max="120"
                        required="required" />
                </div>
                <div class="col-8 mb-3">
                    <label class="form-label" for="id-email">Email</label>
                    <input class="form-control" id="id-email" type="email" name="email" required="required" />
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label" for="id-pais">País</label>
                <select class="form-select" id="id-pais" name="pais_id" required="required">
                    <option value="">-- elige --</option>
                    <?php foreach ($paises as $pais): ?>
                        <option value="<?= $pais->id ?>"><?= $pais->nombre ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Aficiones</label>
                <div>
                    <?php foreach ($aficiones as $aficion): ?>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" name="aficiones[]"
                                id="id-afi-<?= $aficion->id ?>" value="<?= $aficion->id ?>" />
                            <label class="form-check-label" for="id-afi-<?= $aficion->id ?>"><?= $aficion->nombre ?></label>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="acciones-form">
                <button type="submit" class="btn btn-primary">Guardar</button>
                <a class="btn btn-secundario" href="<?= base_url() ?>persona/r">Cancelar</a>
            </div>
        </form>
    </div>
</div>
