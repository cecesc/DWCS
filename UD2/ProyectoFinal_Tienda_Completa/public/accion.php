<?php
session_start();
/** @var array $catalogo */ //Inicializa en modo ocultao😶‍🌫️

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
        $cantidad = (int)$cantidad;
        $cantidadActual = $_SESSION["carrito"][$id] ?? 0;
        $nuevaCantidad = $cantidadActual + $cantidad;

        if ($nuevaCantidad <= $catalogo[$id]["stock"]) {
            $_SESSION["carrito"][$id] = $nuevaCantidad;
            $_SESSION["mensaje"] = "Producto añadido al carrito.";
        } else {
            $_SESSION["mensaje"] = "No hay suficiente stock.";
        }
    } else {
        $_SESSION["mensaje"] = "Datos del producto incorrectos.";
    }

    header("Location: carrito.php");
    exit;
}

// ELIMINAR UN PRODUCTO DEL CARRITO
if ($accion == "eliminar") {
    $id = $_POST["id"] ?? "";

    if (isset($_SESSION["carrito"][$id])) {
        unset($_SESSION["carrito"][$id]);
        $_SESSION["mensaje"] = "Producto eliminado.";
    }

    header("Location: carrito.php");
    exit;
}

// VACIAR TODO EL CARRITO
if ($accion == "vaciar") {
    $_SESSION["carrito"] = [];
    $_SESSION["mensaje"] = "El carrito se ha vaciado.";

    header("Location: carrito.php");
    exit;
}

// CONFIRMAR PEDIDO Y GUARDAR EN JSON
if ($accion == "confirmar") {
    if (empty($_SESSION["carrito"])) {
        $_SESSION["mensaje"] = "El carrito está vacío.";
        header("Location: carrito.php");
        exit;
    }

    $cliente = trim($_POST["cliente"] ?? "");
    $entrega = $_POST["entrega"] ?? "";
    $pago = $_POST["pago"] ?? "";

    // Solo aceptamos regalo si llega exactamente "1"; si no llega, es false
    $regaloValido = !isset($_POST["regalo"]) || $_POST["regalo"] === "1";
    $regalo = isset($_POST["regalo"]) && $_POST["regalo"] === "1";


    // Guardamos los datos en sesión por si falla la validación 
    $_SESSION["form_pedido"] = [
        "cliente" => $cliente,
        "entrega" => $entrega,
        "pago" => $pago,
        "regalo" => $regalo
    ];

    if ($cliente === "" || !validarEntrega($entrega) || !validarPago($pago) || !$regaloValido) {
        $_SESSION["mensaje"] = "Revisa los datos: debes indicar tu nombre y seleccionar entrega y pago válidos.";
        header("Location: carrito.php");
        exit;
    }

    $resumen = calcularResumenPedido($catalogo, $_SESSION["carrito"], $entrega, $regalo);

    $pedido = [
        "fecha" => date("Y-m-d"),
        "cliente" => $cliente,
        "entrega" => $entrega,
        "pago" => $pago,
        "regalo" => $regalo,
        "productos" => [],
        "subtotal" => $resumen["subtotal"],
        "descuento" => $resumen["descuento"],
        "envio" => $resumen["envio"],
        "coste_regalo" => $resumen["regalo"],
        "total" => $resumen["total"]
    ];

    foreach ($_SESSION["carrito"] as $id => $cantidad) {
        if (isset($catalogo[$id])) {
            $producto = $catalogo[$id];
            $pedido["productos"][] = [
                "id" => $id,
                "nombre" => $producto["nombre"],
                "precio" => $producto["precio"],
                "cantidad" => $cantidad,
                "subtotal" => round($producto["precio"] * $cantidad, 2)
            ];
        }
    }

    $carpetaDatos = "../data";
    $archivo = $carpetaDatos . "/pedidos.json";

   
    $pedidos = [];
    if (file_exists($archivo)) {
        $contenido = file_get_contents($archivo);
        if ($contenido !== false) {
            $decodificado = json_decode($contenido, true);
            if (is_array($decodificado)) {
                $pedidos = $decodificado;
            }
        }
    }

    $pedidos[] = $pedido;

    $guardado = file_put_contents(
        $archivo,
        json_encode($pedidos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
    );

    if ($guardado === false) {
        $_SESSION["mensaje"] = "Error al guardar el pedido en el servidor.";
        header("Location: carrito.php");
        exit;
    }

    unset($_SESSION["form_pedido"]);
    $_SESSION["carrito"] = [];
    $_SESSION["pedidoConfirmado"] = $pedido;

    header("Location: pedidos.php");
    exit;
}

header("Location: index.php");
exit;
