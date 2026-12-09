# Guía: aprender CodeIgniter + RedBean con la plantilla del profe

Pensada para el examen: te dejan llevar la plantilla y los apuntes, así que lo que hay que dominar es
**saber qué cambiar, dónde y por qué**. Todo el código de esta guía de RedBean está probado.

---

## 1. Mapa de la plantilla (`Tema-6/CI_Plantilla`)

```
application/
  config/routes.php        -> default_controller = 'home'  (la página de inicio)
  config/database.php      -> usuario root, sin contraseña, base de datos "test"
  config/autoload.php      -> carga sola la librería Rb (RedBean) y los helpers url y frame
  libraries/Rb.php         -> conecta RedBean con la BD usando database.php
  third_party/rb/rb.php    -> la librería RedBean en sí
  helpers/frame_helper.php -> frame() pinta cabecera+menú+vista+pie.  prg() redirige con mensaje
  controllers/_Bean.php    -> LA PLANTILLA del controlador   (1 por concepto)
  models/_Bean_model.php   -> LA PLANTILLA del modelo       (1 por concepto)
  views/_bean/c.php r.php u.php -> LAS PLANTILLAS de vistas (crear, listar, editar)
  views/_t/nav.php         -> el menú (aquí añades los enlaces a tus conceptos)
  controllers/Pais.php ... -> EJEMPLO ya renombrado a "pais"
```

**Regla de oro (MVC):**
| Capa | Qué hace | Qué NO hace |
|---|---|---|
| Controlador | coge `$_POST`/`$_GET`, llama al modelo, elige vista o redirige | no lleva `R::` ni SQL |
| Modelo | valida y usa RedBean (`R::`) | no toca `$_POST`, `$_GET`, `$_SESSION` |
| Vista | HTML con pinceladas de PHP | no calcula nada, solo muestra |

---

## 2. El ritual de renombrar (lo que hará el examen)

Quieres un CRUD de **Equipo**. Copia las 5 piezas de `_Bean` y cámbiales el nombre:

| Copia de... | ...a |
|---|---|
| `controllers/_Bean.php` | `controllers/Equipo.php` |
| `models/_Bean_model.php` | `models/Equipo_model.php` |
| `views/_bean/` (carpeta entera) | `views/equipo/` |

Después, **buscar y reemplazar** (VS Code: `Cmd+Shift+H` en la carpeta, o `Cmd+F` + `Cmd+Option+F` en cada fichero),
respetando mayúsculas (activa "Match Case"). Hay 4 formas del nombre, y el orden importa:

| Buscar | Reemplazar por | Dónde aparece |
|---|---|---|
| `_Bean` | `Equipo` | nombre de la clase y del modelo (`class _Bean`, `_Bean_model`) |
| `_beans` | `equipos` | variable de la lista (`$_beans`) |
| `_bean` | `equipo` | rutas de URL, carpeta de vistas, variables (`'_bean/r'`, `$_bean`) |
| `'bean'` | `'equipo'` | **el nombre de la tabla** en RedBean (`R::findAll('bean')`) |

Y por último, dos cosas que no se reemplazan solas:
1. `views/_t/nav.php`: añadir `<li><a class="dropdown-item" href="<?= base_url() ?>equipo/r">Equipos</a></li>`.
2. Si el concepto debe ser la página de inicio: `routes.php` -> `$route['default_controller'] = 'equipo';`.

**Comprobación:** abre `http://localhost:8000/equipo/r` -> debe salir la tabla vacía con el botón Crear.
Si da 404, revisa mayúsculas en nombres de fichero y `base_url` en `config.php`.

> Para ver el resultado ya hecho, mira `Pais` (controlador, modelo y vistas): es `_Bean` renombrado.

---

## 3. Cómo viaja una petición (la película completa)

**Crear:**
`/equipo/c` (GET, muestra el formulario) -> el usuario rellena -> formulario hace POST a `/equipo/cPost`
-> el controlador recoge `$_POST`, llama a `Equipo_model->c(...)` -> el modelo valida y hace `R::store`
-> si todo bien: `header('Location: .../equipo/r')` (redirige al listado) -> si falla: `prg($mensaje, 'equipo/c')`
(redirige a `/info`, que enseña el error con un botón Volver).

**Por qué se redirige siempre tras un POST (patrón PRG):** si no, al recargar la página el navegador
reenvía el formulario y se crea el registro dos veces.

**Listar:** `/equipo/r` -> modelo `r()` -> `R::findAll` -> la vista recorre con `foreach`.

**Editar:** `/equipo/u?id=3` (GET, formulario relleno con `R::load`) -> POST a `/equipo/uPost` -> modelo `u()`.

**Borrar:** botón con formulario POST a `/equipo/dPost` con el `id` oculto -> modelo `d()`.

---

## 4. La sintaxis que necesitas (desde cero)

### PHP dentro de HTML (en las vistas)
```php
<?= $equipo->nombre ?>                      <!-- imprime un valor -->
<?php foreach ($equipos as $equipo): ?>     <!-- recorre una lista -->
    <tr><td><?= $equipo->nombre ?></td></tr>
<?php endforeach; ?>
<?php if ($x > 3): ?> ... <?php endif; ?>   <!-- condición -->
<?= base_url() ?>                           <!-- la URL base de la app, para enlaces y forms -->
```

### Recoger datos en el controlador
```php
$nombre = isset($_POST['nombre']) ? $_POST['nombre'] : null;   // POST (formularios)
$id     = isset($_GET['id'])      ? $_GET['id']      : null;   // GET (parámetros en la URL)
```
El `name="..."` del `<input>` es exactamente la clave de `$_POST`.

### Cargar y usar un modelo en el controlador
```php
$this->load->model('Equipo_model');             // el nombre del fichero sin .php
$this->Equipo_model->c($nombre);                // llamar a un método
```

### Mostrar una vista / redirigir
```php
frame($this, 'equipo/r', $data);                // vista views/equipo/r.php con el menú alrededor
header('Location:' . base_url() . 'equipo/r');  // redirigir (después de un POST correcto)
prg('Mensaje de error', 'equipo/c');            // redirigir con un mensaje (cuando hay error)
```
`$data` es un array: `$data['equipos'] = ...;` y en la vista aparece como variable `$equipos`.

### Errores: lanzar en el modelo, capturar en el controlador
```php
// modelo:
if ($nombre == '') { throw new Exception("El nombre no puede estar vacío"); }
// controlador:
try { ...llamar al modelo...; header(...); } catch (Exception $e) { prg($e->getMessage(), 'equipo/c'); }
```

---

## 5. RedBean: tabla de comandos (todos probados)

| Quiero... | Código |
|---|---|
| Crear una fila | `$b = R::dispense('equipo'); $b->nombre = 'Getafe'; R::store($b);` |
| Leer una por id | `$b = R::load('equipo', $id);`  (si no existe, `$b->id == 0`) |
| Leer todas | `R::findAll('equipo', 'ORDER BY nombre')` |
| Una con condición | `R::findOne('equipo', 'nombre=:n', [':n' => $nombre])`  (devuelve `null` si no hay) |
| Varias con condición | `R::find('persona', 'edad > ?', [18])` |
| Editar | `$b = R::load('equipo', $id); $b->nombre = 'X'; R::store($b);` |
| Borrar | `R::trash($b);`  o  `R::trash('equipo', $id);` |
| Contar | `R::count('equipo')` |

**Nombres de bean: siempre en minúscula y sin guiones bajos** (`'equipo'`, `'partido'`; no `'Equipo'` ni `'mi_equipo'`).

---

## 6. Recetas: ampliar la base de datos

### 6.1 Añadir un campo nuevo (la BD no se toca)
RedBean crea la columna al guardar. Solo hay que añadirlo en **5 sitios**:
1. `views/equipo/c.php`: un `<input name="ciudad">`.
2. `Equipo.php` -> `cPost`: `$ciudad = isset($_POST['ciudad']) ? $_POST['ciudad'] : null;` y pasarlo al modelo.
3. `Equipo_model.php` -> `c(...)`: parámetro nuevo + `$equipo->ciudad = $ciudad;`
4. Lo mismo en `u.php` (vista), `uPost` (controlador) y `u(...)` (modelo), con `value="<?= $equipo->ciudad ?>"`.
5. `views/equipo/r.php`: `<th>Ciudad</th>` y `<td><?= $equipo->ciudad ?></td>`.

Ejemplo completo con 3 campos propios: `Persona` en `CI_Plantilla_Plus`.

### 6.2 Añadir una tabla nueva
Es repetir el ritual de la sección 2 con otro nombre. Cero SQL, la tabla se crea al primer `R::store`.

### 6.3 Relación 1-N (un país tiene muchas personas): lo que más cae
**Guardar** (siempre desde el lado N, el "hijo"):
```php
$persona->pais = R::load('pais', $paisId);    // RedBean crea la columna pais_id
R::store($persona);
```
**En el formulario**, un `<select>` con los países (el controlador pasa `$data['paises']`):
```php
<select name="pais_id" required="required">
  <?php foreach ($paises as $pais): ?>
    <option value="<?= $pais->id ?>"><?= $pais->nombre ?></option>
  <?php endforeach; ?>
</select>
```
En el de editar, marca el actual: `<?= $pais->id == $persona->pais_id ? 'selected' : '' ?>`.

**Leer:** `$persona->pais->nombre` (desde el hijo al padre) y `$pais->ownPersonaList` (desde el padre, lista de hijos).

### 6.4 Dos relaciones a la misma tabla (alias): local y visitante
```php
$partido->local     = $equipoA;
$partido->visitante = $equipoB;
R::store($partido);
// Leer: hay que decir a qué tabla apunta el alias
$partido->fetchAs('equipo')->local->nombre
$partido->fetchAs('equipo')->visitante->nombre
```
Sin `fetchAs`, con alias puede salir vacío. Úsalo siempre en alias.

### 6.5 Relación N-N (personas y aficiones)
```php
$persona->sharedAficionList[] = $aficion;     // añadir (desde cualquier lado)
R::store($persona);
foreach ($persona->sharedAficionList as $a) { echo $a->nombre; }   // leer
```

### 6.6 Unicidad al editar (el fallo clásico)
Al validar "no repetido" en `u()`, hay que excluir el registro que editas, o no podrás guardar sin cambiar el campo:
```php
R::findOne('persona', 'email=:email AND id<>:id', [':email' => $email, ':id' => $id])
```

---

## 7. Errores que quitan puntos

- Meter `R::` en el controlador o `$_POST` en el modelo.
- Olvidar la redirección tras un POST (patrón PRG).
- Olvidar reemplazar **`'bean'`** (con comillas) y que el CRUD guarde en la tabla `bean`.
- Nombre de bean con mayúsculas o `_` (`R::dispense('Equipo')`).
- `name="..."` del input distinto de la clave que lees en `$_POST`.
- Alias sin `fetchAs`.
- Nombres de fichero con mayúscula distinta (`equipo.php` vs `Equipo.php`): en Linux falla.
- Validar de más: haz solo lo que pide el enunciado.
- Olvidar el enlace en `nav.php` o `routes.php`.

---

## 8. Plan para aprender (en este orden, de memoria cada vez)

Haz cada paso en una copia limpia de la plantilla. El paso está aprendido cuando lo haces **sin mirar** y a la primera.

1. **Renombrar** `_Bean` a otro concepto (Libro, Coche...) y probarlo en el navegador. Objetivo: menos de 10 min.
2. **Leer `Pais` frente a `_Bean`** y explicarte en voz alta qué hace cada método del controlador y del modelo.
3. **Añadir 2 campos** a ese concepto (sección 6.1), con validación (no vacío, número válido).
4. **Segunda tabla + select** (sección 6.3): Libro con su Autor. Listado que muestre el nombre del autor.
5. **Alias** (sección 6.4): tabla Partido con local y visitante, como el simulacro de la liga.
6. **N-N** (sección 6.5): Persona con Aficiones.
7. **Examen entero cronometrado**: coge el simulacro (`Examen-1-Simulacro/Ex1b PHP.pdf`) y hazlo en el tiempo del examen.

En el examen, ese orden también sirve como método: renombrar -> probar que lista -> añadir campos -> relaciones -> pulir.

---

## 9. Qué cambié en `CI_Plantilla_Plus` respecto a la del profe

`CI_Plantilla` está intacta. La copia mejorada tiene:
1. **Ejemplo `Persona`** con 3 campos (nombre, edad, email) y país en un `<select>` (relación N-1), con validaciones.
2. **Arreglo en `_Bean_model::u()`**: antes no dejaba guardar sin cambiar el nombre ("ya existe").
3. **Arreglo en `views/_bean/r.php` y `views/pais/r.php`**: los botones usaban ids de formulario repetidos, y al pulsar uno se enviaba el formulario de la primera fila. Ahora son botones `submit` normales.
4. **Arreglo en `frame_helper.php`**: leía `$_SESSION['user']` pero el menú esperaba `persona`.
5. **Arreglo en el renombrado**: la vista `u.php` y el controlador usaban `$bean` / `$data['bean']` (sin guion bajo), que el
   buscar-y-reemplazar de `_bean` no encontraba y dejaba el editar roto. Ahora usan `$_bean`, y los 4 reemplazos bastan.
6. **Diseño nuevo** (Bootstrap 5 + `assets/css/estilo.css`): barra de navegación, portada con tarjetas, formularios y tablas
   con mejor aspecto, mensaje "no hay registros" cuando la lista está vacía y confirmación al borrar. Está probado visualmente
   en un navegador de pruebas con datos de ejemplo. El HTML sigue siendo el mismo (mismas rutas, mismos `name` de los
   inputs), así que el ritual de renombrar no cambia.
7. **Iconos nuevos y temas de color**: los iconos ya no son imágenes PNG, son SVG incrustados en `estilo.css`
   (nítidos y del color del texto). Se usan así: `<span class="icono icono-editar"></span>`; los disponibles son
   `icono-editar`, `icono-borrar`, `icono-mas`, `icono-casa` e `icono-volver`. Los colores van en 6 temas:
   en `application/views/_t/head.php` cambia la clase de `<body class="tema-indigo">` por
   `tema-azul`, `tema-verde`, `tema-naranja`, `tema-rojo` o `tema-oscuro`. Para un color propio, edita las
   variables (`--color-primario`, `--color-nav`, `--color-fondo`) del tema en `estilo.css`. En la lista de personas el país
   sale como una pastilla de color (`<span class="etiqueta">`), útil para cualquier valor relacionado.

Los modelos y recetas de RedBean están probados con una base de datos de prueba. Los controladores y las vistas
no los he abierto en un navegador: ábrelos y, si algo falla, pásame el mensaje.
