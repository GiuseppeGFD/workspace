<div class="container">
    <div class="panel">
        <div class="cabecera-pagina">
            <h1>Lista de resultados</h1>
            <span>
                <a class="btn btn-primary" href="<?= base_url() ?>resultado/c"><span class="icono icono-mas" aria-hidden="true"></span> Crear</a>
                <a class="btn btn-secundario" href="<?= base_url() ?>">Volver</a>
            </span>
        </div>
        <?php if (count($resultados) == 0): ?>
            <p class="vacio">Todavía no hay registros. Pulsa «Crear» para añadir el primero.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table tabla-datos">
                    <thead>
                        <tr>
                            <th>Goles</th>
                            <th>Goles</th>
                            <th>Jornada num.</th>
                            <th>Equipo local</th>
                            <th>Equipo visitante</th>
                            <th class="col-accion">Editar</th>
                            <th class="col-accion">Borrar</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($resultados as $resultado): ?>
                            <tr>
                                <td><?= $resultado->gl ?></td>
                                <td><?= $resultado->gv ?></td>
                                <td><?php $x = $resultado->fetchAs('jornada')->jornada; ?><?= $x != null ? $x->numero : '-' ?></td>
                                <td><?php $x = $resultado->fetchAs('equipo')->local; ?><?= $x != null ? $x->nombre : '-' ?></td>
                                <td><?php $x = $resultado->fetchAs('equipo')->visitante; ?><?= $x != null ? $x->nombre : '-' ?></td>
                                <td class="col-accion">
                                    <form action="<?= base_url() ?>resultado/u" method="get">
                                        <input type="hidden" name="id" value="<?= $resultado->id ?>" />
                                        <button type="submit" class="btn-icono" title="Editar" aria-label="Editar">
                                            <span class="icono icono-editar" aria-hidden="true"></span>
                                        </button>
                                    </form>
                                </td>
                                <td class="col-accion">
                                    <form action="<?= base_url() ?>resultado/dPost" method="post"
                                        onsubmit="return confirm('¿Seguro que quieres borrarlo?')">
                                        <input type="hidden" name="id" value="<?= $resultado->id ?>" />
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