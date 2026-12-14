<?php
// Funciones puras: reciben parámetros, operan y devuelven resultados sin imprimir HTML

// Calcula la duración del viaje en horas
function calcularTiempoTravesia(float $millas, int $nudos): float {
    return $millas / $nudos;
}

// Calcula las plazas ocupadas (cada menor ocupa media plaza)
function calcularPasajerosTotales(int $adultos, int $menores): float {
    return $adultos + ($menores * 0.5);
}

// Calcula el margen de plazas disponibles (puede ser negativo si hay exceso)
function calcularPlazasLibres(float $capacidad_buque, float $plazas_ocupadas): float {
    return $capacidad_buque - $plazas_ocupadas;
}

// Devuelve true si la capacidad del buque soporta las plazas ocupadas
function esEmbarqueValido(float $capacidad_buque, float $plazas_ocupadas): bool {
    return $capacidad_buque >= $plazas_ocupadas;
}
