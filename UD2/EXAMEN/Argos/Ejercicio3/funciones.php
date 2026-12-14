<?php
// distancia entre velocidad al cubo
function calcularDuracion($distancia, $velocidad) {
    return $distancia / ($velocidad ** 3);
}

// distancia por velocidad al cuadrado
function calcularConsumo($distancia, $velocidad) {
    return $distancia * ($velocidad ** 2);
}

// energía que sobra tras el viaje
function calcularEnergiaRestante($energia, $consumo) {
    return $energia - $consumo;
}

// devuelve true si llega la energía
function esViajeViable($energia, $consumo) {
    return $energia >= $consumo;
}
