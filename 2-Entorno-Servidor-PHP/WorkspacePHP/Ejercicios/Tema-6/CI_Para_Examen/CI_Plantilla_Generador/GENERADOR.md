# Generador de examen (CodeIgniter 3 + RedBean)

Convierte el modelo de datos del enunciado en todo el codigo repetitivo:
controladores, modelos, vistas (crear, listar, editar, borrar), home page y menu.
Las validaciones tipicas (vacio, repetido, entero >= N, fecha, select valido) van incluidas.

## Forma facil: la pantalla
1. Copia `CI_Plantilla_Examen` a tu carpeta de examen y entra en ella.
2. `php -S localhost:9000`   y abre  http://localhost:9000/generador.php
3. Rellena entidades, campos y relaciones (o carga un ejemplo) y pulsa **Generar**.
4. Para ver el proyecto: para el servidor (Ctrl+C) y arranca `php -S localhost:8000`, abre `/`.

## Forma sin pantalla
Edita `examen.php` (ejemplos en `ejemplos_examen/`) y ejecuta `php generar.php`.
`php generar.php --forzar` rehace los ficheros que ya existen (borra tus retoques a mano en ellos).

## Como se describe una entidad (examen.php)
```php
'resultado' => [
    'plural'   => 'resultados',
    'acciones' => ['crear'],                        // que enlaces salen en la home (por defecto listar y crear)
    'campos'   => ['gl' => 'entero | Goles'],       // tipo: texto | entero | fecha ; extras: unico, min=N
                                                    // lo que va tras "|" es el texto de la cabecera/label
    'uno'      => ['local' => 'equipo | Equipo local'],        // select N-1 (el nombre es el ALIAS)
    'muchos'   => ['gusto' => 'aficion | Gustos'],             // checkboxes N-N con bean intermedio
    'enlaces'  => ['Resultados' => 'resultado/listar?j={numero}'],  // icono ojo en el listado
    'listar'   => ['param' => 'j', 'por' => 'jornada', 'titulo' => 'Jornada numero {padre}'],  // /resultado/listar?j=2
    'columnas' => ['Equipos' => '{local} - {visitante}', 'Resultado' => '{gl} - {gv}'],        // tabla del listar
    'etiqueta' => 'nombre',                         // campo que se muestra en los selects (por defecto el 1o)
],
'_home' => ['titulo' => 'Bienvenido al examen de ...'],
```
- Todos los campos son obligatorios. `entero` rechaza vacio, letras y negativos.
- `listar` busca el registro padre por su primer campo (p.ej. la jornada por `numero`); error si no existe o falta el parametro.
- Borrar algo que otra entidad usa da error "lo usan"; los vinculos N-N se borran con el registro.

## Lo que sigue siendo tuyo (a mano)
- El "giro" del enunciado: plurales, mayusculas, calculos, formatos raros, reglas especiales.
- Revisar el resultado contra el enunciado: titulos, textos, orden de columnas.
- Si algo falla: el codigo generado es igual de simple que el de la plantilla (cada modelo tiene `validar()` y `c()/u()/d()`).

## Seguridad
`generador.php` escribe ficheros: usalo solo en local, nunca lo subas a un servidor publico.
