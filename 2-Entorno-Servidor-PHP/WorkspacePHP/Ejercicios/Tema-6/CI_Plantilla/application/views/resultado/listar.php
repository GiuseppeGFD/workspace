<?php /* Recibe: $jornada (bean) y $resultados (lista de beans) */ ?>
<div class="container">
    <div class="panel">
        <div class="cabecera-pagina">
            <h1>Resultados de la jornada <?= $jornada->numero ?></h1>
            <a class="btn btn-secundario" href="<?= base_url() ?>jornada/r"><span class="icono icono-volver"
                    aria-hidden="true"></span> Jornadas</a>
        </div>
        <p class="text-secondary">Del <?= $jornada->ini ?> al <?= $jornada->fin ?></p>
        <?php if (count($resultados) == 0): ?>
            <p class="vacio">Esta jornada todavía no tiene resultados.</p>
        <?php else: ?>
            <ul class="list-group list-group-flush">
                <?php foreach ($resultados as $r): ?>
                    <li class="list-group-item bg-transparent">
                        <!-- con ALIAS hay que usar fetchAs('equipo') para leer local y visitante -->
                        <strong><?= $r->fetchAs('equipo')->local->nombre ?></strong> -
                        <strong><?= $r->fetchAs('equipo')->visitante->nombre ?></strong>
                        <span class="etiqueta ms-2"><?= $r->gl ?> - <?= $r->gv ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
</div>
