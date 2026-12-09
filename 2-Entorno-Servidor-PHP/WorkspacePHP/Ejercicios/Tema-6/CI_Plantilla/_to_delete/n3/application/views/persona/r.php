<div class="container">
    <div class="panel">
        <div class="cabecera-pagina">
            <h1>Lista de personas</h1>
            <a class="btn btn-primary" href="<?= base_url() ?>persona/c"><span class="icono icono-mas" aria-hidden="true"></span> Crear</a>
        </div>
        <?php if (count($personas) == 0): ?>
            <p class="vacio">Todavía no hay personas. Pulsa «Crear» para añadir la primera.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table tabla-datos">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Edad</th>
                            <th>Email</th>
                            <th>País</th>
                            <th>Aficiones</th>
                            <th class="col-accion">Editar</th>
                            <th class="col-accion">Borrar</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($personas as $persona): ?>
                            <tr>
                                <td><?= $persona->nombre ?></td>
                                <td><?= $persona->edad ?></td>
                                <td><?= $persona->email ?></td>
                                <td><span class="etiqueta"><?= $persona->pais->nombre ?></span></td>
                                <td>
                                    <?php foreach ($persona->sharedAficionList as $aficion): ?>
                                        <span class="etiqueta"><?= $aficion->nombre ?></span>
                                    <?php endforeach; ?>
                                </td>
                                <td class="col-accion">
                                    <form action="<?= base_url() ?>persona/u" method="get">
                                        <input type="hidden" name="id" value="<?= $persona->id ?>" />
                                        <button type="submit" class="btn-icono" title="Editar" aria-label="Editar">
                                            <span class="icono icono-editar" aria-hidden="true"></span>
                                        </button>
                                    </form>
                                </td>
                                <td class="col-accion">
                                    <form action="<?= base_url() ?>persona/dPost" method="post"
                                        onsubmit="return confirm('¿Seguro que quieres borrarlo?')">
                                        <input type="hidden" name="id" value="<?= $persona->id ?>" />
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
