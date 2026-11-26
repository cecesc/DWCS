<?php

session_start();

require_once "../src/catalogo.php";
require_once "../src/funciones.php";

if (!isset($_SESSION["carrito"])) {
    $_SESSION["carrito"] = [];
}

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: index.php");
    exit;
}

$accion = $_POST["accion"] ?? "";


// AÑADIR PRODUCTO AL CARRITO

if ($accion == "anadir") {

    $id = $_POST["id"] ?? "";
    $cantidad = $_POST["cantidad"] ?? "";

    if (isset($catalogo[$id]) && validarCantidad($cantidad)) {

        $cantidadActual = $_SESSION["carrito"][$id] ?? 0;

        $nuevaCantidad = $cantidadActual + $cantidad;

        if ($nuevaCantidad <= $catalogo[$id]["stock"]) {
            $_SESSION["carrito"][$id] = $nuevaCantidad;
        } else {
            $_SESSION["mensaje"] = "No hay suficiente stock.";
        }
    } else {
        $_SESSION["mensaje"] = "Datos del producto incorrectos.";
    }

    header("Location: carrito.php");
    exit;
}


// ELIMINAR PRODUCTO DEL CARRITO

if ($accion == "eliminar") {

    $id = $_POST["id"] ?? "";

    if (isset($_SESSION["carrito"][$id])) {
        unset($_SESSION["carrito"][$id]);
    }

    header("Location: carrito.php");
    exit;
}


// CONFIRMAR PEDIDO

if ($accion == "confirmar") {

    if (empty($_SESSION["carrito"])) {

        $_SESSION["mensaje"] = "El carrito está vacío.";

        header("Location: carrito.php");
        exit;
    }

    $pedido = [ "fecha" => date("Y-m-d"), "productos" => [], "total" => 0 ];

    foreach ($_SESSION["carrito"] as $id => $cantidad) {

        if (isset($catalogo[$id])) {

            $producto = $catalogo[$id];

            $subtotal = $producto["precio"] * $cantidad;

            $pedido["productos"][] = [
                "nombre" => $producto["nombre"],
                "precio" => $producto["precio"],
                "cantidad" => $cantidad,
                "subtotal" => $subtotal
            ];

            $pedido["total"] += $subtotal;
        }
    }

    $archivo = "../datos/pedidos.json";

    $pedidos = [];

    if (file_exists($archivo)) {

        $contenido = file_get_contents($archivo);

        $pedidos = json_decode($contenido, true);

        if (!is_array($pedidos)) {
            $pedidos = [];
        }
    }

    $pedidos[] = $pedido;

    file_put_contents(
        $archivo,
        json_encode(
            $pedidos,
            JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
        )
    );

    $_SESSION["carrito"] = [];

    $_SESSION["pedidoConfirmado"] = $pedido;

    header("Location: carrito.php");
    exit;
}

header("Location: index.php");
exit;

?>