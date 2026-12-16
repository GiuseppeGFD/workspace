<?php
return [
    'pais'    => ['plural' => 'paises',     'campos' => ['nombre' => 'texto unico']],
    'aficion' => ['plural' => 'aficiones',  'campos' => ['nombre' => 'texto unico']],
    'persona' => [
        'plural' => 'personas',
        'campos' => ['nombre' => 'texto'],
        'uno'    => ['nace' => 'pais', 'vive' => 'pais'],
        'muchos' => ['gusto' => 'aficion', 'odio' => 'aficion'],
    ],
];
