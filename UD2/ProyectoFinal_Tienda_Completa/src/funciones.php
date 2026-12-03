<?php

function buscarProducto($catalogo, $id) {
    if (isset($catalogo[$id])) {
        return $catalogo[$id];
    }

    return null;
}



function validarCantidad($cantidad) {
    return is_numeric($cantidad)
        && $cantidad > 0
        && floor($cantidad) == $cantidad;
}



function validarEntrega($entrega) {
    return in_array($entrega, ["normal", "urgente"]);
}



function validarPago($pago) {
    return in_array($pago, ["tarjeta", "transferencia"]);
}



function buscarProductos($catalogo, $nombre, $categoria) {
    $resultado = [];
    $nombre = trim($nombre);

    foreach ($catalogo as $id => $producto) {
        $coincideNombre = ($nombre === "") || str_contains(
            strtolower($producto["nombre"]),
            strtolower($nombre)
        );

        $coincideCategoria = ($categoria === "") || ($producto["categoria"] === $categoria);

        if ($coincideNombre && $coincideCategoria) {
            $resultado[$id] = $producto;
        }
    }

    return $resultado;
}



function calcularSubtotal($catalogo, $carrito) {
    $subtotal = 0;

    foreach ($carrito as $id => $cantidad) {
        if (isset($catalogo[$id])) {
            $subtotal += $catalogo[$id]["precio"] * $cantidad;
        }
    }

    return $subtotal;
}



function calcularDescuento($subtotal) {
    // 10 % de descuento cuando el subtotal sea >= 100 €
    if ($subtotal >= 100) {
        return round($subtotal * 0.10, 2);
    }

    return 0;
}



function calcularCosteEnvio($entrega) {
    if ($entrega === "urgente") {
        return 7.00;
    }

    return 3.00; // normal
}



function calcularCosteRegalo($regalo) {
    return $regalo ? 2.00 : 0.00;
}



function calcularResumenPedido($catalogo, $carrito, $entrega = "normal", $regalo = false) {
    $subtotal = calcularSubtotal($catalogo, $carrito);
    $descuento = calcularDescuento($subtotal);
    $envio = calcularCosteEnvio($entrega);
    $extraRegalo = calcularCosteRegalo($regalo);
    $total = round($subtotal - $descuento + $envio + $extraRegalo, 2);

    return [
        "subtotal" => $subtotal,
        "descuento" => $descuento,
        "envio" => $envio,
        "regalo" => $extraRegalo,
        "total" => $total
    ];
}
