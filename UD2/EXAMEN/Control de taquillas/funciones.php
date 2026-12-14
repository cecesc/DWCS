<?php

// Escapa un texto para que el navegador no interprete etiquetas HTML ni scripts
function escapar($texto)
{
    return htmlspecialchars((string)$texto, ENT_QUOTES, 'UTF-8');
}

// Devuelve un nuevo array con las taquillas que cumplen los filtros de estado y planta
function filtrarTaquillas($taquillas, $estado, $plantaFiltro)
{
    $resultado = []; // Array vacío donde iremos guardando las coincidencias

    foreach ($taquillas as $taquilla) {
        // Si se eligió un estado y esta taquilla no lo tiene, pasamos a la siguiente
        if ($estado !== '' && $taquilla['estado'] !== $estado) {
            continue;
        }

        // Si se indicó una planta y no coincide con la de la taquilla, pasamos a la siguiente
        if ($plantaFiltro !== null && $taquilla['planta'] !== $plantaFiltro) {
            continue;
        }

        // Si cumple ambos criterios, la añadimos al resultado
        $resultado[] = $taquilla;
    }

    return $resultado;
}

// Suma las horas de alquiler de todas las taquillas recibidas
function calcularHorasTotales($taquillas)
{
    $totalHoras = 0;

    foreach ($taquillas as $taquilla) {
        $totalHoras += $taquilla['horas_alquiler']; // Acumulamos las horas de cada taquilla
    }

    return $totalHoras;
}