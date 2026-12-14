<?php
// Busca un suministro por su ID; devuelve su array o null si no existe
function buscarSuministroPorId(array $catalogo, string $id): ?array {
    foreach ($catalogo as $item) {
        if ($item['id'] === $id) {
            return $item;
        }
    }
    return null;
}

// Calcula el peso bruto total de los artículos guardados en el carrito
function calcularPesoTotal(array $catalogo, array $carrito): float {
    $total = 0.0;
    foreach ($carrito as $id => $cantidad) {
        $producto = buscarSuministroPorId($catalogo, $id);
        if ($producto !== null) {
            $total += $producto['peso_kg'] * $cantidad;
        }
    }
    return $total;
}

// Si el peso supera los 50 kg, aplica un 10% de reducción por bonificación de carga
function aplicarReduccionGravedad(float $peso_kg): float {
    if ($peso_kg > 50.0) {
        return $peso_kg * 0.90;
    }
    return $peso_kg;
}

// Función auxiliar para leer el historial de pedidos desde JSON de forma segura
function leerPedidosJson(string $ruta): array {
    if (!file_exists($ruta)) {
        return [];
    }
    $contenido = file_get_contents($ruta);
    $datos = json_decode($contenido, true);
    return is_array($datos) ? $datos : [];
}
