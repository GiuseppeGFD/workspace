<div class="container">
    <div class="panel">
        <div class="cabecera-pagina">
            <h1>Lista de jornadas</h1>
            <a class="btn btn-primary" href="<?= base_url() ?>jornada/c"><span class="icono icono-mas"
                    aria-hidden="true"></span> Crear</a>
        </div>
        <?php if (count($jornadas) == 0): ?>
            <p class="vacio">Todavía no hay jornadas. Pulsa «Crear» para añadir la primera.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table tabla-datos">
                    <thead>
                        <tr>
                            <th>Jornada</th>
                            <th>Inicio</th>
                            <th>Fin</th>
                            <th class="col-accion">Resultados</th>
                            <th class="col-accion">Editar</th>
                            <th class="col-accion">Borrar</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($jornadas as $jornada): ?>
                            <tr>
                                <td><span class="etiqueta"><?= $jornada->numero ?></span></td>
                                <td><?= $jornada->ini ?></td>
                                <td><?= $jornada->fin ?></td>
                                <td class="col-accion">
                                    <!-- enlace GET: /resultado/listar?j=NUMERO -->
                                    <a class="btn btn-secundario btn-sm"
                                        href="<?= base_url() ?>resultado/listar?j=<?= $jornada->numero ?>">Ver</a>
                                </td>
                                <td class="col-accion">
                                    <form action="<?= base_url() ?>jornada/u" method="get">
                                        <input type="hidden" name="id" value="<?= $jornada->id ?>" />
                                        <button type="submit" class="btn-icono" title="Editar" aria-label="Editar">
                                            <span class="icono icono-editar" aria-hidden="true"></span>
                                        </button>
                                    </form>
                                </td>
                                <td class="col-accion">
                                    <form action="<?= base_url() ?>jornada/dPost" method="post"
                                        onsubmit="return confirm('¿Seguro? Se borrarán también sus resultados')">
                                        <input type="hidden" name="id" value="<?= $jornada->id ?>" />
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
