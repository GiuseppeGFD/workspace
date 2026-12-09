<nav class="navbar navbar-expand navbar-dark app-nav mb-4">
	<div class="container">
		<a class="navbar-brand" href="<?= base_url() ?>">
			<span class="icono icono-casa" role="img" aria-label="INICIO"></span>
			PAP 2026
		</a>

		<ul class="navbar-nav me-auto">
			<li class="nav-item dropdown">
				<a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#" role="button"
					aria-expanded="false">
					Liga
				</a>
				<ul class="dropdown-menu">
					<li><a class="dropdown-item" href="<?= base_url() ?>equipo/r">Equipos</a></li>
					<li><a class="dropdown-item" href="<?= base_url() ?>jornada/r">Jornadas</a></li>
					<li><a class="dropdown-item" href="<?= base_url() ?>resultado/r">Resultados</a></li>
				</ul>
			</li>
			<li class="nav-item dropdown">
				<a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#" role="button"
					aria-expanded="false">
					Elementos
				</a>
				<ul class="dropdown-menu">
					<li><a class="dropdown-item" href="<?= base_url() ?>pais/r">Países</a></li>
					<li><a class="dropdown-item" href="<?= base_url() ?>aficion/r">Aficiones</a></li>
					<li><a class="dropdown-item" href="<?= base_url() ?>persona/r">Personas</a></li>
				</ul>
			</li>
		</ul>
		<!--
		<div class="ms-auto">
			<?php if (!isset($_header['persona'])): ?>
				<a class="nav-link d-inline" href="<?= base_url() ?>persona/login">LOGIN</a>
				<a class="nav-link d-inline" href="<?= base_url() ?>persona/c">REGISTRO</a>
			<?php else: ?>
				<span class="text-white">Hola <?= $_header['persona']->nombre ?></span>
				<a class="nav-link d-inline" href="<?= base_url() ?>persona/logout">LOGOUT</a>
			<?php endif; ?>
		</div>
		-->
	</div>
</nav>
