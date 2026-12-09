<div class="container">
    <div class="panel">
        <div class="cabecera-pagina">
            <h1>Lista de aficiones</h1>
            <a class="btn btn-primary" href="<?= base_url() ?>aficion/c"><span class="icono icono-mas" aria-hidden="true"></span> Crear</a>
        </div>
        <?php if (count($aficiones) == 0): ?>
            <p class="vacio">Todavía no hay registros. Pulsa «Crear» para añadir el primero.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table tabla-datos">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th class="col-accion">Editar</th>
                            <th class="col-accion">Borrar</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($aficiones as $aficion): ?>
                            <tr>
                                <td><?= $aficion->nombre ?></td>
                                <td class="col-accion">
                                    <form action="<?= base_url() ?>aficion/u" method="get">
                                        <input type="hidden" name="id" value="<?= $aficion->id ?>" />
                                        <button type="submit" class="btn-icono" title="Editar" aria-label="Editar">
                                            <span class="icono icono-editar" aria-hidden="true"></span>
                                        </button>
                                    </form>
                                </td>
                                <td class="col-accion">
                                    <form action="<?= base_url() ?>aficion/dPost" method="post"
                                        onsubmit="return confirm('¿Seguro que quieres borrarlo?')">
                                        <input type="hidden" name="id" value="<?= $aficion->id ?>" />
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
