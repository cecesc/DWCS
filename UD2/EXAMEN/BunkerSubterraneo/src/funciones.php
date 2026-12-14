<?php
// Busca una ración por su código; devuelve su array asociativo o null si no existe
function buscarRacion(array $catalogo, string $codigo): ?array {
    foreach ($catalogo as $racion) {
        if ($racion['codigo'] === $codigo) {
            return $racion;
        }
    }
    return null;
}

// Calcula la suma total de calorías brutas de los artículos en la cesta
function calcularCaloriasTotales(array $catalogo, array $cesta): int {
    $total = 0;
    foreach ($cesta as $codigo => $cantidad) {
        $racion = buscarRacion($catalogo, $codigo);
        if ($racion !== null) {
            $total += $racion['calorias'] * $cantidad;
        }
    }
    return $total;
}

// Si las calorías superan 5000 kcal, aplica un rendimiento energético extra del 15%
function aplicarBonoSupervivencia(int $calorias): float {
    if ($calorias > 5000) {
        return $calorias * 1.15;
    }
    return (float)$calorias;
}

// Función auxiliar para leer el historial de lotes desde JSON de forma segura
function leerLotesJson(string $ruta): array {
    if (!file_exists($ruta)) {
        return [];
    }
    $contenido = file_get_contents($ruta);
    $datos = json_decode($contenido, true);
    return is_array($datos) ? $datos : [];
}
