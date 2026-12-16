<?php
// GENERADOR DE EXAMEN (CodeIgniter 3 + RedBean)
// 1) Rellena  examen.php  con las entidades del enunciado.
// 2) Desde la raiz del proyecto (donde esta "application"):   php generar.php
// Genera controlador, modelo y vistas (crear, listar, editar, borrar) de cada entidad,
// ademas de la home page y el menu. Si un fichero ya existe NO lo pisa (usa --forzar).

if (PHP_SAPI !== 'cli') { exit("Ejecutalo desde la terminal: php generar.php\n"); }
$forzar = in_array('--forzar', $argv);
$raiz = is_dir(__DIR__ . '/application') ? __DIR__ : getcwd();
$app = $raiz . '/application';
if (!is_dir($app)) { exit("No encuentro 'application'. Ejecuta el script en la raiz del proyecto.\n"); }
$fichSpec = is_file(__DIR__ . '/examen.php') ? __DIR__ . '/examen.php' : $raiz . '/examen.php';
if (!is_file($fichSpec)) { exit("Falta el fichero examen.php\n"); }
$spec = require $fichSpec;

// ---------- 1. Normalizar la descripcion ----------
function partes($t) {            // "fecha | Fecha de inicio"  ->  ['fecha', 'Fecha de inicio']
    $p = explode('|', $t, 2);
    return [trim($p[0]), isset($p[1]) && trim($p[1]) !== '' ? trim($p[1]) : null];
}
$HOME = $spec['_home'] ?? [];
unset($spec['_home']);
$E = [];
foreach ($spec as $k => $e) {
    $k = strtolower($k);
    $campos = [];
    $lab = [];
    foreach (($e['campos'] ?? []) as $c => $t) {
        list($t, $lb) = partes($t);
        $lab[$c] = $lb ?? ucfirst($c);
        $tk = preg_split('/\s+/', trim($t));
        $campos[$c] = [
            'tipo'  => in_array('entero', $tk) ? 'entero' : (in_array('fecha', $tk) ? 'fecha' : 'texto'),
            'unico' => in_array('unico', $tk),
            'min'   => 0,
        ];
        foreach ($tk as $x) { if (strpos($x, 'min=') === 0) { $campos[$c]['min'] = (int)substr($x, 4); } }
    }
    $E[$k] = [
        'k' => $k, 'C' => ucfirst($k),
        'titulo' => $e['titulo'] ?? ucfirst($k),
        'plural' => $e['plural'] ?? ($k . (preg_match('/[aeiou]$/', $k) ? 's' : 'es')),
        'campos' => $campos,
        'uno'    => [],
        'muchos' => [],
        'lab'    => $lab,
        'columnas' => $e['columnas'] ?? null,
        'acciones' => $e['acciones'] ?? ['listar', 'crear'],
        'enlaces' => $e['enlaces'] ?? [],
        'listar' => $e['listar'] ?? null,
        'etiqueta' => $e['etiqueta'] ?? null,
    ];
}
foreach ($spec as $k => $e0) {
    $k = strtolower($k);
    foreach (['uno', 'muchos'] as $tipo) {
        foreach (($e0[$tipo] ?? []) as $a => $t) {
            list($t, $lb) = partes($t);
            $a = strtolower($a);
            $E[$k][$tipo][$a] = strtolower($t);
            $E[$k]['lab'][$a] = $lb ?? ucfirst($a);
        }
    }
}
foreach ($E as $k => &$e) { if (!$e['etiqueta']) { $e['etiqueta'] = $e['campos'] ? array_key_first($e['campos']) : 'id'; } }
unset($e);
foreach ($E as $k => $e) {
    foreach (array_merge($e['uno'], $e['muchos']) as $a => $dest) {
        if (!isset($E[strtolower($dest)])) { exit("Error: '$k' apunta a '$dest' que no esta definido en examen.php\n"); }
    }
}

function ucf($s) { return ucfirst($s); }
function plantilla($t, $v) { $r = []; foreach ($v as $a => $b) { $r['{{' . $a . '}}'] = $b; } return strtr($t, $r); }

// ---------- 2. Piezas de codigo ----------
function validacion($e) {
    $s = '';
    foreach ($e['campos'] as $c => $f) {
        $s .= "        // campo $c\n";
        $s .= "        \$x = trim((string)(isset(\$d['$c']) ? \$d['$c'] : ''));\n";
        $s .= "        if (\$x === '') {\n            throw new Exception(\"El campo $c no puede estar vacío\");\n        }\n";
        if ($f['tipo'] == 'entero') {
            $m = $f['min'];
            $s .= "        if (!ctype_digit(\$x) || (int)\$x < $m) {\n            throw new Exception(\"El campo $c debe ser un número entero mayor o igual que $m\");\n        }\n";
            $s .= "        \$v['$c'] = (int)\$x;\n";
        } elseif ($f['tipo'] == 'fecha') {
            $s .= "        \$f = DateTime::createFromFormat('Y-m-d', \$x);\n";
            $s .= "        if (!\$f || \$f->format('Y-m-d') !== \$x) {\n            throw new Exception(\"El campo $c no es una fecha válida\");\n        }\n";
            $s .= "        \$v['$c'] = \$x;\n";
        } else {
            $s .= "        \$v['$c'] = \$x;\n";
        }
        if ($f['unico']) {
            $s .= "        if (R::findOne('{$e['k']}', '$c=:v AND id<>:id', [':v' => \$v['$c'], ':id' => \$id]) != null) {\n";
            $s .= "            throw new Exception(\"Ya existe un registro de {$e['k']} con $c \" . \$v['$c']);\n        }\n";
        }
    }
    foreach ($e['uno'] as $a => $dest) {
        $s .= "        // relación $a -> $dest\n";
        $s .= "        \$v['$a'] = R::load('$dest', (int)(isset(\$d['$a']) ? \$d['$a'] : 0));\n";
        $s .= "        if (\$v['$a']->id == 0) {\n            throw new Exception(\"El valor elegido para $a no existe\");\n        }\n";
    }
    foreach ($e['muchos'] as $l => $dest) {
        $s .= "        // relación muchos $l -> $dest\n";
        $s .= "        \$v['$l'] = [];\n";
        $s .= "        \$ids = isset(\$d['$l']) && is_array(\$d['$l']) ? \$d['$l'] : [];\n";
        $s .= "        foreach (\$ids as \$i) {\n            \$o = R::load('$dest', (int)\$i);\n            if (\$o->id != 0) {\n                \$v['$l'][] = \$o;\n            }\n        }\n";
    }
    return $s;
}
function guardar($e) {
    $k = $e['k'];
    $s = '';
    foreach ($e['campos'] as $c => $f) { $s .= "        \$b->$c = \$v['$c'];\n"; }
    foreach ($e['uno'] as $a => $dest) { $s .= "        \$b->$a = \$v['$a'];\n"; }
    $s .= "        R::store(\$b);\n";
    if ($e['muchos']) {
        $s .= "        // Los vínculos se crean con un padre recién cargado: así RedBean no vuelve a guardar los viejos\n";
        $s .= "        \$p = R::load('$k', \$b->id);\n";
    }
    foreach ($e['muchos'] as $l => $dest) {
        $L = ucf($l);
        $s .= "        // $l: borramos los vínculos antiguos y creamos los nuevos\n";
        $s .= "        R::trashAll(\$b->own{$L}List);\n";
        $s .= "        foreach (\$v['$l'] as \$o) {\n            \$n = R::dispense('$l');\n            \$n->$k = \$p;\n            \$n->$dest = \$o;\n            R::store(\$n);\n        }\n";
    }
    return $s;
}
function borrado($e, $E) {
    $k = $e['k'];
    $s = '';
    foreach ($E as $o) {
        foreach ($o['uno'] as $a => $dest) {
            if ($dest == $k) {
                $s .= "        if (R::count('{$o['k']}', '{$a}_id=:id', [':id' => \$id]) > 0) {\n";
                $s .= "            throw new Exception(\"No se puede borrar: hay registros de {$o['k']} que lo usan\");\n        }\n";
            }
        }
    }
    foreach ($e['muchos'] as $l => $dest) { $s .= "        R::trashAll(\$b->own" . ucf($l) . "List);\n"; }
    return $s;
}
// celda que muestra el valor de una relacion
function celdaUno($e, $a, $dest, $E, $var) {
    $et = $E[$dest]['etiqueta'];
    return "<?php \$x = $var->fetchAs('$dest')->$a; ?>\n<?= \$x != null ? \$x->$et : '-' ?>";
}
function celdaMuchos($e, $l, $dest, $E, $var) {
    $et = $E[$dest]['etiqueta'];
    return "<?php foreach ($var->own" . ucf($l) . "List as \$n): ?>\n<?php \$x = \$n->fetchAs('$dest')->$dest; ?>\n<?= \$x != null ? \$x->$et . ' ' : '' ?>\n<?php endforeach; ?>";
}
function columnasLectura($e, $E, $var, $conAcciones) {
    $th = ''; $td = '';
    foreach ($e['campos'] as $c => $f) { $th .= "                            <th>" . $e['lab'][$c] . "</th>\n"; $td .= "                                <td><?= {$var}->$c ?></td>\n"; }
    foreach ($e['uno'] as $a => $dest) {
        $th .= "                            <th>" . $e['lab'][$a] . "</th>\n";
        $td .= "                                <td><?php \$x = {$var}->fetchAs('$dest')->$a; ?><?= \$x != null ? \$x->{$E[$dest]['etiqueta']} : '-' ?></td>\n";
    }
    foreach ($e['muchos'] as $l => $dest) {
        $th .= "                            <th>" . $e['lab'][$l] . "</th>\n";
        $td .= "                                <td><?php foreach ({$var}->own" . ucf($l) . "List as \$n): ?><?php \$x = \$n->fetchAs('$dest')->$dest; ?><?= \$x != null ? \$x->{$E[$dest]['etiqueta']} . ' ' : '' ?><?php endforeach; ?></td>\n";
    }
    if ($conAcciones) {
        foreach ($e['enlaces'] as $texto => $url) {
            $u = preg_replace_callback('/\{(\w+)\}/', function ($m) use ($var) { return "<?= urlencode({$var}->{$m[1]}) ?>"; }, $url);
            $th .= "                            <th class=\"col-accion\">$texto</th>\n";
            $td .= "                                <td class=\"col-accion\"><a class=\"btn-icono d-inline-block\" href=\"<?= base_url() ?>$u\" title=\"$texto\" aria-label=\"$texto\"><span class=\"icono icono-ver\" aria-hidden=\"true\"></span></a></td>\n";
        }
    }
    return [$th, $td];
}
function columnasPersonalizadas($e, $E, $var) {
    $th = ''; $td = '';
    foreach ($e['columnas'] as $cab => $formato) {
        $th .= "                            <th>$cab</th>\n";
        $celda = preg_replace_callback('/\{(\w+)\}/', function ($m) use ($e, $E, $var) {
            $n = $m[1];
            if (isset($e['uno'][$n])) {
                $d = $e['uno'][$n];
                return "<?= (\$x = {$var}->fetchAs('$d')->$n) != null ? \$x->{$E[$d]['etiqueta']} : '-' ?>";
            }
            return "<?= {$var}->$n ?>";
        }, $formato);
        $td .= "                                <td>$celda</td>\n";
    }
    return [$th, $td];
}
function formulario($e, $E, $edit) {
    $k = $e['k'];
    $b = '$' . $k;
    $s = '';
    if ($edit) { $s .= "            <input type=\"hidden\" name=\"id\" value=\"<?= {$b}->id ?>\" />\n"; }
    foreach ($e['campos'] as $c => $f) {
        $val = $edit ? " value=\"<?= {$b}->$c ?>\"" : '';
        $tipo = $f['tipo'] == 'fecha' ? 'date' : 'text';
        $s .= "            <div class=\"mb-3\">\n                <label class=\"form-label\" for=\"id-$c\">" . $e['lab'][$c] . "</label>\n";
        $s .= "                <input class=\"form-control\" id=\"id-$c\" type=\"$tipo\" name=\"$c\"$val required=\"required\" />\n            </div>\n";
    }
    foreach ($e['uno'] as $a => $dest) {
        $et = $E[$dest]['etiqueta'];
        $sel = $edit ? " <?= \$o->id == {$b}->{$a}_id ? 'selected=\"selected\"' : '' ?>" : '';
        $s .= "            <div class=\"mb-3\">\n                <label class=\"form-label\" for=\"id-$a\">" . $e['lab'][$a] . "</label>\n";
        $s .= "                <select class=\"form-select\" id=\"id-$a\" name=\"$a\">\n";
        $s .= "                    <?php foreach (\$opc_$a as \$o): ?>\n                        <option value=\"<?= \$o->id ?>\"$sel><?= \$o->$et ?></option>\n                    <?php endforeach; ?>\n                </select>\n            </div>\n";
    }
    foreach ($e['muchos'] as $l => $dest) {
        $et = $E[$dest]['etiqueta'];
        $s .= "            <fieldset class=\"mb-3\">\n                <legend class=\"form-label\">" . $e['lab'][$l] . "</legend>\n";
        if ($edit) {
            $s .= "                <?php \$marcados = []; foreach ({$b}->own" . ucf($l) . "List as \$n) { \$marcados[] = \$n->{$dest}_id; } ?>\n";
        }
        $chk = $edit ? " <?= in_array(\$o->id, \$marcados) ? 'checked=\"checked\"' : '' ?>" : '';
        $s .= "                <?php foreach (\$opc_$l as \$o): ?>\n                    <div class=\"form-check form-check-inline\">\n";
        $s .= "                        <input class=\"form-check-input\" type=\"checkbox\" id=\"$l-<?= \$o->id ?>\" name=\"{$l}[]\" value=\"<?= \$o->id ?>\"$chk />\n";
        $s .= "                        <label class=\"form-check-label\" for=\"$l-<?= \$o->id ?>\"><?= \$o->$et ?></label>\n                    </div>\n                <?php endforeach; ?>\n            </fieldset>\n";
    }
    return $s;
}
function datosOpciones($e) {
    $s = ''; $mods = [];
    foreach (array_merge($e['uno'], $e['muchos']) as $a => $dest) {
        $mods[$dest] = true;
    }
    foreach (array_keys($mods) as $m) { $s .= "        \$this->load->model('" . ucf($m) . "_model');\n"; }
    foreach (array_merge($e['uno'], $e['muchos']) as $a => $dest) { $s .= "        \$data['opc_$a'] = \$this->" . ucf($dest) . "_model->r();\n"; }
    return $s;
}

// ---------- 3. Plantillas ----------
$T_CTRL = <<<'PHPX'
<?php
class {{C}} extends CI_Controller
{
    function index()
    {
        $this->r();
    }

    function c()
    {
        $data = [];
{{OPC}}        frame($this, '{{k}}/c', $data);
    }

    function cPost()
    {
        $this->load->model('{{C}}_model');
        try {
            $this->{{C}}_model->c($_POST);
            header('Location:' . base_url() . '{{k}}/r');
        } catch (Exception $e) {
            prg($e->getMessage(), '{{k}}/c');
        }
    }

    function r()
    {
        $this->load->model('{{C}}_model');
        $data['{{plural}}'] = $this->{{C}}_model->r();
        frame($this, '{{k}}/r', $data);
    }

    function dPost()
    {
        $id = isset($_POST['id']) ? $_POST['id'] : null;
        $this->load->model('{{C}}_model');
        try {
            $this->{{C}}_model->d($id);
            header('Location:' . base_url() . '{{k}}/r');
        } catch (Exception $e) {
            prg($e->getMessage(), '{{k}}/r');
        }
    }

    function u()
    {
        $id = isset($_GET['id']) ? $_GET['id'] : null;
        $this->load->model('{{C}}_model');
        try {
            $data['{{k}}'] = $this->{{C}}_model->getById($id);
{{OPC}}            frame($this, '{{k}}/u', $data);
        } catch (Exception $e) {
            prg($e->getMessage(), '{{k}}/r');
        }
    }

    function uPost()
    {
        $id = isset($_POST['id']) ? $_POST['id'] : null;
        $this->load->model('{{C}}_model');
        try {
            $this->{{C}}_model->u($id, $_POST);
            header('Location:' . base_url() . '{{k}}/r');
        } catch (Exception $e) {
            prg($e->getMessage(), '{{k}}/u?id=' . $id);
        }
    }
{{LISTAR}}
}
?>
PHPX;
$T_LISTAR = <<<'PHPX'

    // {{k}}/listar?{{param}}=valor  -> muestra los {{plural}} de un/a {{por}}
    function listar()
    {
        $valor = isset($_GET['{{param}}']) ? $_GET['{{param}}'] : null;
        $this->load->model('{{C}}_model');
        try {
            $r = $this->{{C}}_model->listarPor($valor);
            $data['padre'] = $r['padre'];
            $data['{{plural}}'] = $r['lista'];
            frame($this, '{{k}}/listar', $data);
        } catch (Exception $e) {
            prg($e->getMessage(), '{{k}}/r');
        }
    }
PHPX;
$T_MODEL = <<<'PHPX'
<?php
class {{C}}_model extends CI_Model
{
    // Comprueba los datos y devuelve los valores limpios. Si algo falla: Exception
    private function validar($d, $id)
    {
        $v = [];
{{VALIDAR}}        return $v;
    }

    public function c($d)
    {
        $v = $this->validar($d, 0);
        $b = R::dispense('{{k}}');
{{GUARDAR}}    }

    public function r()
    {
        return R::findAll('{{k}}', 'ORDER BY id');
    }

    public function getById($id)
    {
        if ($id == null) {
            throw new Exception("El id de {{k}} no puede ser nulo");
        }
        $b = R::load('{{k}}', $id);
        if ($b->id == 0) {
            throw new Exception("El {{k}} de id $id no existe");
        }
        return $b;
    }

    public function u($id, $d)
    {
        $b = $this->getById($id);
        $v = $this->validar($d, $b->id);
{{GUARDAR}}    }

    public function d($id)
    {
        $b = $this->getById($id);
{{BORRAR}}        R::trash($b);
    }
{{LISTARPOR}}}
?>
PHPX;
$T_LISTARPOR = <<<'PHPX'

    // Busca el/la {{por}} cuyo {{et}} sea $valor y devuelve sus {{plural}}
    public function listarPor($valor)
    {
        if ($valor === null || $valor === '') {
            throw new Exception("Falta el parámetro {{param}}");
        }
        $padre = R::findOne('{{dest}}', '{{et}}=:v', [':v' => $valor]);
        if ($padre == null) {
            throw new Exception("El/la {{dest}} $valor no existe");
        }
        $lista = R::find('{{k}}', '{{por}}_id=:id ORDER BY id', [':id' => $padre->id]);
        return ['padre' => $padre, 'lista' => $lista];
    }
PHPX;
$T_VC = <<<'PHPX'
<div class="container">
    <div class="panel panel-estrecho">
        <h1 class="h3 mb-4">Crear {{k}}</h1>
        <form action="<?= base_url() ?>{{k}}/cPost" method="post">
{{FORM}}            <div class="acciones-form">
                <button type="submit" class="btn btn-primary">Guardar</button>
                <a class="btn btn-secundario" href="<?= base_url() ?>{{k}}/r">Cancelar</a>
            </div>
        </form>
    </div>
</div>
PHPX;
$T_VU = <<<'PHPX'
<div class="container">
    <div class="panel panel-estrecho">
        <h1 class="h3 mb-4">Editar {{k}}</h1>
        <form action="<?= base_url() ?>{{k}}/uPost" method="post">
{{FORM}}            <div class="acciones-form">
                <button type="submit" class="btn btn-primary">Guardar cambios</button>
                <a class="btn btn-secundario" href="<?= base_url() ?>{{k}}/r">Cancelar</a>
            </div>
        </form>
    </div>
</div>
PHPX;
$T_VR = <<<'PHPX'
<div class="container">
    <div class="panel">
        <div class="cabecera-pagina">
            <h1>Lista de {{plural}}</h1>
            <span>
                <a class="btn btn-primary" href="<?= base_url() ?>{{k}}/c"><span class="icono icono-mas" aria-hidden="true"></span> Crear</a>
                <a class="btn btn-secundario" href="<?= base_url() ?>">Volver</a>
            </span>
        </div>
        <?php if (count(${{plural}}) == 0): ?>
            <p class="vacio">Todavía no hay registros. Pulsa «Crear» para añadir el primero.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table tabla-datos">
                    <thead>
                        <tr>
{{TH}}                            <th class="col-accion">Editar</th>
                            <th class="col-accion">Borrar</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach (${{plural}} as ${{k}}): ?>
                            <tr>
{{TD}}                                <td class="col-accion">
                                    <form action="<?= base_url() ?>{{k}}/u" method="get">
                                        <input type="hidden" name="id" value="<?= ${{k}}->id ?>" />
                                        <button type="submit" class="btn-icono" title="Editar" aria-label="Editar">
                                            <span class="icono icono-editar" aria-hidden="true"></span>
                                        </button>
                                    </form>
                                </td>
                                <td class="col-accion">
                                    <form action="<?= base_url() ?>{{k}}/dPost" method="post"
                                        onsubmit="return confirm('¿Seguro que quieres borrarlo?')">
                                        <input type="hidden" name="id" value="<?= ${{k}}->id ?>" />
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
PHPX;
$T_VL = <<<'PHPX'
<div class="container">
    <div class="panel">
        <div class="cabecera-pagina">
            <h1>{{TITULOPADRE}}</h1>
            <a class="btn btn-secundario" href="<?= base_url() ?>{{por}}/r">Volver</a>
        </div>
        <?php if (count(${{plural}}) == 0): ?>
            <p class="vacio">No hay registros.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table tabla-datos">
                    <thead>
                        <tr>
{{TH}}                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach (${{plural}} as ${{k}}): ?>
                            <tr>
{{TD}}                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
PHPX;

// ---------- 4. Escribir ----------
$hechos = []; $saltados = [];
function escribe($ruta, $texto) {
    global $forzar, $hechos, $saltados, $app;
    $rel = 'application/' . substr($ruta, strlen($app) + 1);
    if (file_exists($ruta) && !$forzar) { $saltados[] = $rel; return; }
    if (!is_dir(dirname($ruta))) { mkdir(dirname($ruta), 0777, true); }
    file_put_contents($ruta, $texto);
    $hechos[] = $rel;
}

foreach ($E as $k => $e) {
    $C = $e['C'];
    $v = ['C' => $C, 'k' => $k, 'plural' => $e['plural']];
    $listar = '';
    $listarPor = '';
    if ($e['listar']) {
        $por = strtolower($e['listar']['por']);
        if (!isset($e['uno'][$por])) { exit("Error: en '$k', listar['por']='$por' debe ser una de sus relaciones 'uno'\n"); }
        $dest = $e['uno'][$por];
        $lv = ['C' => $C, 'k' => $k, 'plural' => $e['plural'], 'param' => $e['listar']['param'], 'por' => $por, 'dest' => $dest, 'et' => $E[$dest]['etiqueta']];
        $listar = plantilla($T_LISTAR, $lv);
        $listarPor = plantilla($T_LISTARPOR, $lv) . "\n";
        list($th, $td) = $e['columnas'] ? columnasPersonalizadas($e, $E, '$' . $k) : columnasLectura($e, $E, '$' . $k, false);
        $tituloL = isset($e['listar']['titulo']) ? preg_replace('/\{padre\}/', '<?= $padre->' . $E[$dest]['etiqueta'] . ' ?>', $e['listar']['titulo']) : $E[$dest]['titulo'] . ' <?= $padre->' . $E[$dest]['etiqueta'] . ' ?>';
        $viewL = plantilla($T_VL, $lv + ['TITULOPADRE' => $tituloL, 'TH' => $th, 'TD' => $td]);
        escribe("$app/views/$k/listar.php", $viewL);
    }
    escribe("$app/controllers/$C.php", plantilla($T_CTRL, $v + ['OPC' => datosOpciones($e) ?: '', 'LISTAR' => $listar]));
    escribe("$app/models/{$C}_model.php", plantilla($T_MODEL, $v + ['VALIDAR' => validacion($e), 'GUARDAR' => guardar($e), 'BORRAR' => borrado($e, $E), 'LISTARPOR' => $listarPor]));
    escribe("$app/views/$k/c.php", plantilla($T_VC, $v + ['FORM' => formulario($e, $E, false)]));
    escribe("$app/views/$k/u.php", plantilla($T_VU, $v + ['FORM' => formulario($e, $E, true)]));
    list($th, $td) = columnasLectura($e, $E, '$' . $k, true);
    escribe("$app/views/$k/r.php", plantilla($T_VR, $v + ['TH' => $th, 'TD' => $td]));
}

// ---------- 5. Home page y menu ----------
$lis = '';
foreach ($E as $k => $e) {
    $enl = [];
    if (in_array('listar', $e['acciones'])) { $enl[] = "<a href=\"<?= base_url() ?>$k/r\">Listar</a>"; }
    if (in_array('crear', $e['acciones'])) { $enl[] = "<a href=\"<?= base_url() ?>$k/c\">Crear</a>"; }
    $lis .= "            <li>{$e['titulo']} ( " . implode(' / ', $enl) . " )</li>\n";
}
$tituloHome = $HOME['titulo'] ?? 'Inicio';
$landing = "<div class=\"container\">\n    <div class=\"panel\">\n        <h1 class=\"portada-titulo mb-3\">$tituloHome</h1>\n        <p><strong>Escoge una opción</strong></p>\n        <ul>\n$lis        </ul>\n    </div>\n</div>\n";
$fl = "$app/views/home/landing.php";
file_put_contents($fl, $landing); $hechos[] = 'application/views/home/landing.php (reescrita)';

$items = '';
foreach ($E as $k => $e) { $items .= "\t\t\t\t\t<li><a class=\"dropdown-item\" href=\"<?= base_url() ?>$k/r\">" . ucf($e['plural']) . "</a></li>\n"; }
$fn = "$app/views/_t/nav.php";
if (is_file($fn)) {
    $t = file_get_contents($fn);
    $n = preg_replace('/(<ul class="dropdown-menu">\R).*?(<\/ul>)/s', '$1' . str_replace('$', '\$', $items) . "\t\t\t\t" . '$2', $t, 1);
    if ($n !== null && $n !== $t) { file_put_contents($fn, $n); $hechos[] = 'application/views/_t/nav.php (menu)'; }
    else { echo "AVISO: no he podido actualizar el menu. Pega a mano:\n$items"; }
}

echo "Creados:\n  " . implode("\n  ", $hechos) . "\n";
if ($saltados) { echo "\nYa existian (no tocados; usa --forzar para rehacerlos):\n  " . implode("\n  ", $saltados) . "\n"; }
echo "\nListo. Arranca el servidor y abre /\n";
