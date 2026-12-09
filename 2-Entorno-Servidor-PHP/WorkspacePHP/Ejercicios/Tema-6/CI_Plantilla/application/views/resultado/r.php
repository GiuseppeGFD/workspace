<div class="container">
    <div class="panel">
        <div class="cabecera-pagina">
            <h1>Lista de resultados</h1>
            <a class="btn btn-primary" href="<?= base_url() ?>resultado/c"><span class="icono icono-mas"
                    aria-hidden="true"></span> Crear</a>
        </div>
        <?php if (count($resultados) == 0): ?>
            <p class="vacio">Todavía no hay resultados. Pulsa «Crear» para añadir el primero.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table tabla-datos">
                    <thead>
                        <tr>
                            <th>Jornada</th>
                            <th>Local</th>
                            <th>Visitante</th>
                            <th>Resultado</th>
                            <th class="col-accion">Editar</th>
                            <th class="col-accion">Borrar</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($resultados as $r): ?>
                            <tr>
                                <td><span class="etiqueta"><?= $r->jornada->numero ?></span></td>
                                <td><?= $r->fetchAs('equipo')->local->nombre ?></td>
                                <td><?= $r->fetchAs('equipo')->visitante->nombre ?></td>
                                <td><strong><?= $r->gl ?> - <?= $r->gv ?></strong></td>
                                <td class="col-accion">
                                    <form action="<?= base_url() ?>resultado/u" method="get">
                                        <input type="hidden" name="id" value="<?= $r->id ?>" />
                                        <button type="submit" class="btn-icono" title="Editar" aria-label="Editar">
                                            <span class="icono icono-editar" aria-hidden="true"></span>
                                        </button>
                                    </form>
                                </td>
                                <td class="col-accion">
                                    <form action="<?= base_url() ?>resultado/dPost" method="post"
                                        onsubmit="return confirm('¿Seguro que quieres borrarlo?')">
                                        <input type="hidden" name="id" value="<?= $r->id ?>" />
                                        <button type="submit" class="btn-icono peligro" title="Borrar" aria-label="Borrar">
                                            <span class="icono icono-borrar" aria-hidden="true"></span>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
