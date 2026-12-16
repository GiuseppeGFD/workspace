<?php
// Crea un CRUD nuevo a partir de _Bean (el ritual de renombrar, automatico).
//
// Uso (desde la carpeta del proyecto, la que tiene "application"):
//     php nuevo_crud.php Pais
//     php nuevo_crud.php Aficion aficiones        (2o argumento = plural, opcional)
//
// Hace: copia controlador, modelo y vistas de _Bean con el nombre nuevo,
// y anade el enlace en views/_t/nav.php y la tarjeta en views/home/landing.php.

if (PHP_SAPI !== 'cli') { exit("Ejecutalo desde la terminal: php nuevo_crud.php Nombre\n"); }

$nombre = $argv[1] ?? '';
if (!preg_match('/^[A-Za-z][A-Za-z0-9]*$/', $nombre)) {
    exit("Uso: php nuevo_crud.php Nombre [plural]\n  Ejemplo: php nuevo_crud.php Pais\n");
}
$Nombre = ucfirst(strtolower($nombre));        // Pais
$nombre = strtolower($nombre);                 // pais
if (isset($argv[2])) {
    $plural = strtolower($argv[2]);
} else {
    $plural = $nombre . (preg_match('/[aeiou]$/', $nombre) ? 's' : 'es');
}
$Plural = ucfirst($plural);                    // Paises

$raiz = is_dir(__DIR__ . '/application') ? __DIR__ : getcwd();   // donde esta el script, o donde ejecutas
$app = $raiz . '/application';
if (!is_dir($app)) { exit("No encuentro la carpeta 'application'. Ejecuta el script desde la raiz del proyecto.\n"); }
if ($nombre === 'bean') { exit("'bean' es el nombre de la plantilla; elige otro.\n"); }

// El orden importa: primero lo mas largo.
function renombrar($t, $Nombre, $nombre, $plural, $Plural) {
    $t = str_replace('_Beans', $Plural, $t);
    $t = str_replace('_Bean',  $Nombre, $t);
    $t = str_replace('_beans', $plural, $t);
    $t = str_replace('_bean',  $nombre, $t);
    $t = str_replace("'bean'", "'$nombre'", $t);
    return $t;
}

$origen = [
    'controllers/_Bean.php'       => "controllers/$Nombre.php",
    'models/_Bean_model.php'      => "models/{$Nombre}_model.php",
    'views/_bean/c.php'           => "views/$nombre/c.php",
    'views/_bean/r.php'           => "views/$nombre/r.php",
    'views/_bean/u.php'           => "views/$nombre/u.php",
];

foreach ($origen as $src => $dst) {
    if (!is_file("$app/$src")) { exit("Falta $src en la plantilla.\n"); }
    if (file_exists("$app/$dst")) { exit("Ya existe $dst. No toco nada.\n"); }
}

foreach ($origen as $src => $dst) {
    $contenido = renombrar(file_get_contents("$app/$src"), $Nombre, $nombre, $plural, $Plural);
    if (!is_dir(dirname("$app/$dst"))) { mkdir(dirname("$app/$dst"), 0777, true); }
    file_put_contents("$app/$dst", $contenido);
    echo "creado   application/$dst\n";
}

// ---- nav.php: una linea mas en el menu ----
$nav = "$app/views/_t/nav.php";
$linea = "\t\t\t\t\t<li><a class=\"dropdown-item\" href=\"<?= base_url() ?>$nombre/r\">$Plural</a></li>\n";
if (is_file($nav)) {
    $t = file_get_contents($nav);
    $t = preg_replace('/^[ \t]*<li><a class="dropdown-item" href="<\?= base_url\(\) \?>_bean\/r">.*<\/a><\/li>\R/m', '', $t); // quita el de ejemplo
    $pos = strpos($t, '<!-- una l');
    if ($pos !== false) {
        $ini = strrpos(substr($t, 0, $pos), "\n") + 1;
        $t = substr($t, 0, $ini) . $linea . substr($t, $ini);
        file_put_contents($nav, $t);
        echo "anadido  enlace en views/_t/nav.php\n";
    } else {
        echo "AVISO: no encontre el sitio en nav.php. Pega tu a mano:\n$linea";
    }
}

// ---- landing.php: una tarjeta mas ----
$land = "$app/views/home/landing.php";
$tarjeta = "        <div class=\"col-12 col-md-4\">\n"
         . "            <a class=\"tarjeta-enlace\" href=\"<?= base_url() ?>$nombre\">\n"
         . "                <strong>$Plural</strong><span>Gestionar $plural</span>\n"
         . "            </a>\n"
         . "        </div>\n";
if (is_file($land)) {
    $t = file_get_contents($land);
    $t = preg_replace('/^[ \t]*<div class="col-12 col-md-4">\R[ \t]*<a class="tarjeta-enlace" href="<\?= base_url\(\) \?>_bean">.*?<\/div>\R/ms', '', $t); // quita la de ejemplo
    $pos = strpos($t, '<!-- una tarjeta');
    if ($pos !== false) {
        $ini = strrpos(substr($t, 0, $pos), "\n") + 1;
        $t = substr($t, 0, $ini) . $tarjeta . substr($t, $ini);
        file_put_contents($land, $t);
        echo "anadido  tarjeta en views/home/landing.php\n";
    } else {
        echo "AVISO: no encontre el sitio en landing.php. Pega tu a mano:\n$tarjeta";
    }
}

echo "\nListo. Abre: /$nombre/r\n";
