# CHULETA DEL EXAMEN (CodeIgniter 3 + RedBean)

## 0. Antes de empezar (1 vez)
- Ejercicio nuevo: en la carpeta Tema-6, `./nuevo_ejercicio.sh EJ09` (copia `CI_Plantilla_Examen`). Nunca trabajes dentro de la plantilla.
- `application/config/database.php`: hostname, username, password, `'database' => 'test'`.
- `application/config/routes.php`: `$route['default_controller'] = 'home';`
- `application/config/autoload.php`: `libraries = ['Rb']`, `helper = ['url','frame']`  (ya está).
- Arrancar: `php -S localhost:8000` en la carpeta del proyecto y abrir `http://localhost:8000/` (si algo falla: `base_url` en `config.php`).

## 1. Ritual para un concepto nuevo (ej. Equipo)
Copiar `controllers/_Bean.php`, `models/_Bean_model.php`, carpeta `views/_bean/` y renombrar:
`controllers/Equipo.php`, `models/Equipo_model.php`, `views/equipo/`.
Buscar y reemplazar (con "Match Case", EN ESTE ORDEN):

| Buscar | Reemplazar |
|---|---|
| `_Bean`  | `Equipo`  |
| `_beans` | `equipos` |
| `_bean`  | `equipo`  |
| `'bean'` (con comillas) | `'equipo'`  <- nombre de la TABLA |

Después: enlace en `views/_t/nav.php` y tarjeta en `views/home/landing.php`. Probar `/equipo/r`.
Dar de alta SOLO lo que pide el enunciado; lo demás se puede borrar.

## 2. Reglas MVC
Controlador: coge `$_POST/$_GET`, llama al modelo, `frame()` o `header('Location:...')` / `prg()`. NUNCA `R::`.
Modelo: valida y usa `R::`. NUNCA `$_POST/$_GET/$_SESSION`. Lanza `throw new Exception("...")`.
Vista: HTML + `<?= $x ?>` y `foreach`. Tras un POST SIEMPRE redirigir (PRG).

## 3. RedBean
```php
$b = R::dispense('equipo'); $b->nombre = 'X'; R::store($b);      // crear (columna nueva = automática)
R::load('equipo', $id)            // por id  (si no existe: ->id == 0)
R::findAll('equipo', 'ORDER BY nombre')
R::findOne('equipo', 'nombre=:n', [':n' => $n])      // null si no hay
R::find('persona', 'edad > ?', [18])
R::trash($b);   R::count('equipo');
```
Nombres de bean en minúscula, sin `_` ni mayúsculas.

## 4. Añadir un campo (5 sitios)
vista c.php (input) -> controlador cPost (`$_POST['campo']`) -> modelo c() (`$b->campo = $campo`) ->
lo mismo en u (vista, uPost, u()) -> vista r.php (`<th>` y `<td>`).

## 5. Relación N-1 (con select)
Guardar desde el lado N:  `$persona->pais = R::load('pais', $paisId); R::store($persona);`
Select: el controlador pasa `$data['paises']`;  `<option value="<?= $p->id ?>"><?= $p->nombre ?></option>`
En editar: `<?= $p->id == $persona->pais_id ? 'selected' : '' ?>`
Leer: `$persona->pais->nombre`   |   lado 1: `$pais->ownPersonaList`

## 6. ALIAS (dos relaciones a la misma tabla)
```php
$r->local = $equipoA;  $r->visitante = $equipoB;  $r->jornada = $j;  R::store($r);
$r->fetchAs('equipo')->local->nombre          // OBLIGATORIO fetchAs al leer alias
```
Listar por parámetro GET (por NÚMERO, no id):
```php
$j = R::findOne('jornada', 'numero=:n', [':n' => $_GET['j']]);   // null -> prg('no existe')
foreach ($j->ownResultadoList as $r) { ... }
```

## 7. N-N
`$persona->sharedAficionList[] = $aficion; R::store($persona);`   leer: `foreach ($persona->sharedAficionList as $a)`
Checkboxes: `<input type="checkbox" name="aficiones[]" value="<?= $a->id ?>">`  ->  `$_POST['aficiones']` (array)
Para marcar en editar: `$mias = array_keys($persona->sharedAficionList);`  `in_array($a->id, $mias)`

## 8. Validaciones típicas
```php
if ($x == '')                                  throw new Exception("... vacío");
if (!ctype_digit((string)$n) || $n < 1)        throw new Exception("... entero >= 1");
if (R::findOne('t','campo=:v',[':v'=>$v]))     throw new Exception("... ya existe");       // alta
if (R::findOne('t','campo=:v AND id<>:id',...)) throw new Exception("... ya existe");      // edición
```
No valides de más: haz solo lo que pide el enunciado.

## 9. Estilo
`views/_t/head.php`: `<body class="tema-indigo">`  ->  tema-azul | tema-verde | tema-naranja | tema-rojo | tema-oscuro
Iconos: `<span class="icono icono-editar"></span>` (editar, borrar, mas, casa, volver).

## 10. Errores típicos
Olvidar `'bean'` (con comillas) al reemplazar · `R::` en el controlador · no redirigir tras POST · alias sin `fetchAs` ·
mayúsculas en el nombre del bean · `name=""` del input distinto de la clave de `$_POST` · olvidar nav/routes.
