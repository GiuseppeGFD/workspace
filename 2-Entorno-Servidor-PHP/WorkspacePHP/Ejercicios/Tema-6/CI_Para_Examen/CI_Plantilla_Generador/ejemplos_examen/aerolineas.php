<?php
return [
    'aeropuerto' => ['plural' => 'aeropuertos', 'campos' => ['nombre' => 'texto unico']],
    'compania' => [
        'plural' => 'companias',
        'campos' => ['codigo' => 'texto unico', 'nombre' => 'texto', 'flota' => 'entero min=1'],
        'enlaces' => ['Ver vuelos' => 'vuelo/listar?c={codigo}'],
    ],
    'vuelo' => [
        'plural' => 'vuelos',
        'campos' => ['numero' => 'texto', 'plazas' => 'entero min=1'],
        'uno'    => ['compania' => 'compania', 'origen' => 'aeropuerto', 'destino' => 'aeropuerto'],
        'listar' => ['param' => 'c', 'por' => 'compania'],
    ],
];
