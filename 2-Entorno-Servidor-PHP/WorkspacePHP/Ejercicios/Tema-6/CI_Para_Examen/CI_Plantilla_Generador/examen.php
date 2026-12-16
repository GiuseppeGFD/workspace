<?php
// Examen tipo: liga (Equipo, Jornada, Resultado)
// Truco de etiquetas:  'tipo extras | Texto que se ve'
return [
    '_home' => ['titulo' => 'Bienvenido al examen de TU NOMBRE'],

    'equipo' => [
        'plural' => 'equipos',
        'campos' => ['nombre' => 'texto unico | Nombre del equipo'],
    ],

    'jornada' => [
        'plural'  => 'jornadas',
        'campos'  => [
            'numero' => 'entero unico min=1 | Número',
            'ini'    => 'fecha | Fecha de inicio',
            'fin'    => 'fecha | Fecha de finalización',
        ],
        'enlaces' => ['Resultados' => 'resultado/listar?j={numero}'],
    ],

    'resultado' => [
        'plural'  => 'resultados',
        'acciones' => ['crear'],                       // en la home solo sale "Crear"
        'campos'  => ['gl' => 'entero | Goles', 'gv' => 'entero | Goles'],
        'uno'     => [
            'jornada'   => 'jornada | Jornada num.',
            'local'     => 'equipo | Equipo local',
            'visitante' => 'equipo | Equipo visitante',
        ],
        'listar'  => ['param' => 'j', 'por' => 'jornada', 'titulo' => 'Jornada número {padre}'],
        'columnas' => ['Equipos' => '{local} - {visitante}', 'Resultado' => '{gl} - {gv}'],  // tabla de listar
    ],
];
