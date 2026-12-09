<div class="container">
    <div class="panel">
        <div class="cabecera-pagina">
            <h1>Lista de _beans</h1>
            <a class="btn btn-primary" href="<?= base_url() ?>_bean/c">+ Crear</a>
        </div>
        <?php if (count($_beans) == 0): ?>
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
                        <?php foreach ($_beans as $_bean): ?>
                            <tr>
                                <td><?= $_bean->nombre ?></td>
                                <td class="col-accion">
                                    <form action="<?= base_url() ?>_bean/u" method="get">
                                        <input type="hidden" name="id" value="<?= $_bean->id ?>" />
                                        <button type="submit" class="btn-icono" title="Editar">
                                            <img src="<?= base_url() ?>assets/img/icons/edit.png" alt="Editar" />
                                        </button>
                                    </form>
                                </td>
                                <td class="col-accion">
                                    <form action="<?= base_url() ?>_bean/dPost" method="post"
                                        onsubmit="return confirm('¿Seguro que quieres borrarlo?')">
                                        <input type="hidden" name="id" value="<?= $_bean->id ?>" />
                                        <button type="submit" class="btn-icono peligro" title="Borrar">
                                            <img src="<?= base_url() ?>assets/img/icons/trash.png" alt="Borrar" />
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
