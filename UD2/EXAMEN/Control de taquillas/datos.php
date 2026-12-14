<?php

// Devuelve el listado inicial de taquillas en un array de arrays asociativos
function obtenerTaquillasIniciales()
{
    return [
        [
            'codigo' => 'T-01',
            'planta' => 1,
            'horas_alquiler' => 6,
            'estado' => 'libre'
        ],
        [
            'codigo' => 'T-02',
            'planta' => 1,
            'horas_alquiler' => 24,
            'estado' => 'ocupada'
        ],
        [
            'codigo' => 'T-03',
            'planta' => 2,
            'horas_alquiler' => 3,
            'estado' => 'mantenimiento'
        ],
        [
            'codigo' => 'T-04',
            'planta' => 2,
            'horas_alquiler' => 12,
            'estado' => 'libre'
        ],
        [
            'codigo' => 'T-05',
            'planta' => 3,
            'horas_alquiler' => 48,
            'estado' => 'ocupada'
        ]
    ];
}