<?php

// Escapa un texto para que el navegador lo muestre como texto y no ejecute HTML ni scripts
function escapar($texto)
{
    return htmlspecialchars((string)$texto, ENT_QUOTES, 'UTF-8');
}

// Filtra los drones por estado y por autonomía mínima sin modificar el array original
function filtrarDrones($drones, $estado, $autonomiaMinima)
{
    $resultado = []; // Array donde guardaremos solo los drones que cumplan los filtros

    foreach ($drones as $dron) {
        // Si se eligió un estado concreto y este dron no lo tiene, lo saltamos
        if ($estado !== '' && $dron['estado'] !== $estado) {
            continue;
        }

        // Si se indicó autonomía mínima y este dron tiene menos, lo saltamos
        if ($autonomiaMinima !== null && $dron['autonomia_min'] < $autonomiaMinima) {
            continue;
        }

        // Si pasa los filtros, lo añadimos al array de resultados
        $resultado[] = $dron;
    }

    return $resultado;
}

// Cuenta cuántos drones tienen una autonomía menor al umbral indicado (por defecto 15)
function contarAutonomiaCritica($drones, $umbral = 15)
{
    $contador = 0;

    foreach ($drones as $dron) {
        if ($dron['autonomia_min'] < $umbral) {
            $contador++; // Sumamos 1 si está por debajo del umbral
        }
    }

    return $contador;
}

// Calcula la media de autonomía redondeada a 2 decimales (o null si no hay drones)
function calcularAutonomiaMedia($drones)
{
    // Si no hay drones, devolvemos null para evitar dividir entre 0
    if (count($drones) === 0) {
        return null;
    }

    $suma = 0;
    foreach ($drones as $dron) {
        $suma += $dron['autonomia_min']; // Sumamos la autonomía de cada dron
    }

    return round($suma / count($drones), 2);
}