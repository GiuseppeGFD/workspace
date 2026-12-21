<div class="container">
    <section class="hero">
        <span class="etiqueta">IES Rey Fernando VI</span>
        <h1>Gestión de ciclos de Informática</h1>
        <p>Ciclos, cursos, grupos, alumnos y módulos del departamento de Informática.</p>
    </section>
    <div class="row g-3">
        <div class="col-12 col-md-6 col-lg-4">
            <a class="tarjeta-enlace" href="<?= base_url() ?>_bean">
                <span class="icono-caja"><span class="icono icono-capas" aria-hidden="true"></span></span>
                <strong>_Beans</strong><span class="texto">Gestionar _beans</span>
            </a>
        </div>
        <div class="col-12 col-md-6 col-lg-4">
            <a class="tarjeta-enlace" href="<?= base_url() ?>grupo">
                <span class="icono-caja"><span class="icono icono-capas" aria-hidden="true"></span></span>
                <strong>Grupos</strong><span class="texto">Gestionar grupos</span>
            </a>
        </div>
        <div class="col-12 col-md-6 col-lg-4">
            <a class="tarjeta-enlace" href="<?= base_url() ?>modulo">
                <span class="icono-caja"><span class="icono icono-capas" aria-hidden="true"></span></span>
                <strong>Modulos</strong><span class="texto">Gestionar modulos</span>
            </a>
        </div>
        <div class="row g-3">
            <div class="col-12 col-md-6 col-lg-4">
                <a class="tarjeta-enlace" href="<?= base_url() ?>alumno">
                    <span class="icono-caja"><span class="icono icono-capas" aria-hidden="true"></span></span>
                    <strong>Alumnos</strong><span class="texto">Gestionar alumnos</span>
                </a>
            </div>
            <!-- una tarjeta (col) por cada concepto nuevo. Iconos: capas, libro, grupo, usuario, calendario, escuela, buscar -->
        </div>
    </div>