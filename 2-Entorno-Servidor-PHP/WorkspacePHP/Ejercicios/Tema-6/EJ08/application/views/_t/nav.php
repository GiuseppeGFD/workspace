<nav class="navbar navbar-expand navbar-dark app-nav mb-4">
	<div class="container">
		<a class="navbar-brand" href="<?= base_url() ?>">
			<span class="icono icono-casa" role="img" aria-label="INICIO"></span>
			Mi aplicación
		</a>

		<ul class="navbar-nav me-auto">
			<li class="nav-item dropdown">
				<a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#" role="button"
					aria-expanded="false">
					Elementos
				</a>
				<ul class="dropdown-menu">
					<li><a class="dropdown-item" href="<?= base_url() ?>aeropuerto/r">Aeropuertos</a></li>
					<li><a class="dropdown-item" href="<?= base_url() ?>compania/r">Compania</a></li>
					<!-- una línea por cada concepto nuevo:
					<li><a class="dropdown-item" href="<?= base_url() ?>jornada/r">Jornadas</a></li>
					-->
				</ul>
			</li>
		</ul>
	</div>
</nav>