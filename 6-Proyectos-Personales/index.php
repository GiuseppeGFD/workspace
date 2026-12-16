<?php
// Portada de proyectos personales: lista cada carpeta que tenga un app.json.
$apps = [];
foreach (glob(__DIR__ . '/*/app.json') ?: [] as $manifest) {
    $m = json_decode((string) file_get_contents($manifest), true) ?: [];
    $slug = basename(dirname($manifest));
    $apps[] = ['slug' => $slug, 'name' => $m['name'] ?? $slug, 'description' => $m['description'] ?? ''];
}
usort($apps, fn($a, $b) => strcasecmp($a['name'], $b['name']));
function h($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Proyectos personales</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Familjen+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root { --desk:#e3e8ee; --sheet:#fbfbfa; --ink:#141b26; --muted:#566277; --line:#c9d1db; --accent:#2c3fd6; --accent-soft:#e6e9fb; }
    *, *::before, *::after { box-sizing: border-box; }
    html { background: var(--desk); }
    body { margin:0; min-height:100vh; color:var(--ink); font:16px/1.5 "Familjen Grotesk", system-ui, -apple-system, sans-serif; padding:3rem clamp(1rem,4vw,3rem) 4rem; }
    header, main { max-width: 820px; margin: 0 auto; }
    .back { color: var(--accent); text-underline-offset: 3px; }
    h1 { margin:.75rem 0 0; font-size:clamp(2.4rem,6vw,4rem); line-height:1; letter-spacing:-.03em; font-weight:700; }
    header p { margin:.75rem 0 2rem; color:var(--muted); }
    .apps { list-style:none; margin:0; padding:0; display:grid; gap:.75rem; }
    .apps a { display:grid; grid-template-columns:1fr auto; gap:.15rem 1rem; align-items:center; padding:1.1rem 1.25rem; background:var(--sheet); border:1px solid var(--line); border-radius:10px; color:inherit; text-decoration:none; transition:border-color .15s, background .15s; }
    .apps a:hover { border-color:var(--accent); background:var(--accent-soft); }
    .apps a:focus-visible, .back:focus-visible { outline:3px solid var(--accent); outline-offset:2px; }
    .name { font-size:1.25rem; font-weight:600; }
    .desc { grid-column:1; color:var(--muted); }
    .go { grid-row:1 / span 2; grid-column:2; color:var(--accent); font-weight:600; }
    .empty { color:var(--muted); }
    @media (prefers-reduced-motion: reduce) { * { transition:none !important; } }
  </style>
</head>
<body>
  <header>
    <a class="back" href="/workspace/">Workspace</a>
    <h1>Proyectos personales</h1>
    <p>Apps web que construyo por mi cuenta. Funcionan en este Mac, sin servidor extra.</p>
  </header>
  <main>
    <?php if (!$apps): ?>
      <p class="empty">No hay apps todavía. Crea una carpeta con un <code>app.json</code> y un <code>index.html</code>.</p>
    <?php else: ?>
      <ul class="apps">
        <?php foreach ($apps as $a): ?>
          <li><a href="<?= h(rawurlencode($a['slug'])) ?>/">
            <span class="name"><?= h($a['name']) ?></span>
            <span class="desc"><?= h($a['description']) ?></span>
            <span class="go">Abrir</span>
          </a></li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </main>
</body>
</html>
