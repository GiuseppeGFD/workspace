<div class="container">
    <div class="panel">
        <div class="cabecera-pagina">
            <h1>Lista de companias</h1>
            <a class="btn btn-primary" href="<?= base_url() ?>compania/c"><span class="icono icono-mas"
                    aria-hidden="true"></span> Crear</a>
        </div>
        <?php if (count($companias) == 0): ?>
            <p class="vacio">Todavía no hay registros. Pulsa «Crear» para añadir el primero.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table tabla-datos">
                    <thead>
                        <tr>
                            <th>Codigo</th>
                            <th>Nombre</th>
                            <th>Flota</th>
                            <th class="col-accion">ver vuelos</th>
                            <th class="col-accion">Editar</th>
                            <th class="col-accion">Borrar</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($companias as $compania): ?>
                            <tr>
                                <td><?= $compania->codigo ?></td>
                                <td><?= $compania->nombre ?></td>
                                <td><?= $compania->flota ?></td>
                                <td class="col-accion">
                                    <a class="btn-icono d-inline-block"
                                        href="<?= base_url() ?>vuelo/listar?c=<?= $compania->codigo ?>" title="Ver vuelos"
                                        aria-label="Ver vuelos">
                                        <span class="icono icono-ver" aria-hidden="true"></span>
                                    </a>
                                </td>
                                <td class="col-accion">
                                    <form action="<?= base_url() ?>compania/u" method="get">
                                        <input type="hidden" name="id" value="<?= $compania->id ?>" />
                                        <button type="submit" class="btn-icono" title="Editar" aria-label="Editar">
                                            <span class="icono icono-editar" aria-hidden="true"></span>
                                        </button>
                                    </form>
                                </td>
                                <td class="col-accion">
                                    <form action="<?= base_url() ?>compania/dPost" method="post"
                                        onsubmit="return confirm('¿Seguro que quieres borrarlo?')">
                                        <input type="hidden" name="id" value="<?= $compania->id ?>" />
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