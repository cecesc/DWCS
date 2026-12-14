<?php
// Funciones puras: realizan los cálculos matemáticos y devuelven valores sin imprimir HTML

// Calcula el tiempo total del trayecto en horas
function calcularHorasViaje(float $distancia_km, int $velocidad_kmh): float {
    return $distancia_km / $velocidad_kmh;
}

// Calcula el combustible necesario según distancia y peso de carga
function calcularLitrosNecesarios(float $distancia_km, float $peso_toneladas): float {
    return $distancia_km * (0.5 + ($peso_toneladas * 0.2));
}

// Calcula los litros que quedarán en el tanque al llegar al destino
function calcularCombustibleSobrante(float $deposito_litros, float $litros_necesarios): float {
    return $deposito_litros - $litros_necesarios;
}

// Comprueba si el depósito cubre el consumo más un 10% extra de reserva obligatoria
function esRutaSegura(float $deposito_litros, float $litros_necesarios): bool {
    return $deposito_litros >= ($litros_necesarios * 1.10);
}
