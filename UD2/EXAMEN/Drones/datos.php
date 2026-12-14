<?php

function obtenerDronesIniciales()
{
    return [
        [
            'id' => 101,
            'modelo' => 'Halcón I',
            'zona' => 'norte',
            'autonomia_min' => 45,
            'estado' => 'operativa',
        ],
        [
            'id' => 102,
            'modelo' => 'Búho IV',
            'zona' => 'sur',
            'autonomia_min' => 12,
            'estado' => 'bateria_baja',
        ],
        [
            'id' => 103,
            'modelo' => 'Milano 2',
            'zona' => 'norte',
            'autonomia_min' => 60,
            'estado' => 'operativa',
        ],
        [
            'id' => 104,
            'modelo' => 'Cóndor X',
            'zona' => 'este',
            'autonomia_min' => 8,
            'estado' => 'averiada',
        ],
        [
            'id' => 105,
            'modelo' => 'Fénix 9',
            'zona' => 'oeste',
            'autonomia_min' => 30,
            'estado' => 'operativa',
        ],
    ];
}