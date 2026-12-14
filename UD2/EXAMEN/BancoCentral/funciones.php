<?php
// Funciones puras: reciben datos y devuelven resultados sin imprimir HTML

function calcularTiempoCifrado(float $tamano_gb, int $nucleos): float {
    return ($tamano_gb * 10) / ($nucleos ** 2);
}

function calcularCargaCPU(float $tamano_gb, int $nucleos): float {
    return $tamano_gb * ($nucleos * 15);
}

function calcularCapacidadRestante(float $capacidad_total, float $carga): float {
    return $capacidad_total - $carga;
}

function esAislamientoSeguro(float $capacidad_total, float $carga): bool {
    return $capacidad_total >= $carga;
}
