<?php
$catalogo = [
    1 => ["id" => 1, "nombre" => "Auriculares", "precio" => 35.5, "stock" => 2],
    2 => ["id" => 2, "nombre" => "Teclado", "precio" => 42.0, "stock" => 5],
    3 => ["id" => 3, "nombre" => "Ratón", "precio" => 10.0, "stock" => 8],
    4 => ["id" => 4, "nombre" => "Monitor", "precio" => 68.0, "stock" => 2],
    5 => ["id" => 5, "nombre" => "PC", "precio" => 99.0, "stock" => 4]
];

function calcularSubtotal(float $precio, int $cantidad): float {
    return $precio * $cantidad;
}

?>