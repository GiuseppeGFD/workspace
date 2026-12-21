<nav class="navbar navbar-expand navbar-dark app-nav mb-4">
	<div class="container">
		<a class="navbar-brand" href="<?= base_url() ?>">
			<span class="icono icono-escuela" role="img" aria-label="INICIO"></span>
			Gestión FP · IES Rey Fernando VI
		</a>

		<ul class="navbar-nav me-auto">
			<li class="nav-item dropdown">
				<a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#" role="button"
					aria-expanded="false">
					Elementos
				</a>
				<ul class="dropdown-menu">
					<li><a class="dropdown-item" href="<?= base_url() ?>_bean/r">_Beans</a></li>
					<li><a class="dropdown-item" href="<?= base_url() ?>alumno/r">Alumno</a></li>
					<li><a class="dropdown-item" href="<?= base_url() ?>grupo/r">Grupo</a></li>
					<li><a class="dropdown-item" href="<?= base_url() ?>modulo/r">Modulo</a></li>

					<!-- una línea por cada concepto nuevo:
					<li><a class="dropdown-item" href="<?= base_url() ?>jornada/r">Jornadas</a></li>
					-->
				</ul>
			</li>
		</ul>
	</div>
</nav>