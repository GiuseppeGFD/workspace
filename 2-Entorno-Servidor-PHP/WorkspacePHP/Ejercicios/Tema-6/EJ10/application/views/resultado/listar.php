<div class="container">
    <div class="panel">
        <div class="cabecera-pagina">
            <h1>Jornada número <?= $padre->numero ?></h1>
            <a class="btn btn-secundario" href="<?= base_url() ?>jornada/r">Volver</a>
        </div>
        <?php if (count($resultados) == 0): ?>
            <p class="vacio">No hay registros.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table tabla-datos">
                    <thead>
                        <tr>
                            <th>Equipos</th>
                            <th>Resultado</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($resultados as $resultado): ?>
                            <tr>
                                <td><?= ($x = $resultado->fetchAs('equipo')->local) != null ? $x->nombre : '-' ?> - <?= ($x = $resultado->fetchAs('equipo')->visitante) != null ? $x->nombre : '-' ?></td>
                                <td><?= $resultado->gl ?> - <?= $resultado->gv ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>