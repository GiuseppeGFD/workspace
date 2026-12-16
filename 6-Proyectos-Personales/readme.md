# Proyectos personales

Apps web que construyo por mi cuenta (con Claude). Se abren en http://localhost/workspace/6-Proyectos-Personales/ con XAMPP encendido. Son páginas estáticas: no hace falta Node ni instalar nada.

| App | Qué hace |
|---|---|
| `pdf-metadata-editor/` | Abre un PDF y edita sus metadatos (autor, fechas, título, campos propios). Todo ocurre en el navegador. |

## Añadir una app

1. Crea `6-Proyectos-Personales/<nombre>/` con un `index.html` y un `app.json` (`name` y `description`).
2. Usa rutas relativas para sus archivos. La portada la detecta sola.
