<header class="container py-3">
  <div class="d-flex justify-content-between align-items-center border-bottom pb-3">
    <a href="<?=base_url()?>" class="text-decoration-none text-dark">
      <span class="fs-4 fw-semibold" style="letter-spacing:-0.5px;">Mi<span class="text-primary">App</span></span>
    </a>
    <div class="small text-secondary">
      <?php if (isset($_header['usuario']['nombre'])): ?>
        <span class="me-2">Hola, <strong class="text-dark"><?= htmlspecialchars($_header['usuario']['nombre']) ?></strong></span>
        <a href="<?=base_url()?>usuario/logout" class="btn btn-sm btn-outline-secondary rounded-pill px-3">Salir</a>
      <?php else: ?>
        <a href="<?=base_url()?>usuario/login" class="btn btn-sm btn-outline-dark rounded-pill px-3">Acceder</a>
      <?php endif; ?>
    </div>
  </div>
</header>
