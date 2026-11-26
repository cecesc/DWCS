<?php

function buscarProducto($catalogo, $id) {
    if (isset($catalogo[$id])) {
        return $catalogo[$id];
    }

    return null;
}

function calcularTotal($catalogo, $carrito) {
    $total = 0;

    foreach ($carrito as $id => $cantidad) {
        if (isset($catalogo[$id])) {
            $total += $catalogo[$id]["precio"] * $cantidad;
        }
    }

    return $total;
}

function validarCantidad($cantidad) {
    return is_numeric($cantidad)
        && $cantidad > 0
        && floor($cantidad) == $cantidad;
}

function buscarProductos($catalogo, $nombre, $categoria) {
    $resultado = [];

    foreach ($catalogo as $id => $producto) {
        $coincideNombre = stripos(
            $producto["nombre"],
            $nombre
        ) !== false;

        $coincideCategoria = $categoria == ""
            || $producto["categoria"] == $categoria;

        if ($coincideNombre && $coincideCategoria) {
            $resultado[$id] = $producto;
        }
    }

    return $resultado;
}

?>